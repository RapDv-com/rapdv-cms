<?php

declare(strict_types=1);

require __DIR__ . "/../submodules/rapdv/server/Boot.php";

RapDv\Boot::startHttp(dirname(__DIR__), static fn () => new App\App());
