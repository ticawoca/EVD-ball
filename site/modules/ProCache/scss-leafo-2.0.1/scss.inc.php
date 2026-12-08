<?php

if (version_compare(PHP_VERSION, '8.2') < 0) {
    throw new \Exception('Version 2.x.x of scssphp requires PHP 8.2 or above');
}

include_once(__DIR__ . '/vendor/autoload.php');