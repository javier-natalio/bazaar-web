<?php
return [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'name' => getenv('DB_NAME') ?: 'shopcart',
    'user' => getenv('DB_USER') ?: 'root',
];
