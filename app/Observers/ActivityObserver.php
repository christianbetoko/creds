<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Enregistre qui a créé, modifié ou supprimé un contenu sensible, et quoi.
 * Seules les actions faites par un utilisateur connecté (administration) sont journalisées.
 */
class ActivityObserver
{
    private const IGNORED = ['password', 'remember_token', 'created_at', 'updated_at', 'last_login_at', 'downloads'];

    public function created(Model $model): void
    {
        $this->log($model, 'created', $this->values($model->getAttributes()));
    }

    public function updated(Model $model): void
    {
        $changes = [];
        foreach ($this->values($model->getChanges()) as $key => $new) {
            $changes[$key] = ['old' => $this->short($model->getOriginal($key)), 'new' => $new];
        }

        if ($changes !== []) {
            $this->log($model, 'updated', $changes);
        }
    }

    public function deleted(Model $model): void
    {
        $this->log($model, 'deleted', null);
    }

    private function log(Model $model, string $action, ?array $changes): void
    {
        $user = auth()->user();

        if (! $user) {
            return;
        }

        try {
            ActivityLog::create([
                'user_id' => $user->getAuthIdentifier(),
                'user_name' => $user->name ?? null,
                'action' => $action,
                'subject_type' => $model::class,
                'subject_id' => $model->getKey(),
                'subject_label' => Str::limit((string) ($model->title ?? $model->name ?? $model->question ?? $model->url ?? $model->slug ?? '#'.$model->getKey()), 190),
                'changes' => $changes,
            ]);
        } catch (\Throwable $e) {
            report($e); // Le journal ne doit jamais bloquer l'enregistrement d'un contenu.
        }
    }

    private function values(array $attributes): array
    {
        return collect($attributes)->except(self::IGNORED)->map(fn ($v) => $this->short($v))->all();
    }

    private function short(mixed $value): mixed
    {
        if (is_array($value) || is_object($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        return is_string($value) ? Str::limit($value, 500) : $value;
    }
}
