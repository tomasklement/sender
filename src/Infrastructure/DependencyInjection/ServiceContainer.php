<?php

namespace App\Infrastructure\DependencyInjection;

use Pimple\Container;
use App\Model\AppRunner;
use App\Model\Config;
use App\Model\QueryString;
use App\Model\RequestHeaders;
use App\Model\FileSystem;
use App\Model\DateTime;
use App\Model\Authentication;
use App\Model\Email;
use App\Model\Email\MimeHeaderEncoder;
use App\Model\AppConfig;
use App\Model\Config\Loader as ConfigLoader;
use App\Model\Email\Sender as EmailSender;
use App\Model\ParametrizedString\Factory as ParametrizedStringFactory;
use App\Model\Notification\Factory as NotificationFactory;
use App\Model\Notification\Composer\Message as MessageComposer;
use App\Model\Notification\Composer\Subject as SubjectComposer;
use App\Model\ParametrizedString\ReplacementsBuilder;
use App\Model\ParametrizedString\ReplacementsBuilder\DateTimeBuilder;
use App\Model\ParametrizedString\ReplacementsBuilder\QueryStringBuilder;

class ServiceContainer extends Container
{
    /** @param array<string, mixed> $values */
    public function __construct(array $values = [])
    {
        parent::__construct($values);
        $this->registerServices();
    }

    private function registerServices(): void
    {
        $this['app_config'] = function (): AppConfig {
            return new AppConfig();
        };

        $this['app_runner'] = function (): AppRunner {
            return new AppRunner(
                $this->getAuthentication(),
                $this->getConfig(),
                $this->getQueryString(),
                $this->getNotificationFactory(),
                $this->getEmail()
            );
        };

        $this['authentication'] = function (): Authentication {
            return new Authentication(
                $this->getAppConfig(),
                $this->getRequestHeaders(),
            );
        };

        $this['config_loader_creator'] = function (): ConfigLoader\Creator {
            return new ConfigLoader\Creator();
        };

        $this['config_loader_dir_reader'] = function (): ConfigLoader\DirReader {
            return new ConfigLoader\DirReader($this->getFileSystem(), $this->getAppConfig());
        };

        $this['config_loader_file_loader'] = function (): ConfigLoader\FileLoader {
            return new ConfigLoader\FileLoader($this->getFileSystem());
        };

        $this['config_loader_yaml_parser'] = function (): ConfigLoader\YamlParser {
            return new ConfigLoader\YamlParser();
        };

        $this['config_loader'] = function (): ConfigLoader {
            return new ConfigLoader(
                $this->getConfigLoaderDirReader(),
                $this->getConfigLoaderFileLoader(),
                $this->getConfigLoaderYamlParser(),
                $this->getConfigLoaderCreator()
            );
        };

        $this['config'] = function (): Config {
            return new Config($this->getConfigLoader());
        };

        $this['file_system'] = function (): FileSystem {
            return new FileSystem();
        };

        $this['parametrized_string_factory'] = function (): ParametrizedStringFactory {
            return new ParametrizedStringFactory(
                $this->getFileSystem(),
                $this->getAppConfig()
            );
        };

        $this['query_string'] = function (): QueryString {
            return new QueryString($_GET);
        };

        $this['request_headers'] = function (): RequestHeaders {
            return new RequestHeaders(getallheaders());
        };

        $this['message_composer'] = function (): MessageComposer {
            return new MessageComposer($this->getParametrizedStringFactory());
        };

        $this['subject_composer'] = function (): SubjectComposer {
            return new SubjectComposer($this->getParametrizedStringFactory());
        };

        $this['replacements_query_string_builder'] = function (): QueryStringBuilder {
            return new QueryStringBuilder($this->getQueryString());
        };

        $this['replacements_date_time_builder'] = function (): DateTimeBuilder {
            return new DateTimeBuilder($this->getDateTime());
        };

        $this['replacements_builder'] = function (): ReplacementsBuilder {
            return new ReplacementsBuilder([
                $this->getReplacementsQueryStringBuilder(),
                $this->getReplacementsDateTimeBuilder(),
            ]);
        };

        $this['notification_factory'] = function (): NotificationFactory {
            return new NotificationFactory(
                $this->getSubjectComposer(),
                $this->getMessageComposer(),
                $this->getReplacementsBuilder()
            );
        };

        $this['email_sender'] = function (): EmailSender {
            return new EmailSender();
        };

        $this['date_time'] = function (): DateTime {
            return new DateTime();
        };

        $this['mime_header_encoder'] = function (): MimeHeaderEncoder {
            return new MimeHeaderEncoder();
        };

        $this['email'] = function (): Email {
            return new Email(
                $this->getEmailSender(),
                $this->getMimeHeaderEncoder()
            );
        };
    }

    public function getAppRunner(): AppRunner
    {
        assert($this['app_runner'] instanceof AppRunner);
        return $this['app_runner'];
    }

    public function getQueryString(): QueryString
    {
        assert($this['query_string'] instanceof QueryString);
        return $this['query_string'];
    }

    public function getRequestHeaders(): RequestHeaders
    {
        assert($this['request_headers'] instanceof RequestHeaders);
        return $this['request_headers'];
    }

    public function getAuthentication(): Authentication
    {
        assert($this['authentication'] instanceof Authentication);
        return $this['authentication'];
    }

    public function getConfigLoaderCreator(): ConfigLoader\Creator
    {
        assert($this['config_loader_creator'] instanceof ConfigLoader\Creator);
        return $this['config_loader_creator'];
    }

    public function getConfigLoaderDirReader(): ConfigLoader\DirReader
    {
        assert($this['config_loader_dir_reader'] instanceof ConfigLoader\DirReader);
        return $this['config_loader_dir_reader'];
    }

    public function getConfigLoaderFileLoader(): ConfigLoader\FileLoader
    {
        assert($this['config_loader_file_loader'] instanceof ConfigLoader\FileLoader);
        return $this['config_loader_file_loader'];
    }

    public function getConfigLoaderYamlParser(): ConfigLoader\YamlParser
    {
        assert($this['config_loader_yaml_parser'] instanceof ConfigLoader\YamlParser);
        return $this['config_loader_yaml_parser'];
    }

    public function getConfig(): Config
    {
        assert($this['config'] instanceof Config);
        return $this['config'];
    }

    public function getConfigLoader(): ConfigLoader
    {
        assert($this['config_loader'] instanceof ConfigLoader);
        return $this['config_loader'];
    }

    public function getAppConfig(): AppConfig
    {
        assert($this['app_config'] instanceof AppConfig);
        return $this['app_config'];
    }

    public function getFileSystem(): FileSystem
    {
        assert($this['file_system'] instanceof FileSystem);
        return $this['file_system'];
    }

    public function getParametrizedStringFactory(): ParametrizedStringFactory
    {
        assert($this['parametrized_string_factory'] instanceof ParametrizedStringFactory);
        return $this['parametrized_string_factory'];
    }

    public function getReplacementsQueryStringBuilder(): QueryStringBuilder
    {
        assert($this['replacements_query_string_builder'] instanceof QueryStringBuilder);
        return $this['replacements_query_string_builder'];
    }

    public function getReplacementsDateTimeBuilder(): DateTimeBuilder
    {
        assert($this['replacements_date_time_builder'] instanceof DateTimeBuilder);
        return $this['replacements_date_time_builder'];
    }

    public function getSubjectComposer(): SubjectComposer
    {
        assert($this['subject_composer'] instanceof SubjectComposer);
        return $this['subject_composer'];
    }

    public function getMessageComposer(): MessageComposer
    {
        assert($this['message_composer'] instanceof MessageComposer);
        return $this['message_composer'];
    }

    public function getReplacementsBuilder(): ReplacementsBuilder
    {
        assert($this['replacements_builder'] instanceof ReplacementsBuilder);
        return $this['replacements_builder'];
    }

    public function getEmail(): Email
    {
        assert($this['email'] instanceof Email);
        return $this['email'];
    }

    public function getEmailSender(): EmailSender
    {
        assert($this['email_sender'] instanceof EmailSender);
        return $this['email_sender'];
    }

    public function getNotificationFactory(): NotificationFactory
    {
        assert($this['notification_factory'] instanceof NotificationFactory);
        return $this['notification_factory'];
    }

    public function getMimeHeaderEncoder(): MimeHeaderEncoder
    {
        assert($this['mime_header_encoder'] instanceof MimeHeaderEncoder);
        return $this['mime_header_encoder'];
    }

    public function getDateTime(): DateTime
    {
        assert($this['date_time'] instanceof DateTime);
        return $this['date_time'];
    }
}
