<?php

namespace App\Http\Middleware;

use App\Http\Controllers\Proposal\Traits\HandleUploads;
use Closure;
use Illuminate\Http\Request;

// remove this after all files are validated
class ValidateUploads
{
    use HandleUploads;

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $this->validateUploads();

        return $next($request);
    }
}
