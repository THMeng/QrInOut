<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index()
    {
        $staff = auth()->user()->company->staff()->latest()->paginate(15);

        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
        return view('admin.staff.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $staff = User::create([
            'company_id' => auth()->user()->company_id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'staff',
        ]);

        return redirect()->route('admin.staff.qrcode', $staff)
            ->with('status', 'Staff member created. Here is their QR code.');
    }

    public function qrcode(User $staff)
    {
        $this->authorizeSameCompany($staff);

        return view('admin.staff.qrcode', compact('staff'));
    }

    public function regenerateQr(User $staff)
    {
        $this->authorizeSameCompany($staff);
        $staff->regenerateQrToken();

        return redirect()->route('admin.staff.qrcode', $staff)
            ->with('status', 'QR code regenerated. The old QR code no longer works.');
    }

    public function toggleActive(User $staff)
    {
        $this->authorizeSameCompany($staff);
        $staff->update(['is_active' => ! $staff->is_active]);

        return back()->with('status', $staff->is_active ? 'Staff enabled.' : 'Staff disabled.');
    }

    public function destroy(User $staff)
    {
        $this->authorizeSameCompany($staff);
        $staff->delete();

        return redirect()->route('admin.staff.index')->with('status', 'Staff removed.');
    }

    private function authorizeSameCompany(User $staff): void
    {
        abort_unless($staff->company_id === auth()->user()->company_id, 403);
    }
}
