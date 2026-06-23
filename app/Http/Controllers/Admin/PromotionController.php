<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePromotionRequest;
use App\Jobs\SendPromotionDelivery;
use App\Models\PhotographerRegistration;
use App\Models\Promotion;
use App\Models\PromotionDelivery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function index(): View
    {
        $promotions = Promotion::query()
            ->with('creator')
            ->latest()
            ->paginate(12);

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create(): View
    {
        $registrations = PhotographerRegistration::query()
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'phone', 'professional_status', 'specialties']);

        return view('admin.promotions.create', [
            'registrations' => $registrations,
            'specialtyLabels' => PhotographerRegistration::SPECIALTY_LABELS,
        ]);
    }

    public function store(StorePromotionRequest $request): RedirectResponse
    {
        $sendEmail = $request->boolean('send_email');
        $sendSms = $request->boolean('send_sms');
        $recipientIds = $request->input('recipients', []);

        $registrations = PhotographerRegistration::query()
            ->whereIn('id', $recipientIds)
            ->get();

        $promotion = DB::transaction(function () use ($request, $sendEmail, $sendSms, $registrations) {
            $promotion = Promotion::create([
                'created_by' => $request->user()->id,
                'title' => $request->input('title'),
                'message' => $request->input('message'),
                'send_email' => $sendEmail,
                'send_sms' => $sendSms,
                'status' => Promotion::STATUS_SENDING,
                'total_recipients' => $registrations->count(),
            ]);

            foreach ($registrations as $registration) {
                if ($sendEmail && filled($registration->email)) {
                    $delivery = PromotionDelivery::create([
                        'promotion_id' => $promotion->id,
                        'photographer_registration_id' => $registration->id,
                        'channel' => PromotionDelivery::CHANNEL_EMAIL,
                        'recipient' => $registration->email,
                    ]);

                    SendPromotionDelivery::dispatchSync($delivery);
                }

                if ($sendSms && filled($registration->phone)) {
                    $delivery = PromotionDelivery::create([
                        'promotion_id' => $promotion->id,
                        'photographer_registration_id' => $registration->id,
                        'channel' => PromotionDelivery::CHANNEL_SMS,
                        'recipient' => $registration->phone,
                    ]);

                    SendPromotionDelivery::dispatchSync($delivery);
                }
            }

            $promotion->refreshCompletionStatus();

            return $promotion;
        });

        $sent = $promotion->emails_sent + $promotion->sms_sent;
        $failed = $promotion->emails_failed + $promotion->sms_failed;

        return redirect()
            ->route('admin.promotions.show', $promotion)
            ->with('success', "Promotion sent to {$sent} recipient(s)".($failed ? " ({$failed} failed)" : '').'.');
    }

    public function show(Promotion $promotion): View
    {
        $promotion->load(['creator', 'deliveries.registration']);

        $deliveries = $promotion->deliveries()
            ->with('registration')
            ->latest()
            ->paginate(25);

        return view('admin.promotions.show', compact('promotion', 'deliveries'));
    }
}
