<?php

namespace Validators;

use Src\Validator\AbstractValidator;

class LoginValidator extends AbstractValidator
{

    protected string $message = 'Field :field must contain only letters and numbers';

    public function rule(): bool
    {
        return (bool)preg_match('/^[a-zA-Z0-9_]+$/', $this->value);
    }
}
