<?php

namespace App\Model;

use App\Model\Notification\Factory as NotificationFactory;

class AppRunner
{
    public function __construct(
        private readonly Config $config,
        private readonly QueryString $queryString,
        private readonly Runtime $runtime,
        private readonly Authentication $auth,
        private readonly NotificationFactory $notificationFactory,
        private readonly Email $email,
    ) {
    }

    public function run(): void
    {
        $this->auth->authenticate();

        $notificationName = $this->queryString->getNotificationName();

        if (!$this->config->hasNotificationConfig($notificationName)) {
            $this->runtime->exit(400, 'No matching notification type found');
        }

        $notificationConfig = $this->config->getNotificationConfig($notificationName);

        $notification = $this->notificationFactory->create($notificationConfig);

        $sendResult = $this->email->send($notification);

        echo($sendResult);
    }
}
