<?php

$config = array();

$defaultVendorPath = '/home/spored/core/libs/vendor/';

if (isset($_SERVER['CODENV']) && $_SERVER['CODENV'] !== 'www') {
    $config['path']['Vendor'] = ($_SERVER['CODENV'] === 'staging')
        ? $defaultVendorPath
        : '/usr/home/' . $_SERVER['CODENV'] . '/spored/core/libs/vendor/';
} else {
    $config['path']['Vendor'] = $defaultVendorPath;
}

?>
