<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhotographerRegistration;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $recent = PhotographerRegistration::query()
            ->with('photos')
            ->latest()
            ->limit(5)
            ->get();

        $stats = [
            'total' => PhotographerRegistration::count(),
            'this_week' => PhotographerRegistration::where('created_at', '>=', now()->subWeek())->count(),
            'top_spec' => PhotographerRegistration::topSpecialty(),
            'days_left' => max(0, (int) ceil((strtotime(PhotographerRegistration::DEADLINE) - time()) / 86400)),
            'professional' => PhotographerRegistration::where('professional_status', 'professional')->count(),
            'amateur' => PhotographerRegistration::where('professional_status', 'amateur')->count(),
        ];

        return view('admin.dashboard', [
            'recent' => $recent,
            'stats' => $stats,
            'specialtyLabels' => PhotographerRegistration::SPECIALTY_LABELS,
        ]);
    }
}
