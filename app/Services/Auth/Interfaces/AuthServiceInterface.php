<?php

namespace App\Services\Auth\Interfaces;

use App\Services\Auth\DTO\LoginDTO;

interface AuthServiceInterface
{

    public function login(LoginDTO $loginData): bool;

    public function logout(): void;

}
