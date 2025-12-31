<?php

/**
 * @phpstan-type NotificationConfigData array{
 *   name: string,
 *   sender: array{email: string, name?: string|null},
 *   recipients: array<array{email: string, name?: string|null}>,
 *   header: string,
 *   body: string,
 *   subject: string,
 *   time-format?: string,
 *   date-format?: string,
 *   template?: string
 * }
 */

namespace App\Model\Config;

use Symfony\Component\Yaml\Yaml;
use Symfony\Component\Yaml\Exception\ParseException;
use Respect\Validation\Validator as v;
use Respect\Validation\Exceptions\NestedValidationException;
use App\Model\Contact;
use App\Model\FileSystem;
use RuntimeException;

const DEFAULT_TEMPLATE_NAME = 'default.html';
const DEFAULT_TIME_FORMAT = 'H:i:s';
const DEFAULT_DATE_FORMAT = 'Y-m-d';

/**
 * Represents the configuration for a notification, loaded from a YAML file.
 */
class Notification
{
    public readonly string $name;
    public readonly Contact $sender;
    /** @var Contact[] */
    public readonly array $recipients;
    public readonly string $subject;
    public readonly string $header;
    public readonly string $body;
    public readonly string $timeFormat;
    public readonly string $dateFormat;
    public readonly string $template;

    private FileSystem $fileSystem;

    public function __construct(
        string $filePath,
        FileSystem $fileSystem
    ) {
        $this->fileSystem = $fileSystem;
        $config = $this->loadAndParseFile($filePath);

        $this->name = $config['name'];
        $this->sender = Contact::fromPlainData($config['sender']);
        $this->recipients = array_map(
            fn(array $recipientData) => Contact::fromPlainData($recipientData),
            $config['recipients']
        );
        $this->subject = $config['subject'];
        $this->header = $config['header'];
        $this->body = $config['body'];
        $this->timeFormat = $config['time-format'] ?? DEFAULT_TIME_FORMAT;
        $this->dateFormat = $config['date-format'] ?? DEFAULT_DATE_FORMAT;
        $this->template = $config['template'] ?? DEFAULT_TEMPLATE_NAME;
    }

    /**
     * @return array{
     *   name: string,
     *   sender: array{email: string, name?: string|null},
     *   recipients: array<array{email: string, name?: string|null}>,
     *   header: string,
     *   body: string,
     *   subject: string,
     *   time-format?: string,
     *   date-format?: string,
     *   template?: string
     * }
     */
    private function loadAndParseFile(string $filePath): array
    {
        $fileContents = $this->fileSystem->getFileContents($filePath);

        try {
            $config = Yaml::parse($fileContents);
        } catch (ParseException $e) {
            throw new RuntimeException(
                'Parsing error of "' . $filePath . '": ' . $e->getMessage(),
                0,
                $e
            );
        }

        try {
            $this->validateConfig($config);
        } catch (NestedValidationException $e) {
            throw new RuntimeException(
                'Validation of "' . $filePath . '": ' . $e->getFullMessage(),
                0,
                $e
            );
        }

        return $config;
    }

    /**
     * @phpstan-assert array{
     *   name: string,
     *   sender: array{email: string, name?: string|null},
     *   recipients: array<array{email: string, name?: string|null}>,
     *   header: string,
     *   body: string,
     *   subject: string,
     *   time-format?: string,
     *   date-format?: string,
     *   template?: string
     * } $config
     */
    private function validateConfig(mixed $config): void
    {
        $contactValidator = v::key('email', v::email())
            ->key('name', v::stringType()->notEmpty(), false);

        v::arrayType()->assert($config);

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
            ->key('template', v::stringType()->notEmpty(), false)
            ->assert($config);
    }
}
