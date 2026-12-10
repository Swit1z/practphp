<?php

namespace Validators;

use Src\Validator\AbstractValidator;

class ImageValidator extends AbstractValidator
{

    protected string $message = 'Field :field must be an image';

    public function rule(): bool
    {
        //Если файл не загружали, то проверка пройдена
        if (empty($this->value['tmp_name'])) {
            return true;
        }
        //Максимальный размер файла в мегабайтах передается аргументом
        $maxSize = ($this->args[0] ?? 2) * 1024 * 1024;
        $extension = strtolower(pathinfo($this->value['name'], PATHINFO_EXTENSION));
        return $this->value['size'] <= $maxSize && in_array($extension, ['jpg', 'jpeg', 'png', 'gif']);
    }
}
