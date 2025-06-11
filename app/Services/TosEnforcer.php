<?php
namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class TosEnforcer
{
    public static function logViolation(User $user, string $action, array $violatedTerms, string $details = null)
    {
        $log = ActivityLog::create([
            'user_id' => $user->id,
            'action' => $action,
            'ip_address' => request()->ip(),
            'details' => $details,
            'violated_terms' => implode(',', $violatedTerms),
        ]);

        $violationCount = ActivityLog::where('user_id', $user->id)
            ->whereNotNull('violated_terms')
            ->count();

        if ($violationCount == 1) {
            // First violation: send warning
            Mail::to($user->email)->send(new \App\Mail\TosWarningMail($user, $violatedTerms));
        } elseif ($violationCount >= 2) {
            // Second violation: suspend account and send suspension mail
            $user->update(['account_status' => 'suspended']);
            Mail::to($user->email)->send(new \App\Mail\TosSuspensionMail($user, $violatedTerms));
        }
    }
}
