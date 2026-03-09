<?php

namespace App\Model\ParametrizedString;

use App\Model\FileSystem;
use App\Model\AppConfig;
use App\Model\ParametrizedString;
use App\Model\ParametrizedString\Replacements;

class Factory
{
    public function __construct(
        private readonly FileSystem $fileSystem,
        private readonly AppConfig $appConfig,
    ) {
    }

    public function createFromText(string $text, Replacements $replacements): ParametrizedString
    {
        return ParametrizedString::create($text, $replacements);
    }

    public function createFromFile(string $templateFileName, Replacements $replacements): ParametrizedString
    {
        $text = $this->fileSystem->getFileContents($this->appConfig->getTemplatesDir() . $templateFileName);

        return $this->createFromText($text, $replacements);
    }
}
