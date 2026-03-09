<?php

namespace Tests\Model\Notification\Composer;

use PHPUnit\Framework\TestCase;
use App\Model\Notification\Composer\Subject;
use App\Model\Config\Notification\SubjectConfigInterface;
use App\Model\ParametrizedString\Factory as ParametrizedStringFactory;
use App\Model\ParametrizedString\Replacements;
use App\Model\ParametrizedString\Replacement;
use App\Model\ParametrizedString;

class SubjectTest extends TestCase
{
    public function testCompose(): void
    {
        $replacements = Replacements::create()
            ->addReplacement(Replacement::create('NAME', 'John'));

        $subjectTemplateContent = 'Hello {{NAME}}';

        $config = $this->createStub(SubjectConfigInterface::class);
        $config->method('getSubject')->willReturn($subjectTemplateContent);

        $subjectTemplate = ParametrizedString::create($subjectTemplateContent, $replacements);

        $parametrizedStringFactory = $this->createMock(ParametrizedStringFactory::class);
        $parametrizedStringFactory->expects($this->once())
            ->method('createFromText')
            ->with($subjectTemplateContent, $replacements)
            ->willReturn($subjectTemplate);

        $subjectComposer = new Subject($parametrizedStringFactory);

        $result = $subjectComposer->compose($config, $replacements);

        $this->assertSame('Hello John', (string) $result);
    }
}
