<?php

namespace App\Exceptions;

use Exception;

class RoleHasUsersException extends Exception
{
    protected $message = 'Cannot delete role with associated users';
    protected $code = 422;
}
