<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Factory\ApiFactory;

$api = ApiFactory::create();
$api->run();

?>