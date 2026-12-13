<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Support\Facades\Storage;

class PublicationFileController extends Controller
{
    public function download(Publication $publication)
    {
        abort_unless($publication->is_published, 404);

        $publication->increment('downloads');

        if ($publication->file && Storage::disk('public')->exists($publication->file)) {
            return Storage::disk('public')->download($publication->file);
        }

        abort_unless($publication->url, 404);

        return redirect()->away($publication->url);
    }

    public function read(Publication $publication)
    {
        abort_unless($publication->is_published && $publication->isReadable(), 404);
        abort_unless(Storage::disk('public')->exists($publication->file), 404);

        return response()->file(Storage::disk('public')->path($publication->file), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.str($publication->title)->slug().'.pdf"',
        ]);
    }
}
