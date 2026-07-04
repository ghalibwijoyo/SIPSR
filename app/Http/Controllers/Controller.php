<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * Apply sorting logic based on request parameters.
     * Returns an array with [sortColumn, sortDirection].
     */
    protected function applySorting(\Illuminate\Http\Request $request, $defaultCol = 'created_at', $defaultDir = 'desc', $allowedSorts = [])
    {
        $sortCol = $request->input('sort', $defaultCol);
        $sortDir = $request->input('dir', $defaultDir);

        if (! in_array($sortCol, $allowedSorts)) {
            $sortCol = $defaultCol;
        }
        if (! in_array(strtolower($sortDir), ['asc', 'desc'])) {
            $sortDir = $defaultDir;
        }

        return [$sortCol, $sortDir];
    }
}
