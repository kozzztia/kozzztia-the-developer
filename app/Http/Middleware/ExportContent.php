<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use App\Support\ContentStore;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Після кожного збереження в адмінці оновлює JSON у папці content. */
class ExportContent
{
    public function __construct(private readonly ContentStore $content) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethodSafe()) {
            return $next($request);
        }

        // Порожня база не повинна затерти контент із git.
        if (Setting::doesntExist()) {
            $this->content->import();
        }

        $response = $next($request);

        if (! $request->session()->has('errors')) {
            $this->content->export();
        }

        return $response;
    }
}
