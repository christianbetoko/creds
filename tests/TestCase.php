<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();

        // Garde-fou : un cache de config périmé ferait tourner les tests sur la base de dev.
        if ($app['config']->get('database.default') !== 'sqlite') {
            throw new \RuntimeException('Tests refusés hors SQLite (config en cache ? lancez "php artisan optimize:clear").');
        }

        return $app;
    }
}
