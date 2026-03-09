<?php

namespace Tests\Model\Config;

use PHPUnit\Framework\TestCase;
use App\Model\Config\Loader\YamlParser;
use App\Model\Config\Loader\YamlParser\ParseException;

const VALID_YAML = <<<YAML
name: sample_notification
sender:
  email: "some@email.com"
YAML;

class YamlParserTest extends TestCase
{
    public function testParseSuccess(): void
    {
        $parser = new YamlParser();

        $data = $parser->parse(VALID_YAML);

        $this->assertArrayHasKey('name', $data);
        $this->assertEquals('sample_notification', $data['name']);
        $this->assertArrayHasKey('sender', $data);
        $this->assertIsArray($data['sender']);
        $this->assertArrayHasKey('email', $data['sender']);
        $this->assertEquals('some@email.com', $data['sender']['email']);
    }

    public function testParseFailEmpty(): void
    {
        $parser = new YamlParser();

        $this->expectException(ParseException::class);
        $this->expectExceptionMessage(
            'Parsed YAML content is not an array'
        );

        $parser->parse('');
    }

    public function testParseFailFormat(): void
    {
        $parser = new YamlParser();

        $this->expectException(ParseException::class);
        $this->expectExceptionMessage(
            'Parsed YAML content is not an array'
        );

        $parser->parse('WRONG');
    }
}
