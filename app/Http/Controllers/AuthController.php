<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\Auth\Interfaces\AuthServiceInterface;

class AuthController extends Controller
{

    public function showLoginForm(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        return view('auth.login');
    }

    public function login(
        LoginRequest $loginRequest,
        AuthServiceInterface $authService
    ): \Illuminate\Http\RedirectResponse
    {
        if ($authService->login($loginRequest->getData()))
        {
            return redirect()->route('index');
        }

        return back()->withErrors(['email' => 'Login failed. Please check your email and password.']);
    }

    public function logout(AuthServiceInterface $authService): \Illuminate\Http\RedirectResponse
    {
        $authService->logout();

        return redirect()->route('index');
    }

}
