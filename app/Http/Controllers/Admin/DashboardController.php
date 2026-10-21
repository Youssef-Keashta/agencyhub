<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Tenant;

class DashboardController extends Controller
{
    
    
    public function __invoke(Request $request): View
    {
        $admin = $request->user('admin');    
        
        $tenantCount = Tenant::count();
            
        return view('admin.dashboard', [
            'admin' => $admin,
            'tenantCount' => $tenantCount
        ]);
    }
}
