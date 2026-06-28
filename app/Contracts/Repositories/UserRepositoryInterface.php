<?php

namespace App\Contracts\Repositories;

use App\DTOs\RegisterUserDTO;
use App\Models\User;

interface UserRepositoryInterface
{
    public function findByEmail(string $email): ?User;

    public function create(RegisterUserDTO $dto): User;
}
