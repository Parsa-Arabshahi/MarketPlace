<?php

namespace App\Modules\Identity\Controllers;

use App\Modules\Identity\Enums\Role;
use App\Modules\Identity\Requests\RegisterRequest;
use App\Modules\Identity\Services\RegisterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController
{
    public function register(RegisterRequest $request, RegisterService $service)
    {
        $user = $service->register($request->validated());
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->isSeller() ? 'seller.products.index' : 'products.index');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required|string']);

        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect()->route(match ($request->user()->role) {
            Role::ADMIN => 'admin.orders.index',
            Role::SELLER => 'seller.products.index',
            default => 'products.index',
        });
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
