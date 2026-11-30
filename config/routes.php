<?php

use Cake\Routing\RouteBuilder;
use Cake\Routing\Router;
use Cake\I18n\I18n;
use Cake\Cache\Cache;

Router::extensions('xml');

Router::defaultRouteClass('DashedRoute');

Router::addUrlFilter(function ($params, $request) {
    if ($request->getParam('lang') && !isset($params['lang'])) {
        $params['lang'] = $request->getParam('lang');
    }
    return $params;
});

$realRoutes = function (RouteBuilder $routes): void {
    /*
     * The default class to use for all routes
     *
     * The following route classes are supplied with CakePHP and are appropriate
     * to set as the default:
     *
     * - Route
     * - InflectedRoute
     * - DashedRoute
     *
     * If no call is made to `Router::defaultRouteClass()`, the class used is
     * `Route` (`Cake\Routing\Route\Route`)
     *
     * Note that `Route` does not do any inflections on URLs which will result in
     * inconsistently cased URLs when used with `{plugin}`, `{controller}` and
     * `{action}` markers.
     */
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        /*
         * Here, we are connecting '/' (base path) to a controller called 'Pages',
         * its action called 'display', and we pass a param to select the view file
         * to use (in this case, templates/Pages/home.php)...
         */
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);
        $builder->connect('/dashboard', ['controller' => 'Users', 'action' => 'dashboard']);
        $builder->connect('/users/dashboard', ['controller' => 'Users', 'action' => 'dashboard']);
        $builder->connect('/login', ['controller' => 'Users', 'action' => 'login']);
        $builder->connect('/logout', ['controller' => 'Users', 'action' => 'logout']);

        /*
         * ...and connect the rest of 'Pages' controller's URLs.
         */
        $builder->connect('/pages/*', 'Pages::display');

        // articles routes
        $builder->connect('/article/{id}/{slug}', ['controller'=>'Articles', 'action'=>'view'])->setPass(['id', 'slug']);
        $builder->connect('/articles', ['controller'=>'Articles', 'action'=>'index']);
        $builder->connect('/articles/{id}/{category}', ['controller'=>'Articles', 'action'=>'index'], ['id' => '\d+'])->setPass(['id', 'category']);
        // companies routes
        $builder->connect('/companies', ['controller' => 'Companies', 'action' => 'index']);
        $builder->connect('/companies/save', ['controller' => 'Companies', 'action' => 'save']);
        $builder->connect('/companies/save/{id}', ['controller' => 'Companies', 'action' => 'save'])->setPass(['id']);
        $builder->connect('/companies/view/{id}', ['controller' => 'Companies', 'action' => 'view'])->setPass(['id']);
        $builder->connect('/companies/delete/{id}', ['controller' => 'Companies', 'action' => 'delete'])->setPass(['id']);

        // workers & talents routes
        $builder->connect('/talents', ['controller' => 'Workers', 'action' => 'index']);
        $builder->connect('/workers', ['controller' => 'Workers', 'action' => 'index']);
        $builder->connect('/workers/view/{id}', ['controller' => 'Workers', 'action' => 'view'])->setPass(['id']);

        // public business card (the gallery itself is /tmplts via the fallback routes)
        $builder->connect('/card/{id}', ['controller' => 'Tmplts', 'action' => 'card'], ['id' => '\d+'])->setPass(['id']);

        /*
         * Connect catchall routes for all controllers.
         *
         * The `fallbacks` method is a shortcut for
         *
         * ```
         * $builder->connect('/{controller}', ['action' => 'index']);
         * $builder->connect('/{controller}/{action}/*', []);
         * ```
         *
         * You can remove these routes once you've connected the
         * routes you want in your application.
         */
        $builder->fallbacks();
    });

    // Articles
    $routes->connect('/article/{id}/{slug}', ['controller'=>'Articles', 'action'=>'view'])->setPass(['id', 'slug']);
    $routes->connect('/articles', ['controller'=>'Articles', 'action'=>'index']);
    $routes->connect('/articles/{category}', ['controller'=>'Articles', 'action'=>'index'])->setPass(['category']);
    
    // User Sys
    $routes->connect('/login', ['controller' => 'Pages', 'action' => 'display', 'login']);
    $routes->connect('/register', ['controller' => 'Users', 'action' => 'register']);
    $routes->connect('/getpassword', ['controller' => 'Users', 'action' => 'getpassword']);
    $routes->connect('/logout', ['controller' => 'Users', 'action' => 'logout']);

    // Sitmap
    $routes->connect('/sitemap', ['controller'=>'Configs', 'action'=>'sitemap']);
    $routes->connect('/sitemap', ['controller'=>'Configs', 'action'=>'sitemap'])->setExtensions(['xml']);

    // Admin
    $routes->prefix('admin', function ($routes) {
        $routes->connect('/', ['controller' => 'Users', 'action'=>'dashboard']);
        $routes->connect('/categories/index/{pid}', ['controller' => 'Categories', 'action'=>'index'])->setPass(['pid']);
        $routes->connect('/myaccount', ['controller' => 'Users', 'action'=>'save']);
        $routes->fallbacks('DashedRoute');
    });
    
    $routes->scope('/api', function (RouteBuilder $builder): void {
        // Return Engage message, Summary of the client, Next Action
        $builder->connect('/ai-analyze', 
            ['controller'=>'Configs', 'action'=>'aiAnalyze'])
                ->setMethods(['post']);
    });
};


$routes->scope('/ar', ['lang' => 'ar'], $realRoutes);
$routes->scope('/en', ['lang' => 'en'], $realRoutes);
$routes->scope('/tr', ['lang' => 'tr'], $realRoutes);
$routes->scope('/', $realRoutes);
