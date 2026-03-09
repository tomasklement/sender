<?php

namespace Tests\Model\Email;

use PHPUnit\Framework\TestCase;
use App\Model\Email\MimeHeaderEncoder;

class MimeHeaderEncoderTest extends TestCase
{
    private MimeHeaderEncoder $encoder;

    protected function setUp(): void
    {
        $this->encoder = new MimeHeaderEncoder();
    }

    public function testEncodeAsciiStringIsUnchanged(): void
    {
        $this->assertSame('Hello World', $this->encoder->encode('Hello World'));
    }

    public function testEncodeNonAsciiString(): void
    {
        $this->assertSame('=?UTF-8?B?UMWZZWRtxJt0?=', $this->encoder->encode('Předmět'));
    }

    public function testEncodeStripsCarriageReturn(): void
    {
        $this->assertSame('HelloWorld', $this->encoder->encode("Hello\rWorld"));
    }

    public function testEncodeStripsNewline(): void
    {
        $this->assertSame('HelloWorld', $this->encoder->encode("Hello\nWorld"));
    }
}
