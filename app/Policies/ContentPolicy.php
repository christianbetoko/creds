<?php

namespace App\Policies;

/**
 * Politique déclarée pour tous les modèles de l'admin afin que Filament vérifie les droits.
 * La décision réelle est prise par Gate::before (AppServiceProvider → App\Support\Roles::allows),
 * qui connaît le modèle visé ; ces méthodes ne servent que de repli (refus par défaut).
 */
class ContentPolicy
{
    public function viewAny(): bool { return false; }
    public function view(): bool { return false; }
    public function create(): bool { return false; }
    public function update(): bool { return false; }
    public function delete(): bool { return false; }
    public function deleteAny(): bool { return false; }
    public function restore(): bool { return false; }
    public function restoreAny(): bool { return false; }
    public function forceDelete(): bool { return false; }
    public function forceDeleteAny(): bool { return false; }
    public function replicate(): bool { return false; }
    public function reorder(): bool { return false; }
}
