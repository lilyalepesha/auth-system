<?php

namespace App\Exceptions\Auth;

use Exception;
use Symfony\Component\HttpFoundation\Response;

class UserAlreadyExistsException extends Exception
{
    public function __construct()
    {
        parent::__construct(__('User with this email already exists.'), Response::HTTP_CONFLICT);
    }
}
