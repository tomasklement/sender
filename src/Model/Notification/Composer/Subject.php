<?php

namespace App\Model\Notification\Composer;

use App\Model\Config\Notification\SubjectConfigInterface;
use App\Model\ParametrizedString\Factory as ParametrizedStringFactory;
use App\Model\ParametrizedString\Replacements;
use App\Model\ParametrizedString;

class Subject
{
    public function __construct(
        private readonly ParametrizedStringFactory $parametrizedStringFactory
    ) {
    }

    public function compose(SubjectConfigInterface $config, Replacements $replacements): ParametrizedString
    {
        return $this->parametrizedStringFactory->createFromText($config->getSubject(), $replacements);
    }
}
