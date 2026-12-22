<?php
return [
    'host' => '127.0.0.1',
    'port' => getenv('SHOP_PORT') ?: 3306,
    'database' => 'zvukceh',
    'user' => 'root',
    'password' => getenv('SHOP_PASSWORD') ?: '',
];
