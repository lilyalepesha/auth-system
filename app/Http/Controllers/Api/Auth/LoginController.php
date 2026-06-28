<?php

namespace App\Http\Controllers\Api\Auth;

use App\Actions\Auth\LoginUserAction;
use App\DTOs\LoginUserDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller
{
    public function __invoke(
        LoginRequest $request,
        LoginUserAction $action,
    ): JsonResponse {
        $dto = LoginUserDTO::fromRequest($request);

        $authToken = $action->execute($dto);

        return response()->json([
            'message' => __('User logged in successfully.'),
            'token' => $authToken->plainTextToken,
        ]);
    }
}
