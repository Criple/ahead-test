<?php

namespace App\Services\Auth;

use App\Services\Auth\DTO\LoginDTO;
use App\Services\Auth\Interfaces\AuthServiceInterface;
use Illuminate\Support\Facades\Auth;

class AuthService implements AuthServiceInterface
{

    public function login(LoginDTO $loginData): bool
    {
        $credentials = [
            'email' => $loginData->email,
            'password' => $loginData->password
        ];

        if (Auth::attempt($credentials)) {
            return true;
        }

        return false;
    }

    public function logout(): void
    {
        Auth::logout();
    }

}
