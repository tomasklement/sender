<?php

namespace App\Model;

class AppConfig
{
    public function getConfigDir(): string
    {
        return __DIR__ . '/../../config/';
    }

    public function getAuthPluginPath(): string
    {
        return __DIR__ . '/../../plugin/Auth.php';
    }

    public function getTemplatesDir(): string
    {
        return __DIR__ . '/../../template/';
    }

    public function getSampleConfigFilename(): string
    {
        return 'sample.yaml';
    }
}
