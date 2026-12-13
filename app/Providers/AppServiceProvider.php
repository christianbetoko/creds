<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\ContentPolicy;
use App\Support\Roles;
use Illuminate\Auth\Events\Login;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(120);

        $this->registerRoles();
        $this->registerActivityLog();
    }

    /** Journal des modifications des contenus sensibles (PAGE 41). */
    private function registerActivityLog(): void
    {
        foreach (array_keys(\App\Models\ActivityLog::SUBJECTS) as $name) {
            $class = 'App\\Models\\'.$name;
            if (class_exists($class)) {
                $class::observe(\App\Observers\ActivityObserver::class);
            }
        }
    }

    /** Rôles éditoriaux de l'administration (config/roles.php). */
    private function registerRoles(): void
    {
        foreach (Roles::models() as $model) {
            Gate::policy($model, ContentPolicy::class);
        }

        Gate::before(function ($user, string $ability, array $arguments) {
            $target = $arguments[0] ?? null;

            if (! $user instanceof User || $target === null) {
                return null;
            }

            $class = is_object($target) ? $target::class : (is_string($target) ? $target : null);

            if (! $class || ! in_array($class, Roles::models(), true)) {
                return null;
            }

            return Roles::allows($user, $ability, $target);
        });

        // Validation éditoriale : sans droit de publication, une fiche ne peut pas être mise en ligne.
        Event::listen('eloquent.saving: *', function (string $event, array $data) {
            $model = $data[0] ?? null;
            $user = auth()->user();

            if (! $model instanceof Model || ! $user instanceof User || Roles::canPublish($user)) {
                return;
            }

            if (array_key_exists('is_published', $model->getAttributes()) && $model->isDirty('is_published') && $model->is_published) {
                $model->is_published = false;
            }
        });

        Event::listen(Login::class, function (Login $event) {
            if ($event->user instanceof User) {
                $event->user->forceFill(['last_login_at' => now()])->saveQuietly();
            }
        });
    }
}
