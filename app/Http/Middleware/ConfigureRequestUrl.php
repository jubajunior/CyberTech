<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class ConfigureRequestUrl
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $isCodespacesHost = str_ends_with($host, '.app.github.dev');
        $isLocalHost = in_array($host, ['localhost', '127.0.0.1'], true);

        if ($isCodespacesHost || $isLocalHost) {
            $scheme = $request->getScheme();
            $port = $request->getPort();
            $defaultPort = $scheme === 'https' ? 443 : 80;
            $authority = $host;

            if ($port !== $defaultPort) {
                $authority .= ':'.$port;
            }

            URL::forceScheme($scheme);
            URL::forceRootUrl($scheme.'://'.$authority);
        }

        return $next($request);
    }
}
