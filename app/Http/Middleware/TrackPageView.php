<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Compte les pages vues du site public (agrégées par jour et par page), après l'envoi de la réponse.
 * Exclus : administration, appels Livewire, fichiers, robots d'indexation.
 */
class TrackPageView
{
    private const EXCLUDED = ['admin', 'admin/*', 'backoffice', 'backoffice/*', 'livewire/*', 'storage/*', 'up', 'sitemap.xml', 'ressources/*', 'publication/*/telecharger', 'publication/*/lire', '*.ics'];

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! $request->isMethod('GET') || $response->getStatusCode() !== 200 || $request->ajax()
            || $request->is(...self::EXCLUDED)
            || ! str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            || preg_match('/bot|crawl|spider|slurp|facebookexternalhit|preview|monitor|curl|wget/i', (string) $request->userAgent())) {
            return;
        }

        try {
            DB::table('page_views')->upsert(
                [['date' => now()->toDateString(), 'path' => mb_substr('/'.ltrim($request->path(), '/'), 0, 191), 'views' => 1]],
                ['date', 'path'],
                ['views' => DB::raw('page_views.views + 1')],
            );
        } catch (\Throwable) {
            // Les statistiques ne doivent jamais perturber le site.
        }
    }
}
