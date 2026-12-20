<?php

namespace App\Http\Middleware;

use App\Services\Statistics\Recorder;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class RecordPageView
{
    public function __construct(private readonly Recorder $recorder) {}

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    /** Läuft erst nach dem Senden der Antwort. Ein Fehler hier darf die Seite nie stören. */
    public function terminate(Request $request, Response $response): void
    {
        try {
            if ($this->counts($request, $response)) {
                $this->recorder->record($request);
            }
        } catch (Throwable $e) {
            report($e);
        }
    }

    private function counts(Request $request, Response $response): bool
    {
        $purpose = $request->header('Sec-Purpose', $request->header('Purpose', ''));

        return $request->isMethod('GET')
            && $response->getStatusCode() === 200
            && ! str_contains((string) $purpose, 'prefetch')
            && ! $request->hasHeader('X-Inertia-Partial-Component')
            && $request->header('DNT') !== '1'
            && $request->header('Sec-GPC') !== '1'
            && $request->user() === null;
    }
}
