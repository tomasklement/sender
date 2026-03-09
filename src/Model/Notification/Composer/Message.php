<?php

namespace App\Model\Notification\Composer;

use App\Model\Config\Notification\MessageConfigInterface;
use App\Model\ParametrizedString\Factory as ParametrizedStringFactory;
use App\Model\ParametrizedString\Replacement;
use App\Model\ParametrizedString\Replacements;
use App\Model\ParametrizedString;

class Message
{
    public function __construct(
        private readonly ParametrizedStringFactory $parametrizedStringFactory
    ) {
    }

    public function compose(MessageConfigInterface $config, Replacements $replacements): ParametrizedString
    {
        $header = $this->parametrizedStringFactory->createFromText($config->getHeader(), $replacements);
        $body   = $this->parametrizedStringFactory->createFromText($config->getBody(), $replacements);

        $layoutReplacements = Replacements::create()
            ->addReplacement(Replacement::create('header', $header))
            ->addReplacement(Replacement::create('body', $body));

        return $this->parametrizedStringFactory->createFromFile($config->getTemplate(), $layoutReplacements);
    }
}
