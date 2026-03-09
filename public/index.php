<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Infrastructure\DependencyInjection\ServiceContainer;

echo (new ServiceContainer())->getAppRunner()->run();
