<?php

declare(strict_types=1);

// PclZip (from php-pclzip-pclzip), used by the optional PclZipAdapter
require_once '/usr/share/php/PclZip/autoload.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'PhpOffice\\Common\\';
    $len = strlen($prefix);
    if (strncmp($class, $prefix, $len) !== 0) {
        return;
    }
    $file = __DIR__ . '/' . str_replace('\\', '/', substr($class, $len)) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});
