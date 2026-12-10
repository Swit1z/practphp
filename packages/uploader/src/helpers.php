<?php
namespace Uploader;

function uploader(string $dir = ''): Uploader
{
    return new Uploader($dir);
}
