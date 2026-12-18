<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $paymentStatus = (string) $request->query('payment_status', '');
        $q = trim((string) $request->query('q', ''));

        $requests = ConsultationRequest::query()
            ->with(['doctor', 'payment'])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($paymentStatus !== '', fn ($query) => $query->where('payment_status', $paymentStatus))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('patient_name', 'like', '%'.$q.'%')
                        ->orWhere('patient_phone', 'like', '%'.$q.'%')
                        ->orWhere('number', 'like', '%'.$q.'%');
                });
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.consultations.index', compact('requests', 'status', 'paymentStatus', 'q'));
    }

    public function show(ConsultationRequest $consultation): View
    {
        $consultation->load(['doctor', 'payment', 'user']);

        return view('admin.consultations.show', ['consultation' => $consultation]);
    }

    public function update(Request $request, ConsultationRequest $consultation): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,contacted,scheduled,completed,cancelled'],
            'meeting_url' => ['nullable', 'url', 'max:500'],
            'scheduled_at' => ['nullable', 'date'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $consultation->update($data);

        return back()->with('status', 'Consultation request updated.');
    }
}
