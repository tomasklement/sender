<?php

namespace App\Model\Template;

use App\Model\FileSystem;

class Factory
{
    public function __construct(
        private readonly FileSystem $fileSystem,
        private readonly string $templatesDir
    ) {
    }

    public function createTextTemplate(string $text, bool $escapeReplacementsHTML = false): Text
    {
        return new Text($text, $escapeReplacementsHTML);
    }

    public function createFileTemplate(string $templateFileName, bool $escapeReplacementsHTML = false): File
    {
        return new File(
            $templateFileName,
            $this->templatesDir,
            $this->fileSystem,
            $escapeReplacementsHTML
        );
    }
}
