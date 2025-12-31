<?php

namespace App\Model\Template;

use App\Model\Template;
use App\Model\FileSystem;

class File extends Text
{
    public function __construct(
        string $templateFileName,
        string $templatesDir,
        FileSystem $fileSystem,
        bool $escapeReplacementsHTML = false
    ) {
        $templateContent = $fileSystem->getFileContents($templatesDir . $templateFileName);
        parent::__construct($templateContent, $escapeReplacementsHTML);
    }
}
