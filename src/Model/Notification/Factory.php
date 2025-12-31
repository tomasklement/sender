<?php

namespace App\Model\Notification;

use App\Model\Config\Notification as NotificationConfig;
use App\Model\Template\Factory as TemplateFactory;
use App\Model\QueryString;
use App\Model\Notification;

class Factory
{
    public function __construct(
        private readonly TemplateFactory $templateFactory,
        private readonly QueryString $queryString,
    ) {
    }

    public function create(NotificationConfig $config): Notification
    {
        $replacements = $this->getReplacements($config);

        $subject = $this->templateFactory
            ->createTextTemplate($config->subject)
            ->setReplacements($replacements);

        $message = $this->templateFactory->createFileTemplate($config->template)
            ->setReplacements([
                'header' => $this->templateFactory->createTextTemplate($config->header, true)
                    ->setReplacements($replacements),
                'text' => $this->templateFactory->createTextTemplate($config->body, true)
                    ->setReplacements($replacements),
            ]);

        return new Notification(
            $config->sender,
            $config->recipients,
            $subject,
            $message
        );
    }

    /** @return string[] */
    private function getReplacements(NotificationConfig $config): array
    {
        $additionalParams = $this->queryString->getAdditionalParams();
        return array_merge(
            [
                'time' => date($config->timeFormat),
                'date' => date($config->dateFormat),
            ],
            $this->queryString->getAdditionalParams()
        );
    }
}
