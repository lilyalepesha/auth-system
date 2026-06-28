<?php

namespace App\Repositories;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\DTOs\RegisterUserDTO;
use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
    public function findByEmail(string $email): ?User
    {
        return User::whereEmail($email)->first();
    }

    public function create(RegisterUserDTO $dto): User
    {
        return User::create($dto->toArray());
    }
}
