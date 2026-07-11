<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Services\AttendanceService;
use Illuminate\Http\Request;

class OrgCheckInController extends Controller
{
    /**
     * The page a staff member lands on after scanning their organization's
     * single shared QR code with their own phone and logging in (if not already).
     * The `auth` middleware on this route automatically redirects guests to
     * /login and brings them straight back here afterwards.
     */
    public function show(Company $company)
    {
        $user = auth()->user();

        if ($user->company_id !== $company->id) {
            abort(403, "Your account isn't part of \"{$company->name}\". Ask your admin for the correct check-in link.");
        }

        $checkedIn = app(AttendanceService::class)->currentlyCheckedIn($user);

        return view('org-checkin.show', compact('company', 'checkedIn'));
    }

    /**
     * Tapped from the button on the page above. Identifies the staff member
     * purely from their logged-in session - no per-staff QR token needed.
     */
    public function toggle(Request $request, Company $company, AttendanceService $attendanceService)
    {
        $user = auth()->user();

        if ($user->company_id !== $company->id) {
            abort(403);
        }

        $result = $attendanceService->toggle($user, 'qr_shared_login');

        if (! $result['ok']) {
            return back()->withErrors(['message' => $result['message']]);
        }

        return redirect()->route('org.checkin.show', $company)->with('status', $result['message']);
    }
}
