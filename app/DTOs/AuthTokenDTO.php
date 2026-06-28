<?php

namespace App\DTOs;

readonly class AuthTokenDTO
{
    public function __construct(
        public string $token,
        public string $plainTextToken,
    ) {}
}
