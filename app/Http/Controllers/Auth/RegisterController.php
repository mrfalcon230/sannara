<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

final class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'اكتب اسمك.',
            'email.required' => 'اكتب إيميلك.',
            'email.unique' => 'الإيميل ده متسجّل قبل كده.',
            'password.confirmed' => 'كلمتا السر مش متطابقتين.',
            'password.min' => 'كلمة السر لازم ٨ حروف على الأقل.',
        ]);

        $user = User::query()->create($data);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('verification.notice');
    }
}
