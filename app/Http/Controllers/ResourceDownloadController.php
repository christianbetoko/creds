<?php

namespace App\Http\Controllers;

use App\Models\ResourceDocument;
use Illuminate\Support\Facades\Storage;

class ResourceDownloadController extends Controller
{
    public function __invoke(ResourceDocument $document)
    {
        abort_unless($document->is_published, 404);

        $document->increment('downloads');

        if ($document->file && Storage::disk('public')->exists($document->file)) {
            return Storage::disk('public')->download($document->file);
        }

        abort_unless($document->url, 404);

        return redirect()->away($document->url);
    }

    public function read(ResourceDocument $document)
    {
        abort_unless($document->is_published && $document->isReadable(), 404);
        abort_unless(Storage::disk('public')->exists($document->file), 404);

        return response()->file(Storage::disk('public')->path($document->file), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.str($document->title)->slug().'.pdf"',
        ]);
    }
}
