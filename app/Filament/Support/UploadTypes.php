<?php

namespace App\Filament\Support;

/**
 * Types de fichiers acceptés pour les documents déposés dans l'admin (disque public).
 * Liste blanche : empêche de déposer un script (.php, .html…) servi ensuite via /storage.
 */
class UploadTypes
{
    public const DOCUMENTS = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.oasis.opendocument.text',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    ];

    public const PDF = ['application/pdf'];
}
