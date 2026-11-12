<?php

namespace App\Http\Controllers\Nantli;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use Illuminate\View\View;

class PlatformDashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalInstitutions = Institution::query()->count();

        $activeInstitutions = Institution::query()
            ->where('status', 'active')
            ->count();

        $suspendedInstitutions = Institution::query()
            ->where('status', 'suspended')
            ->count();

        $recentInstitutions = Institution::query()
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('nantli.dashboard', [
            'totalInstitutions' => $totalInstitutions,
            'activeInstitutions' => $activeInstitutions,
            'suspendedInstitutions' => $suspendedInstitutions,
            'recentInstitutions' => $recentInstitutions,
        ]);
    }
}
