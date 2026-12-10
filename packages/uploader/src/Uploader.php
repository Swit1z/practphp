<?php

namespace Uploader;

class Uploader
{
    private string $dir = '';

    public function __construct(string $dir = '')
    {
        $this->dir = $dir;
    }

    //Сохранение загруженного файла под уникальным именем
    public function save(array $file): string
    {
        if (!is_dir($this->dir)) {
            mkdir($this->dir, 0777, true);
        }
        $name = uniqid() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
        move_uploaded_file($file['tmp_name'], $this->dir . '/' . $name);
        return $name;
    }
}
