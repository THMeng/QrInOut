<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AttendanceService;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    /**
     * Personal-QR kiosk page: a shared tablet/camera scans each staff member's
     * individual QR badge. Still supported alongside the shared organization QR.
     */
    public function kiosk()
    {
        return view('scan.kiosk');
    }

    /**
     * Called by the kiosk's camera scanner with the raw text decoded from a
     * staff member's personal QR badge (their qr_token).
     */
    public function scan(Request $request, AttendanceService $attendanceService)
    {
        $request->validate([
            'token' => ['required', 'string'],
        ]);

        $token = $request->input('token');
        if (preg_match('/([a-zA-Z0-9]{32})/', $token, $m)) {
            $token = $m[1];
        }

        $user = User::where('qr_token', $token)->first();

        if (! $user) {
            return response()->json(['ok' => false, 'message' => 'QR code not recognized.'], 404);
        }

        $result = $attendanceService->toggle($user, 'qr_badge');

        if (! $result['ok']) {
            return response()->json($result, 403);
        }

        return response()->json([
            'ok' => true,
            'action' => $result['action'],
            'message' => $result['message'],
            'staff' => $user->name,
        ]);
    }
}
