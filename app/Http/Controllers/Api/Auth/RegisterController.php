<?php

namespace App\Http\Controllers\Api\Auth;

use App\Actions\Auth\RegisterUserAction;
use App\DTOs\RegisterUserDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;

class RegisterController extends Controller
{
    public function __invoke(
        RegisterRequest $request,
        RegisterUserAction $action,
    ): JsonResponse {
        $dto = RegisterUserDTO::fromRequest($request);

        $authToken = $action->execute($dto);

        return response()->json([
            'message' => __('User registered successfully.'),
            'token' => $authToken->plainTextToken,
        ], JsonResponse::HTTP_CREATED);
    }
}
