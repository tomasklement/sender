<?php

namespace App\Model;

use App\Exception\InvalidCallException;
use App\Model\Notification\Factory as NotificationFactory;

class AppRunner
{
    public function __construct(
        private readonly Authentication $auth,
        private readonly Config $config,
        private readonly QueryString $queryString,
        private readonly NotificationFactory $notificationFactory,
        private readonly Email $email
    ) {
    }

    public function run(): string
    {
        try {
            $this->auth->authenticate();

            $notificationName   = $this->queryString->getNotificationName();
            $notificationConfig = $this->config->getNotificationConfig($notificationName);
            $notification       = $this->notificationFactory->create($notificationConfig);
            $sendResult         = $this->email->send($notification);

            return $sendResult;
        } catch (InvalidCallException $e) {
            http_response_code($e->getCode());
            return $e->getMessage();
        }
    }
}
