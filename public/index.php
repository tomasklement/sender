<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Infrastructure\DependencyInjection\ServiceContainer;

(new ServiceContainer())->getAppRunner()->run();
