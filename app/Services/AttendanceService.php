<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Support\Carbon;

class AttendanceService
{
    public function __construct(private TelegramService $telegram)
    {
    }

    /**
     * Toggle check-in / check-out for a given user. Used by:
     * - ScanController (personal QR badge scanned by a kiosk camera)
     * - OrgCheckInController (one shared organization QR, staff scan with their own
     *   phone, log in, then tap the button - identified by the authenticated session
     *   instead of a per-staff QR token)
     *
     * @return array{ok:bool, action?:string, message:string, attendance?:Attendance}
     */
    public function toggle(User $user, string $method = 'qr'): array
    {
        if (! $user->is_active) {
            return ['ok' => false, 'message' => 'This staff account is disabled.'];
        }

        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('work_date', $today)
            ->whereNull('check_out_at')
            ->latest('id')
            ->first();

        if ($attendance) {
            $attendance->update([
                'check_out_at' => now(),
                'check_out_method' => $method,
            ]);

            $this->telegram->send($user->company, $this->telegram->checkOutMessage($user, $attendance));

            return [
                'ok' => true,
                'action' => 'check_out',
                'message' => "Goodbye, {$user->name}! Checked out at ".$attendance->check_out_at->format('H:i:s'),
                'attendance' => $attendance,
            ];
        }

        $attendance = Attendance::create([
            'company_id' => $user->company_id,
            'user_id' => $user->id,
            'work_date' => $today,
            'check_in_at' => now(),
            'check_in_method' => $method,
        ]);

        $this->telegram->send($user->company, $this->telegram->checkInMessage($user, $attendance));

        return [
            'ok' => true,
            'action' => 'check_in',
            'message' => "Welcome, {$user->name}! Checked in at ".$attendance->check_in_at->format('H:i:s'),
            'attendance' => $attendance,
        ];
    }

    /**
     * Is this user currently in an open (checked-in, not yet checked-out) session today?
     */
    public function currentlyCheckedIn(User $user): bool
    {
        return Attendance::where('user_id', $user->id)
            ->whereDate('work_date', Carbon::today())
            ->whereNull('check_out_at')
            ->exists();
    }
}
