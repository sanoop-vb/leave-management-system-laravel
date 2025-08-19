<?php

use Illuminate\Support\Facades\Gate;

function authorizeAction(string $permission)
{
    if (Gate::denies('has-permission', $permission)) {
        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'You are not authorized to this page.',
            ], 403);
        }
        return back()->with('status', 'You are not authorized to this page.');
    }
}

