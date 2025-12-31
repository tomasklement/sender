<?php

namespace App\Infrastructure\DependencyInjection;

use Pimple\Container;
use App\Model\AppRunner;
use App\Model\Config;
use App\Model\Config\Factory as ConfigFactory;
use App\Model\QueryString;
use App\Model\Runtime;
use App\Model\FileSystem;
use App\Model\Authentication;
use App\Model\Template;
use App\Model\Email;
use App\Model\Email\Sender as EmailSender;
use App\Model\Template\Factory as TemplateFactory;
use App\Model\Notification\Factory as NotificationFactory;

const CONFIG_DIR = __DIR__ . '/../../../config/';
const AUTH_PLUGIN_PATH = __DIR__ . '/../../../plugin/Auth.php';
const TEMPLATES_DIR = __DIR__ . '/../../../template/';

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
        $this['file_system'] = function (): FileSystem {
            return new FileSystem();
        };

        $this['config_factory'] = function (Container $c): ConfigFactory {
            return new ConfigFactory($this->getFileSystem());
        };

        $this['config'] = function (Container $c): Config {
            return new Config($this->getConfigFactory(), $this->getFileSystem());
        };

        $this['template_factory'] = function (Container $c): TemplateFactory {
            return new TemplateFactory($this->getFileSystem(), TEMPLATES_DIR);
        };

        $this['notification_factory'] = function (Container $c): NotificationFactory {
            return new NotificationFactory($this->getTemplateFactory(), $this->getQueryString());
        };

        $this['email_sender'] = function (Container $c): EmailSender {
            return new EmailSender();
        };

        $this['email'] = function (Container $c): Email {
            return new Email($this->getEmailSender());
        };

        $this['app_runner'] = function (Container $c): AppRunner {
            return new AppRunner(
                $this->getConfig(),
                $this->getQueryString(),
                $this->getRuntime(),
                $this->getAuthentication(),
                $this->getNotificationFactory(),
                $this->getEmail()
            );
        };

        $this['query_string'] = function (Container $c): QueryString {
            return new QueryString($_GET, $this->getRuntime());
        };

        $this['runtime'] = function (): Runtime {
            return new Runtime();
        };

        $this['authentication'] = function (Container $c): Authentication {
            return new Authentication(
                AUTH_PLUGIN_PATH,
                $this->getRuntime(),
                $this->getQueryString(),
            );
        };
    }

    public function getAppRunner(): AppRunner
    {
        assert($this['app_runner'] instanceof AppRunner);
        return $this['app_runner'];
    }

    public function getFileSystem(): FileSystem
    {
        assert($this['file_system'] instanceof FileSystem);
        return $this['file_system'];
    }

    public function getConfig(): Config
    {
        assert($this['config'] instanceof Config);
        return $this['config'];
    }

    public function getRuntime(): Runtime
    {
        assert($this['runtime'] instanceof Runtime);
        return $this['runtime'];
    }

    public function getAuthentication(): Authentication
    {
        assert($this['authentication'] instanceof Authentication);
        return $this['authentication'];
    }

    public function getNotificationFactory(): NotificationFactory
    {
        assert($this['notification_factory'] instanceof NotificationFactory);
        return $this['notification_factory'];
    }

    public function getTemplateFactory(): TemplateFactory
    {
        assert($this['template_factory'] instanceof TemplateFactory);
        return $this['template_factory'];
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

    public function getQueryString(): QueryString
    {
        assert($this['query_string'] instanceof QueryString);
        return $this['query_string'];
    }

    public function getConfigFactory(): ConfigFactory
    {
        assert($this['config_factory'] instanceof ConfigFactory);
        return $this['config_factory'];
    }
}
