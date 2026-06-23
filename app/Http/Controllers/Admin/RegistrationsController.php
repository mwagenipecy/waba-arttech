<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhotographerRegistration;
use Illuminate\View\View;

class RegistrationsController extends Controller
{
    public function index(): View
    {
        $registrations = PhotographerRegistration::query()
            ->with('photos')
            ->latest()
            ->paginate(15);

        return view('admin.registrations.index', [
            'registrations' => $registrations,
            'specialtyLabels' => PhotographerRegistration::SPECIALTY_LABELS,
        ]);
    }
}
