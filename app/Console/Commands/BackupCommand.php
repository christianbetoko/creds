<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * Sauvegarde automatique (cahier des charges, PAGE 41) : base de données + fichiers téléversés.
 * Planifiée chaque nuit (routes/console.php). Les archives sont rangées dans storage/app/backups
 * et les plus anciennes sont supprimées au-delà de --keep.
 */
class BackupCommand extends Command
{
    protected $signature = 'creds:backup {--keep=14 : Nombre de sauvegardes à conserver} {--no-files : Ne sauvegarder que la base de données}';

    protected $description = 'Sauvegarde la base de données et les fichiers téléversés du site';

    public static function directory(): string
    {
        return storage_path('app/backups');
    }

    public function handle(): int
    {
        $dir = self::directory();
        File::ensureDirectoryExists($dir);
        $stamp = now()->format('Y-m-d_His');

        $sqlPath = "$dir/creds-db-$stamp.sql.gz";
        $this->info('Sauvegarde de la base de données…');
        $tables = $this->dumpDatabase($sqlPath);
        $this->line("  $tables tables → ".basename($sqlPath));

        if (! $this->option('no-files')) {
            if (class_exists(\ZipArchive::class)) {
                $zipPath = "$dir/creds-fichiers-$stamp.zip";
                $this->info('Sauvegarde des fichiers téléversés…');
                $count = $this->zipFiles($zipPath);
                $this->line("  $count fichiers → ".basename($zipPath));
            } else {
                $this->warn('Extension PHP zip absente : fichiers non sauvegardés.');
            }
        }

        $this->prune((int) $this->option('keep'));
        $this->info('Sauvegarde terminée.');

        return self::SUCCESS;
    }

    private function dumpDatabase(string $path): int
    {
        $driver = DB::connection()->getDriverName();
        $pdo = DB::connection()->getPdo();
        $gz = gzopen($path, 'wb6');
        gzwrite($gz, '-- Sauvegarde CREDS du '.now()->toDateTimeString()." ($driver)\n");
        if ($driver === 'mysql' || $driver === 'mariadb') {
            gzwrite($gz, "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n");
        }

        $tables = collect(Schema::getTables())->pluck('name')->reject(fn ($t) => str_starts_with($t, 'sqlite_'))->values();

        foreach ($tables as $table) {
            $quoted = $driver === 'sqlite' ? '"'.$table.'"' : '`'.$table.'`';

            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                $create = (array) DB::selectOne("SHOW CREATE TABLE $quoted");
                gzwrite($gz, "DROP TABLE IF EXISTS $quoted;\n".array_values($create)[1].";\n\n");
            } elseif ($driver === 'sqlite') {
                $sql = DB::table('sqlite_master')->where('type', 'table')->where('name', $table)->value('sql');
                gzwrite($gz, "DROP TABLE IF EXISTS $quoted;\n$sql;\n\n");
            }

            DB::table($table)->orderByRaw('1')->chunk(500, function ($rows) use ($gz, $quoted, $pdo) {
                foreach ($rows as $row) {
                    $values = array_map(fn ($v) => $v === null ? 'NULL' : (is_int($v) || is_float($v) ? $v : $pdo->quote((string) $v)), (array) $row);
                    gzwrite($gz, "INSERT INTO $quoted VALUES (".implode(',', $values).");\n");
                }
            });
            gzwrite($gz, "\n");
        }

        if ($driver === 'mysql' || $driver === 'mariadb') {
            gzwrite($gz, "SET FOREIGN_KEY_CHECKS=1;\n");
        }
        gzclose($gz);

        return $tables->count();
    }

    private function zipFiles(string $path): int
    {
        $zip = new \ZipArchive;
        $zip->open($path, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        $count = 0;

        // storage/app/public (images, PDF publiés) et storage/app/private (pièces jointes des candidatures…).
        foreach (['public', 'private'] as $folder) {
            $base = storage_path('app/'.$folder);
            if (! is_dir($base)) {
                continue;
            }
            foreach (File::allFiles($base) as $file) {
                $zip->addFile($file->getPathname(), $folder.'/'.$file->getRelativePathname());
                $count++;
            }
        }

        $zip->close();

        return $count;
    }

    private function prune(int $keep): void
    {
        $keep = max(1, $keep);

        foreach (['creds-db-*.sql.gz', 'creds-fichiers-*.zip'] as $pattern) {
            $files = collect(File::glob(self::directory().'/'.$pattern))->sortDesc()->values();
            $files->slice($keep)->each(fn ($f) => File::delete($f));
        }
    }
}
