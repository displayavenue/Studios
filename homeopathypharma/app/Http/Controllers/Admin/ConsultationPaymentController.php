<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationPaymentController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $paymentStatus = (string) $request->query('payment_status', 'paid');

        $payments = ConsultationRequest::query()
            ->with(['doctor', 'payment'])
            ->when($paymentStatus !== '', fn ($query) => $query->where('payment_status', $paymentStatus))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('patient_name', 'like', '%'.$q.'%')
                        ->orWhere('patient_phone', 'like', '%'.$q.'%')
                        ->orWhere('patient_email', 'like', '%'.$q.'%')
                        ->orWhere('number', 'like', '%'.$q.'%');
                });
            })
            ->orderByRaw("CASE WHEN paid_at IS NULL THEN 1 ELSE 0 END")
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->paginate(30)
            ->withQueryString();

        return view('admin.consultations.payments', [
            'payments' => $payments,
            'q' => $q,
            'paymentStatus' => $paymentStatus,
        ]);
    }
}
