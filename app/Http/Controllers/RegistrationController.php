<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePhotographerRegistrationRequest;
use App\Models\PhotographerRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function create(): View
    {
        return view('registration');
    }

    public function store(StorePhotographerRegistrationRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $registration = PhotographerRegistration::create([
                'name' => $request->string('name')->value(),
                'gender' => $request->input('gender'),
                'dob' => $request->date('dob'),
                'phone' => $request->string('phone')->value(),
                'email' => $request->string('email')->value(),
                'address' => $request->input('address'),
                'nationality' => $request->input('nationality'),
                'has_id' => $request->input('has_id') === '1',
                'id_number' => $request->input('id_number'),
                'experience' => $request->input('experience'),
                'camera' => $request->input('camera'),
                'professional_status' => $request->input('professional_status'),
                'specialties' => $request->input('specialties', []),
                'social_links' => $request->input('social_links'),
                'prior_exhibition' => $request->input('prior_exhibition') === '1',
                'prior_details' => $request->input('prior_details'),
                'motivation' => $request->string('motivation')->value(),
                'consent' => true,
            ]);

            foreach ($request->file('photos', []) as $index => $photo) {
                $path = $photo->store("registrations/{$registration->id}", 'public');

                $registration->photos()->create([
                    'path' => $path,
                    'sort_order' => $index + 1,
                ]);
            }
        });

        return redirect()->route('registration.success');
    }

    public function success(): View
    {
        return view('registration-success');
    }
}
