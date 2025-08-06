<?php
/**
 * Routes configuration.
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * It's loaded within the context of `Application::routes()` method which
 * receives a `RouteBuilder` instance `$routes` as method argument.
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {

    // Main Route for Homepage
    $routes->connect('/', ['controller' => 'Home', 'action' => 'index']);

   /* $routes->connect('/', ['controller' => 'Recipes', 'action' => 'index']);*/


    // Recipe Viewing Route
    $routes->connect('/recipes/view/*', ['controller' => 'Recipes', 'action' => 'view']);

    // Resourceful Routes for Recipes (handles index, add, edit, delete, etc.)
    $routes->resources('Recipes');

    // Admin Prefix for Recipes (optional)
    $routes->prefix('admin', function (RouteBuilder $routes) {
        $routes->resources('Recipes');
    });

    // Pages controller for static content like 'home'
    $routes->scope('/', function (RouteBuilder $builder): void {
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);
        $builder->connect('/pages/*', 'Pages::display');
    });

    // Set the dashed route format (optional)
    $routes->setRouteClass(DashedRoute::class);

    // Fallback for unknown route
    $routes->fallbacks();
};



//
