<?php

namespace App\Support;

use App\Models\User;

/** Lecture de config/roles.php. */
class Roles
{
    public static function options(): array
    {
        return collect(config('roles.roles', []))->map(fn (array $r) => $r['label'])->all();
    }

    public static function exists(?string $role): bool
    {
        return $role !== null && array_key_exists($role, config('roles.roles', []));
    }

    public static function sectionFor(object|string $model): ?string
    {
        $class = is_object($model) ? $model::class : $model;

        return config('roles.sections.'.class_basename($class));
    }

    public static function canAccess(?User $user, object|string $model): bool
    {
        if (! $user || ! $user->is_active || ! self::exists($user->role)) {
            return false;
        }

        $sections = config("roles.roles.{$user->role}.sections");

        if ($sections === '*') {
            return true;
        }

        $section = self::sectionFor($model);

        return $section !== null && in_array($section, (array) $sections, true);
    }

    public static function canPublish(?User $user): bool
    {
        return (bool) ($user && config("roles.roles.{$user->role}.publish"));
    }

    public static function canDelete(?User $user): bool
    {
        return (bool) ($user && config("roles.roles.{$user->role}.delete"));
    }

    /** Modèles soumis aux rôles (rubriques déclarées + modèles réservés à l'administrateur). */
    public static function models(): array
    {
        return collect(array_keys(config('roles.sections', [])))
            ->merge(['Entreprise', 'User', 'ActivityLog'])
            ->map(fn (string $name) => 'App\\Models\\'.$name)
            ->filter(fn (string $class) => class_exists($class))
            ->values()->all();
    }

    /** Décision pour une capacité Filament / Laravel (viewAny, create, update, delete…). */
    public static function allows(User $user, string $ability, object|string $target): bool
    {
        if (! self::canAccess($user, $target)) {
            return false;
        }

        if (in_array($ability, ['delete', 'deleteAny', 'forceDelete', 'forceDeleteAny', 'restore', 'restoreAny'], true)) {
            return self::canDelete($user);
        }

        // Sans droit de publication, une fiche déjà publiée n'est plus modifiable.
        if (in_array($ability, ['update', 'replicate', 'attach', 'detach', 'associate', 'dissociate'], true)
            && ! self::canPublish($user) && is_object($target) && ($target->is_published ?? false)) {
            return false;
        }

        return true;
    }
}
