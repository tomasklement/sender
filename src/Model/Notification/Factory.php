<?php

namespace App\Model\Notification;

use App\Model\Config\Notification as NotificationConfig;
use App\Model\Notification;
use App\Model\ParametrizedString\ReplacementsBuilder;
use App\Model\Notification\Composer\Message as MessageComposer;
use App\Model\Notification\Composer\Subject as SubjectComposer;

class Factory
{
    public function __construct(
        private readonly SubjectComposer $subjectComposer,
        private readonly MessageComposer $messageComposer,
        private readonly ReplacementsBuilder $replacementsBuilder,
    ) {
    }

    public function create(NotificationConfig $config): Notification
    {
        $replacements = $this->replacementsBuilder->build($config);

        $subject = $this->subjectComposer->compose($config, $replacements);
        $message = $this->messageComposer->compose($config, $replacements);

        return new Notification(
            $config->getSender(),
            $config->getRecipients(),
            $subject,
            $message
        );
    }
}
