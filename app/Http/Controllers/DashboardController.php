<?php

namespace App\Http\Controllers;

use App\Enums\CampaignStatus;
use App\Models\Campaign;
use App\Models\Client;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, Tenant $tenant): View
    {
        $clientCount = Client::count();

        $activeCampaignCount = Campaign::where('status', CampaignStatus::Active)->count();

        $activeBudget = Campaign::where('status', CampaignStatus::Active)->sum('budget');

        return view('dashboard', [
            'tenant' => $tenant,
            'clientCount' => $clientCount,
            'activeCampaignCount' => $activeCampaignCount,
            'activeBudget' => $activeBudget,
        ]);
    }
}