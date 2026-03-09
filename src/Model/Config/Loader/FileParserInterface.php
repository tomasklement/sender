<?php

namespace App\Model\Config\Loader;

interface FileParserInterface
{
    /** @return array<mixed> */
    public function parse(string $fileContent): array;
}
