<?php

namespace App\Model\Config;

use DateTimeZone;
use Respect\Validation\Validator as v;
use App\Model\Contact;
use App\Model\Config\Notification\DateTimeFormatInterface;
use App\Model\Config\Notification\MessageConfigInterface;
use App\Model\Config\Notification\SubjectConfigInterface;

class Notification implements DateTimeFormatInterface, MessageConfigInterface, SubjectConfigInterface
{
    private readonly string $name;
    private readonly Contact $sender;
    /** @var Contact[] */
    private readonly array $recipients;
    private readonly string $subject;
    private readonly string $header;
    private readonly string $body;
    private readonly string $timeFormat;
    private readonly string $dateFormat;
    private readonly string $timeZone;
    private readonly string $template;

    /** @param array<mixed> $config */
    public static function fromData(array $config): self
    {
        return new self(array_merge(
            [
                'time-format' => 'H:i:s',
                'date-format' => 'Y-m-d',
                'timezone' => 'UTC',
                'template' => 'default.html',
            ],
            $config
        ));
    }

    /** @param array<mixed> $config */
    private function __construct(array $config)
    {
        $this->validateConfig($config);

        $this->name = $config['name'];
        $this->sender = Contact::fromPlainData($config['sender']);
        $this->recipients = array_map(
            fn(array $recipientData) => Contact::fromPlainData($recipientData),
            $config['recipients']
        );
        $this->subject = $config['subject'];
        $this->header = $config['header'];
        $this->body = $config['body'];
        $this->timeFormat = $config['time-format'];
        $this->dateFormat = $config['date-format'];
        $this->timeZone = $config['timezone'];
        $this->template = $config['template'];
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSender(): Contact
    {
        return $this->sender;
    }

    /** @return Contact[] */
    public function getRecipients(): array
    {
        return $this->recipients;
    }

    public function getHeader(): string
    {
        return $this->header;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    public function getTemplate(): string
    {
        return $this->template;
    }

    public function getDateFormat(): string
    {
        return $this->dateFormat;
    }

    public function getTimeFormat(): string
    {
        return $this->timeFormat;
    }

    public function getTimeZone(): string
    {
        return $this->timeZone;
    }

    public function getSubject(): string
    {
        return $this->subject;
    }

    /**
     * @param array<mixed> $config
     * @phpstan-assert array{
     *   name: string,
     *   sender: array{email: string, name?: string|null},
     *   recipients: array<array{email: string, name?: string|null}>,
     *   header: string,
     *   body: string,
     *   subject: string,
     *   time-format: string,
     *   date-format: string,
     *   timezone: string,
     *   template: string
     * } $config
     */
    private function validateConfig(array $config): void
    {
        $contactValidator = v::key('email', v::email())
            ->key('name', v::stringType()->notEmpty(), false);

        v::key('name', v::stringType()->notEmpty())
            ->key('sender', $contactValidator)
            ->key(
                'recipients',
                v::arrayVal()->each($contactValidator)
            )
            ->key('header', v::stringType()->notEmpty())
            ->key('body', v::stringType()->notEmpty())
            ->key('subject', v::stringType()->notEmpty())
            ->key('time-format', v::stringType()->notEmpty(), false)
            ->key('date-format', v::stringType()->notEmpty(), false)
            ->key('timezone', v::in(DateTimeZone::listIdentifiers(), true), false)
            ->key('template', v::stringType()->notEmpty(), false)
            ->assert($config);
    }
}
