<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhotographerRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PhotographerController extends Controller
{
    public function show(PhotographerRegistration $photographer): View
    {
        $photographer->load('photos');

        return view('admin.photographer', [
            'registration' => $photographer,
            'specialtyLabels' => PhotographerRegistration::SPECIALTY_LABELS,
        ]);
    }

    public function destroy(PhotographerRegistration $photographer): RedirectResponse
    {
        Storage::disk('public')->deleteDirectory("registrations/{$photographer->id}");
        $photographer->delete();

        return redirect()
            ->route('admin.registrations.index')
            ->with('success', 'Registration deleted successfully.');
    }
}
