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
use Cake\Routing\Route\InflectedRoute;
use Cake\Routing\RouteBuilder;

/*
 * This file is loaded in the context of the `Application` class.
  * So you can use  `$this` to reference the application class instance
  * if required.
 */
return function (RouteBuilder $routes): void {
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
//    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        /*
         * Here, we are connecting '/' (base path) to a controller called 'Pages',
         * its action called 'display', and we pass a param to select the view file
         * to use (in this case, templates/Pages/home.php)...
         */
//        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);

        /*
         * ...and connect the rest of 'Pages' controller's URLs.
         */
//        $builder->connect('/pages/*', 'Pages::display');

        /**
         * Authentication
         */

        // Profile
        $builder->connect(
            '/profile',
            'Pages::profile',
            ['_name' => 'page:profile']
        );

        // Profile Password
        $builder->connect(
            '/profile-password',
            'Pages::profilePassword',
            ['_name' => 'page:profile-password']
        );

        // Profile Services
        $builder->connect(
            '/profile-services',
            'Pages::profileServices',
            ['_name' => 'page:profile-services']
        );

        // Profile Service class
        $builder->connect(
            '/profile-services/class/{id}',
            'Pages::profileServiceClass',
            ['_name' => 'page:profile-service-class']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Profile Service plan
        $builder->connect(
            '/profile-services/plan/{id}',
            'Pages::profileServicePlan',
            ['_name' => 'page:profile-service-plan']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Profile Invoices
        $builder->connect(
            '/profile-invoices',
            'Pages::profileInvoices',
            ['_name' => 'page:profile-invoices']
        );

        // Auth Login
        $builder->connect(
            '/login',
            'Pages::login',
            ['_name' => 'page:login']
        );

        // Auth Logout
        $builder->connect(
            '/logout',
            'Pages::logout',
            ['_name' => 'page:logout']
        );

        $builder->connect(
            '/',
            'Pages::home',
            ['_name' => 'page:home']
        );

        $builder->connect(
            '/home',
            'Pages::home',
        );

        $builder->connect(
            '/about',
            'Pages::about',
            ['_name' => 'page:about']
        );

        $builder->connect(
            '/classes',
            'Pages::classes',
            ['_name' => 'page:classes']
        );

        $builder->connect(
            '/gallery',
            'Pages::gallery',
            ['_name' => 'page:gallery']
        );

        $builder->connect(
            '/contact',
            'Pages::contact',
            ['_name' => 'page:contact']
        );

        $builder->connect(
            '/sign-up',
            'Pages::register',
            ['_name' => 'page:register']
        );

        $builder->connect(
            '/sign-up/pre-confirm',
            'Pages::register_pre_confirm',
            ['_name' => 'page:register:pre:confirm']
        );

        $builder->connect(
            '/sign-up/confirm',
            'Pages::register_confirm',
            ['_name' => 'page:register:confirm']
        );

        $builder->connect(
            '/cart/pre-confirm/{type}/{id}',
            'Pages::cartPreConfirm',
            ['_name' => 'page:cart-pre-confirm']
        )
            ->setPass(['type', 'id'])
            ->setPatterns(['id' => '\d+', 'type' => '\d+']);

        $builder->connect(
            '/cart/checkout',
            'Pages::cartCheckout',
            ['_name' => 'page:cart-checkout']
        );

        /**
         * Currency Handler
         */
        $builder->connect(
            '/currencies/set-session-default-currency/{id}',
            'Admin/Currencies::setSessionDefaultCurrency'
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+'])
            ->setMethods(['POST']);

        /**
         * Invoices
         */
        $builder->connect(
            '/view-invoice/{id}',
            'Pages::viewInvoice',
            ['_name' => 'page:view-invoice']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+'])
            ->setMethods(['GET']);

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

    $routes->prefix('admin', function (RouteBuilder $builder) : void
    {
        /**
         * Authentication
         */

        // Auth Login
        $builder->connect(
            '/',
            'Users::login',
            ['_name' => 'admin:login']
        );

        // Auth Logout
        $builder->connect(
            '/logout',
            'Users::logout',
            ['_name' => 'admin:logout']
        );

        // Auth dashboard page
        $builder->connect(
            '/dashboard',
            'Dashboard::dashboard',
            ['_name' => 'admin:dashboard']
        );


        /**
         * Profile
         */

        // Users Profile
        $builder->connect(
            '/profile',
            'Users::editProfile',
            ['_name' => 'admin:users:profile']
        );


        /**
         * Users
         */

        // Users index
        $builder->connect(
            '/users',
            'Users::index',
            ['_name' => 'admin:users']
        );

        // Users add
        $builder->connect(
            '/users/add',
            'Users::add',
            ['_name' => 'admin:users:add']
        );

        // Users edit
        $builder->connect(
            '/users/edit/{id}',
            'Users::edit',
            ['_name' => 'admin:users:edit']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Users delete
        $builder->connect(
            '/users/{id}',
            'Users::delete',
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);


        /**
         * Clients
         */

        // Clients index
        $builder->connect(
            '/clients',
            'Clients::index',
            ['_name' => 'admin:clients']
        );

        // Clients add
        $builder->connect(
            '/clients/add',
            'Clients::add',
            ['_name' => 'admin:clients:add']
        );

        // Clients edit
        $builder->connect(
            '/clients/edit/{id}',
            'Clients::edit',
            ['_name' => 'admin:clients:edit']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Clients delete
        $builder->connect(
            '/clients/{id}',
            'Clients::delete',
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Clients get all
        $builder->connect(
            '/clients/search-clients/{characters}',
            'Clients::searchClients',
        )
            ->setPass(['characters'])
            ->setMethods(['post']);

        /**
         * Trainers
         */

        // Trainers index
        $builder->connect(
            '/trainers',
            'Trainers::index',
            ['_name' => 'admin:trainers']
        );

        // Trainers add
        $builder->connect(
            '/trainers/add',
            'Trainers::add',
            ['_name' => 'admin:trainers:add']
        );

        // Trainers edit
        $builder->connect(
            '/trainers/edit/{id}',
            'Trainers::edit',
            ['_name' => 'admin:trainers:edit']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Trainers delete
        $builder->connect(
            '/trainers/{id}',
            'Trainers::delete',
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);


        /**
         * Roles
         */

        // Roles index
        $builder->connect(
            '/roles',
            'Roles::index',
            ['_name' => 'admin:roles']
        );

        // Roles add
        $builder->connect(
            '/roles/add',
            'Roles::add',
            ['_name' => 'admin:roles:add']
        );

        // Roles edit
        $builder->connect(
            '/roles/edit/{id}',
            'Roles::edit',
            ['_name' => 'admin:roles:edit']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Roles delete
        $builder->connect(
            '/roles/{id}',
            'Roles::delete',
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        /**
         * Document Types
         */

        // Document Types index
        $builder->connect(
            '/document-types',
            'DocumentTypes::index',
            ['_name' => 'admin:documentTypes']
        );

        // Document Types add
        $builder->connect(
            '/document-types/add',
            'DocumentTypes::add',
            ['_name' => 'admin:documentTypes:add']
        );

        // Document Types edit
        $builder->connect(
            '/document-types/edit/{id}',
            'DocumentTypes::edit',
            ['_name' => 'admin:documentTypes:edit']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Document Types delete
        $builder->connect(
            '/document-types/{id}',
            'DocumentTypes::delete',
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);


        /**
         * Payments
         */

        /**
         * Currencies
         */

        // Currencies index
        $builder->connect(
            '/currencies',
            'Currencies::index',
            ['_name' => 'admin:currencies']
        );

        // Currencies add
        $builder->connect(
            '/currencies/add',
            'Currencies::add',
            ['_name' => 'admin:currencies:add']
        );

        // Currencies edit
        $builder->connect(
            '/currencies/edit/{id}',
            'Currencies::edit',
            ['_name' => 'admin:currencies:edit']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Currencies delete
        $builder->connect(
            '/currencies/{id}',
            'Currencies::delete',
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Currencies search
        $builder->connect(
            '/currencies/search-currency/{id}',
            'Currencies::searchCurrency',
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+'])
            ->setMethods(['post']);

        /**
         * Taxes
         */

        // Taxes index
        $builder->connect(
            '/taxes',
            'Taxes::index',
            ['_name' => 'admin:taxes']
        );

        // Taxes add
        $builder->connect(
            '/taxes/add',
            'Taxes::add',
            ['_name' => 'admin:taxes:add']
        );

        // Taxes edit
        $builder->connect(
            '/taxes/edit/{id}',
            'Taxes::edit',
            ['_name' => 'admin:taxes:edit']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Taxes delete
        $builder->connect(
            '/taxes/{id}',
            'Taxes::delete',
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        /**
         * Courses
         */

        // Courses index
        $builder->connect(
            '/classes',
            'Courses::index',
            ['_name' => 'admin:classes']
        );

        // Courses view
        $builder->connect(
            '/classes/{id}',
            'Courses::view',
            ['_name' => 'admin:classes:view']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+'])
            ->setMethods(['get']);

        // Courses add
        $builder->connect(
            '/classes/add',
            'Courses::add',
            ['_name' => 'admin:classes:add']
        );

        // Courses edit
        $builder->connect(
            '/classes/edit/{id}',
            'Courses::edit',
            ['_name' => 'admin:classes:edit']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Courses delete
        $builder->connect(
            '/classes/{id}',
            'Courses::delete',
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+'])
            ->setMethods(['post', 'delete']);

        /**
         * Plans
         */

        // Plans index
        $builder->connect(
            '/plans',
            'Plans::index',
            ['_name' => 'admin:plans']
        );

        // Plans view
        $builder->connect(
            '/plans/{id}',
            'Plans::view',
            ['_name' => 'admin:plans:view']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+'])
            ->setMethods(['get']);

        // Plans add
        $builder->connect(
            '/plans/add',
            'Plans::add',
            ['_name' => 'admin:plans:add']
        );

        // Plans edit
        $builder->connect(
            '/plans/edit/{id}',
            'Plans::edit',
            ['_name' => 'admin:plans:edit']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Plans delete
        $builder->connect(
            '/plans/{id}',
            'Plans::delete',
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+'])
            ->setMethods(['post', 'delete']);

        // Plans edit courses
        $builder->connect(
            '/plans/edit/{id}/courses',
            'Plans::editCourses',
            ['_name' => 'admin:plans:edit:courses']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Plans edit status
        $builder->connect(
            '/plans/edit/{id}/status',
            'Plans::editStatus',
            ['_name' => 'admin:plans:edit:status']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        /**
         * Orders
         */

        // Orders index
        $builder->connect(
            '/orders',
            'Orders::index',
            ['_name' => 'admin:orders']
        );

        // Orders view
        $builder->connect(
            '/orders/{id}',
            'Orders::view',
            ['_name' => 'admin:orders:view']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+'])
            ->setMethods(['get']);

        // Orders add
        $builder->connect(
            '/orders/add',
            'Orders::add',
            ['_name' => 'admin:orders:add']
        );

        // Orders edit
        $builder->connect(
            '/orders/edit/{id}',
            'Orders::edit',
            ['_name' => 'admin:orders:edit']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Orders delete
        $builder->connect(
            '/orders/{id}',
            'Orders::delete',
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+'])
            ->setMethods(['post', 'delete']);

        /**
         * Inscriptions
         */

        // Inscriptions index
        $builder->connect(
            '/inscriptions',
            'CourseEnrollments::index',
            ['_name' => 'admin:inscriptions']
        );

        // Inscriptions view
        $builder->connect(
            '/inscriptions/{id}',
            'CourseEnrollments::view',
            ['_name' => 'admin:inscriptions:view']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+'])
            ->setMethods(['get']);

        /**
         * Subscriptions
         */

        // Subscriptions index
        $builder->connect(
            '/subscriptions',
            'Subscriptions::index',
            ['_name' => 'admin:subscriptions']
        );

        // Subscriptions view
        $builder->connect(
            '/subscriptions/{id}',
            'Subscriptions::view',
            ['_name' => 'admin:subscriptions:view']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+'])
            ->setMethods(['get']);

        /**
         * Item Types
         */

        // Get Products related to specify Item Type
        $builder->connect(
            '/item-types/{id}/products',
            'ItemTypes::getProducts',
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+'])
            ->setMethods(['post']);

        // Get product related to specify Item Type
        $builder->connect(
            '/item-types/{id}/products/{pid}',
            'ItemTypes::getProduct',
        )
            ->setPass(['id', 'pid'])
            ->setPatterns(['id' => '\d+', 'pid' => '\d+'])
            ->setMethods(['post']);

        // Get products with type, id and item
        $builder->connect(
            '/item-types/process-product-data',
            'ItemTypes::processProductData',
        )
            ->setMethods(['post']);

        /**
         * Plan Billing Cycles
         */

        // Get Products related to specify Item Type
        $builder->connect(
            '/plan-billing-cycles/{id}',
            'PlanBillingCycles::item',
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+'])
            ->setMethods(['post']);

        /**
         * Invoices
         */

        // Invoices index
        $builder->connect(
            '/invoices',
            'Invoices::index',
            ['_name' => 'admin:invoices']
        );

        // Invoices view
        $builder->connect(
            '/invoices/{id}',
            'Invoices::view',
            ['_name' => 'admin:invoices:view']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+'])
            ->setMethods(['get']);

        // Invoices edit
        $builder->connect(
            '/invoices/edit/{id}',
            'Invoices::edit',
            ['_name' => 'admin:invoices:edit']
        )
            ->setPass(['id'])
            ->setPatterns(['id' => '\d+']);

        // Invoices update status to Paid
        $builder->connect(
            '/invoices/{id}/update-to-paid',
            'Invoices::updateToPaid',
            ['_name' => 'admin:invoices:updateToPaid']
        )
            ->setPass(['id'])
            ->setMethods(['post', 'put'])
            ->setPatterns(['id' => '\d+']);

        $builder->fallbacks();
    });

    /*
     * If you need a different set of middleware or none at all,
     * open new scope and define routes there.
     *
     * ```
     * $routes->scope('/api', function (RouteBuilder $builder): void {
     *     // No $builder->applyMiddleware() here.
     *
     *     // Parse specified extensions from URLs
     *     // $builder->setExtensions(['json', 'xml']);
     *
     *     // Connect API actions here.
     * });
     * ```
     */
};
