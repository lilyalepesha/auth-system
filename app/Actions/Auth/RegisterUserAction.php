<?php

namespace App\Actions\Auth;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\DTOs\AuthTokenDTO;
use App\DTOs\RegisterUserDTO;
use App\Exceptions\Auth\UserAlreadyExistsException;

readonly class RegisterUserAction
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {}

    public function execute(RegisterUserDTO $dto): AuthTokenDTO
    {
        if ($this->userRepository->findByEmail($dto->email)) {
            throw new UserAlreadyExistsException();
        }

        $user = $this->userRepository->create($dto);

        $token = $user->createToken('auth-token');

        return new AuthTokenDTO(
            token: $token->accessToken,
            plainTextToken: $token->plainTextToken,
        );
    }
}
