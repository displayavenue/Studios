<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\ConsultationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $this->claimOrphanConsultations($user);

        $consultations = ConsultationRequest::query()
            ->forAccountUser($user)
            ->with(['doctor', 'payment'])
            ->latest()
            ->paginate(15);

        return view('account.consultations', compact('consultations'));
    }

    public function show(Request $request, ConsultationRequest $consultation): View
    {
        /** @var User $user */
        $user = $request->user();

        abort_unless($this->ownsConsultation($user, $consultation), 403);

        if ($consultation->user_id === null) {
            $consultation->update(['user_id' => $user->id]);
        }

        $consultation->load(['doctor', 'payment']);

        return view('account.consultation-show', compact('consultation'));
    }

    private function claimOrphanConsultations(User $user): void
    {
        $digits = preg_replace('/\D+/', '', (string) $user->phone);
        if ($digits === '' || strlen($digits) < 10) {
            return;
        }

        $last10 = substr($digits, -10);

        ConsultationRequest::query()
            ->whereNull('user_id')
            ->where(function ($query) use ($user, $last10) {
                $query->where('patient_phone', $user->phone)
                    ->orWhere('patient_phone', 'like', '%'.$last10);
            })
            ->update(['user_id' => $user->id]);
    }

    private function ownsConsultation(User $user, ConsultationRequest $consultation): bool
    {
        if ((int) $consultation->user_id === (int) $user->id) {
            return true;
        }

        $digits = preg_replace('/\D+/', '', (string) $user->phone);
        if ($digits === '' || strlen($digits) < 10) {
            return false;
        }

        $patientDigits = preg_replace('/\D+/', '', (string) $consultation->patient_phone);

        return $patientDigits !== '' && str_ends_with($patientDigits, substr($digits, -10));
    }
}
