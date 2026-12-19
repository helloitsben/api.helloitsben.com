<?php
namespace App\Factory;

use App\Factory\Api;

class ApiFactory
{
    public static function create(array $settings = []): Api
    {

        return new Api();
    }
}
?>