<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['nullable', 'string', 'max:20'],
            'birthdate' => ['nullable', 'date'],
            'purok' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'in:resident,admin'],
        ]);

        $addressDetails = null;
        if ($request->filled('purok')) {
            $addressDetails = json_encode([
                'purok' => $request->purok,
                'barangay' => $request->barangay ?? '',
                'municipality' => $request->municipality ?? '',
                'province' => $request->province ?? '',
            ]);
        }

        $userId = DB::table('users')->insertGetId([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'birthdate' => $request->birthdate,
            'address_details' => $addressDetails,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $user = DB::table('users')->where('id', $userId)->first();

        event(new Registered($user));

        Auth::loginUsingId($userId);

        return redirect(route('dashboard', absolute: false));
    }
}
