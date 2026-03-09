<?php

namespace Tests\Model\Notification\Composer;

use PHPUnit\Framework\TestCase;
use App\Model\Notification\Composer\Message;
use App\Model\Config\Notification\MessageConfigInterface;
use App\Model\ParametrizedString\Factory as ParametrizedStringFactory;
use App\Model\ParametrizedString\Replacements;
use App\Model\ParametrizedString\Replacement;
use App\Model\ParametrizedString;

class MessageTest extends TestCase
{
    public function testCompose(): void
    {
        $replacements = Replacements::create()
            ->addReplacement(Replacement::create('NAME', 'John'))
            ->addReplacement(Replacement::create('DATE', '2024-06-01'));

        $headerTemplateContent = 'Hello {{NAME}}';
        $bodyTemplateContent   = 'Something happened on {{DATE}}';
        $mainTemplateFileName  = 'default.html';

        $config = $this->createStub(MessageConfigInterface::class);
        $config->method('getHeader')->willReturn($headerTemplateContent);
        $config->method('getBody')->willReturn($bodyTemplateContent);
        $config->method('getTemplate')->willReturn($mainTemplateFileName);

        $headerTemplate = ParametrizedString::create($headerTemplateContent, $replacements);
        $bodyTemplate   = ParametrizedString::create($bodyTemplateContent, $replacements);

        $parametrizedStringFactory = $this->createMock(ParametrizedStringFactory::class);
        $parametrizedStringFactory->expects($this->exactly(2))
            ->method('createFromText')
            ->willReturnMap([
                [$headerTemplateContent, $replacements, $headerTemplate],
                [$bodyTemplateContent,  $replacements, $bodyTemplate],
            ]);


        $layoutReplacements = Replacements::create()
            ->addReplacement(Replacement::create('header', $headerTemplate))
            ->addReplacement(Replacement::create('body', $bodyTemplate));


        $mainTemplate = ParametrizedString::create('<h1>{{HEADER}}</h1><p>{{BODY}}</p>', $layoutReplacements);

        $parametrizedStringFactory->expects($this->once())
            ->method('createFromFile')
            ->with($mainTemplateFileName, $layoutReplacements)
            ->willReturn($mainTemplate);

        $messageComposer = new Message($parametrizedStringFactory);

        $result = $messageComposer->compose($config, $replacements);

        $this->assertSame('<h1>Hello John</h1><p>Something happened on 2024-06-01</p>', (string) $result);
    }
}
