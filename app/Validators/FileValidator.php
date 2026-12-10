<?php

namespace Validators;

use Src\Validator\AbstractValidator;

class FileValidator extends AbstractValidator
{

    protected string $message = 'Field :field must be a file';

    public function rule(): bool
    {
        //Если файл не загружали, то проверка пройдена
        if (!isset($this->value['error']) || $this->value['error'] === UPLOAD_ERR_NO_FILE) {
            return true;
        }
        return $this->value['error'] === UPLOAD_ERR_OK;
    }
}
