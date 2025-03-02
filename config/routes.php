<?php
/**
 * Routes configuration.
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

/*
 * This file is loaded in the context of the `Application` class.
 * `$this` references the application class instance if required.
 */
return function (RouteBuilder $routes): void {
    /*
     * Default routes class
     */
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {

        /*
         * Dashboard
         */
        $builder->connect('/', 'Dashboard::index');

        /*
         * Connect catchall routes for all controllers.
         */
        $builder->fallbacks();
    });
};
