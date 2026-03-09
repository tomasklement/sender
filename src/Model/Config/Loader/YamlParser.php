<?php

namespace App\Model\Config\Loader;

use Symfony\Component\Yaml\Yaml;
use Symfony\Component\Yaml\Exception\ParseException as YamlParseException;
use App\Model\Config\Loader\YamlParser\ParseException;

class YamlParser implements FileParserInterface
{
    /** @return array<mixed> */
    public function parse(string $configFileContent): array
    {
        try {
            $configYamlData = Yaml::parse($configFileContent);
        } catch (YamlParseException $e) {
            throw new ParseException('General YAML parsing error: ', $e);
        }

        if (!is_array($configYamlData)) {
            throw new ParseException('Parsed YAML content is not an array');
        }

        return $configYamlData;
    }
}
