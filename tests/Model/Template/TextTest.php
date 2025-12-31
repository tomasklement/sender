<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Model\Template\Text;

class TextTest extends TestCase
{
    public function testTextWithHTMLAllowed(): void
    {
        $text = new Text('Hello {{NAME}}', false);
        $text->addReplacement('NAME', '<John>');
        $this->assertEquals('Hello <John>', (string) $text);
    }

    public function testTextWithHTMLEscaped(): void
    {
        $text = new Text('Hello {{NAME}}', true);
        $text->addReplacement('NAME', '<John>');
        $this->assertEquals('Hello &lt;John&gt;', (string) $text);
    }

    public function testTextWithNestedTemplate(): void
    {
        $text = new Text('Hello {{NAME}}');
        $nestedText = new Text('Mr. {{FIRST_NAME}} {{LAST_NAME}}');
        $nestedText->setReplacements([
            'FIRST_NAME' => 'John',
            'LAST_NAME' => 'Doe',
        ]);
        $text->addReplacement('NAME', $nestedText);
        $this->assertEquals('Hello Mr. John Doe', (string) $text);
    }
}
