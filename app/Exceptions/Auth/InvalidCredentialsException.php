<?php

namespace App\Exceptions\Auth;

use Exception;
use Symfony\Component\HttpFoundation\Response;

class InvalidCredentialsException extends Exception
{
    public function __construct()
    {
        parent::__construct(__('Invalid email or password.'), Response::HTTP_UNAUTHORIZED);
    }
}
