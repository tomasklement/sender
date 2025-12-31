<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Model\Contact;

class ContactTest extends TestCase
{
    public function testContactCreation(): void
    {
        $contact = Contact::fromPlainData([
            'email' => 'test@example.com',
            'name' => 'Test User'
        ]);

        $this->assertEquals('test@example.com', $contact->email);
        $this->assertEquals('Test User', $contact->name);
        $this->assertEquals('test@example.com', (string) $contact);
    }

    public function testContactCreationInvalidEmail(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $contact = Contact::fromPlainData([
            'email' => 'invalid-email',
            'name' => 'Test User'
        ]);
    }
}
