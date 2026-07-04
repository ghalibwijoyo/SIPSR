<?php

namespace App\Traits;

use Illuminate\Http\Request;

trait HasSessionFilters
{
    /**
     * Handle session-based filtering and redirection.
     * Returns a redirect response if a redirection is needed, otherwise null.
     */
    protected function handleSessionFilters(Request $request)
    {
        $routeName = $request->route()->getName();
        $sessionKey = 'filter_' . $routeName;

        if ($request->has('reset')) {
            $request->session()->forget($sessionKey);
            return redirect()->route($routeName);
        }

        if ($request->has('_filter')) {
            $request->session()->put($sessionKey, $request->except('page'));
        } else {
            if ($request->session()->has($sessionKey)) {
                $filters = $request->session()->get($sessionKey);
                if (!empty($filters)) {
                    return redirect()->route($routeName, $filters);
                }
            }
        }

        return null;
    }
}
