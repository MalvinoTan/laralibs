#!/usr/bin/env php
<?php

$command = $argv[1] ?? null;

if ($command === null) {
    echo "Command not found\n";
    exit(1);
}

switch ($command) {
    case 'test':
        passthru(PHP_BINARY . ' vendor/bin/phpunit');
        break;

    default:
        echo "Unknown command: {$command}\n";
        exit(1);
}
