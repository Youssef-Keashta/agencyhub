<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, Tenant $tenant): View
    {
        if ($request->user()->tenant_id !== $tenant->id) {
            abort(404);
        }

        return view('dashboard', ['tenant' => $tenant]);
    }
}