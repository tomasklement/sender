<?php

namespace App\Model\Config\Loader;

interface FileLoaderInterface
{
    public function loadFile(string $filePath): string;
}
