<?php

namespace App\Http\Controllers;

use App\Mail\OtpCodeMail;
use App\Models\User;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\ActivityLog;
use App\Models\OtpCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SettingsController extends Controller
{
    public function index(): View
    {
        $users = User::paginate(20);
        $roomTypes = RoomType::all();

        return view('settings.index', compact('users', 'roomTypes'));
    }

    public function createUser(): View
    {
        return view('settings.create-user');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string',
            'email'    => 'required|email|unique:users',
            'password' => [
                'required',
                'string',
                'min:8',
                'max:12',
                'confirmed',
                'regex:/[A-Z]/',
                'regex:/[\W_]/',
            ],
            'role'    => 'required|in:admin,staff',
            'phone'   => ['nullable', 'regex:/^09\d{9}$/'],
            'address' => 'nullable|string',
        ], [
            'password.min'     => 'Password must be at least 8 characters.',
            'password.max'     => 'Password must not exceed 12 characters.',
            'password.regex'   => 'Password must contain at least 1 uppercase letter and 1 special character.',
            'password.confirmed' => 'Passwords do not match.',
            'phone.regex'      => 'Phone number must be 11 digits and start with 09 (e.g. 09XXXXXXXXX).',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'status' => 'active',
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'module' => 'settings',
            'description' => 'Created user account for ' . $validated['name'],
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('settings.index')->with('success', 'User created successfully!');
    }

    public function editUser(User $user): View
    {
        return view('settings.edit-user', compact('user'));
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,staff',
            'status' => 'required|in:active,inactive',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $user->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'module' => 'settings',
            'description' => 'Updated user account for ' . $user->name,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('settings.index')->with('success', 'User updated successfully!');
    }

    public function deleteUser(User $user): RedirectResponse
    {
        $user->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'module' => 'settings',
            'description' => 'Deleted user account for ' . $user->name,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('settings.index')->with('success', 'User deleted successfully!');
    }

    public function initiatePasswordChange(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'new_password' => [
                'required', 'string', 'min:8', 'max:12', 'confirmed',
                'regex:/[A-Z]/', 'regex:/[\W_]/',
            ],
        ], [
            'new_password.min'       => 'Password must be at least 8 characters.',
            'new_password.max'       => 'Password must not exceed 12 characters.',
            'new_password.regex'     => 'Password must contain at least 1 uppercase letter and 1 special character.',
            'new_password.confirmed' => 'Passwords do not match.',
        ]);

        $admin = auth()->user();

        OtpCode::where('user_id', $admin->id)->where('used', false)->delete();

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        OtpCode::create([
            'user_id'    => $admin->id,
            'code'       => $code,
            'expires_at' => now()->addMinutes(10),
            'used'       => false,
        ]);

        Mail::to($admin->email)->send(new OtpCodeMail($code, $admin->name, 'password_change'));

        $request->session()->put('pw_change_' . $user->id, Hash::make($request->new_password));

        return redirect()->route('settings.change-password.verify', $user);
    }

    public function showPasswordChangeVerify(Request $request, User $user): View|RedirectResponse
    {
        if (!$request->session()->has('pw_change_' . $user->id)) {
            return redirect()->route('settings.edit-user', $user);
        }

        return view('settings.change-password-verify', compact('user'));
    }

    public function confirmPasswordChange(Request $request, User $user): RedirectResponse
    {
        $sessionKey = 'pw_change_' . $user->id;

        if (!$request->session()->has($sessionKey)) {
            return redirect()->route('settings.edit-user', $user);
        }

        $request->validate(['code' => ['required', 'string', 'size:6']]);

        $admin = auth()->user();

        $otp = OtpCode::where('user_id', $admin->id)
            ->where('code', $request->code)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otp) {
            return back()->withErrors(['code' => 'The verification code is invalid or has expired.']);
        }

        $otp->update(['used' => true]);

        $user->update(['password' => $request->session()->pull($sessionKey)]);

        ActivityLog::create([
            'user_id'     => $admin->id,
            'action'      => 'update',
            'module'      => 'settings',
            'description' => 'Changed password for user ' . $user->name,
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('settings.edit-user', $user)->with('success', 'Password changed successfully!');
    }

    public function resendPasswordChangeOtp(Request $request, User $user): RedirectResponse
    {
        if (!$request->session()->has('pw_change_' . $user->id)) {
            return redirect()->route('settings.edit-user', $user);
        }

        $admin = auth()->user();

        OtpCode::where('user_id', $admin->id)->where('used', false)->delete();

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        OtpCode::create([
            'user_id'    => $admin->id,
            'code'       => $code,
            'expires_at' => now()->addMinutes(10),
            'used'       => false,
        ]);

        Mail::to($admin->email)->send(new OtpCodeMail($code, $admin->name, 'password_change'));

        return back()->with('resent', 'A new verification code has been sent to your email.');
    }

    public function createRoomType(): View
    {
        return view('settings.create-room-type');
    }

    public function storeRoomType(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:room_types',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'price_per_night' => 'required|numeric|min:0',
            'extra_person_rate' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        RoomType::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'module' => 'settings',
            'description' => 'Created room type: ' . $validated['name'],
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('settings.index')->with('success', 'Room type created successfully!');
    }

    public function editRoomType(RoomType $roomType): View
    {
        return view('settings.edit-room-type', compact('roomType'));
    }

    public function updateRoomType(Request $request, RoomType $roomType): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:room_types,name,' . $roomType->id,
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'price_per_night' => 'required|numeric|min:0',
            'extra_person_rate' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $roomType->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'module' => 'settings',
            'description' => 'Updated room type: ' . $roomType->name,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('settings.index')->with('success', 'Room type updated successfully!');
    }

    public function deleteRoomType(RoomType $roomType): RedirectResponse
    {
        $roomType->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'module' => 'settings',
            'description' => 'Deleted room type: ' . $roomType->name,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('settings.index')->with('success', 'Room type deleted successfully!');
    }

    public function activityLogs(): View
    {
        $logs = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('settings.activity-logs', compact('logs'));
    }

    public function staffProfile(): View
    {
        $user = auth()->user();
        return view('settings.staff-profile', compact('user'));
    }

    public function updateStaffProfile(Request $request): RedirectResponse
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $user->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'module' => 'staff-profile',
            'description' => 'Updated own profile',
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('settings.staff-profile')->with('success', 'Profile updated successfully!');
    }

    public function createRoom(): View
    {
        // Only admins can create rooms
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Only administrators can create rooms.');
        }

        $roomTypes = RoomType::where('status', 'active')->get();
        return view('settings.create-room', compact('roomTypes'));
    }

    public function storeRoom(Request $request): RedirectResponse
    {
        // Only admins can create rooms
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Only administrators can create rooms.');
        }

        $validated = $request->validate([
            'room_number' => 'required|string|unique:rooms',
            'room_type_id' => 'required|exists:room_types,id',
            'status' => 'required|in:available,reserved,occupied,cleaning,maintenance',
            'floor' => 'nullable|integer',
            'notes' => 'nullable|string',
        ]);

        Room::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'module' => 'rooms',
            'description' => 'Created room ' . $validated['room_number'],
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room created successfully!');
    }
}
