<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Model\Contact;
use InvalidArgumentException;

class ContactTest extends TestCase
{
    public function testFromPlainDataWithEmailOnly(): void
    {
        $contact = Contact::fromPlainData(['email' => 'john@example.com']);

        $this->assertSame('john@example.com', $contact->email);
        $this->assertNull($contact->name);
    }

    public function testFromPlainDataWithName(): void
    {
        $contact = Contact::fromPlainData(['email' => 'john@example.com', 'name' => 'John']);

        $this->assertSame('john@example.com', $contact->email);
        $this->assertSame('John', $contact->name);
    }

    public function testFromPlainDataThrowsOnInvalidEmail(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageMatches('/Invalid email address/');

        Contact::fromPlainData(['email' => 'not-an-email']);
    }

    public function testToStringReturnsEmail(): void
    {
        $contact = Contact::fromPlainData(['email' => 'john@example.com', 'name' => 'John']);

        $this->assertSame('john@example.com', (string) $contact);
    }
}
