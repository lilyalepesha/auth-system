<?php

namespace App\Actions\Auth;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\DTOs\AuthTokenDTO;
use App\DTOs\LoginUserDTO;
use App\Exceptions\Auth\InvalidCredentialsException;
use Illuminate\Support\Facades\Hash;

readonly class LoginUserAction
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {}

    public function execute(LoginUserDTO $dto): AuthTokenDTO
    {
        $user = $this->userRepository->findByEmail($dto->email);

        if (! $user || ! Hash::check($dto->password, $user->password)) {
            throw new InvalidCredentialsException();
        }

        $token = $user->createToken('auth-token');

        return new AuthTokenDTO(
            token: $token->accessToken,
            plainTextToken: $token->plainTextToken,
        );
    }
}
