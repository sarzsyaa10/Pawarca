<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
$routes->get('/', 'Home::index');
$routes->get('home', 'Home::index');


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
$routes->group('', ['namespace' => 'App\Controllers'], function ($routes) {

    // Login
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::attemptLogin');

    // Register
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::attemptRegister');

    // Logout
    $routes->get('logout', 'AuthController::logout');

    // Forgot & Reset
    $routes->get('forgot', 'AuthController::forgot');
    $routes->post('forgot', 'AuthController::attemptForgot');

    $routes->get('reset-password/(:segment)', 'AuthController::showResetForm/$1');
    $routes->post('reset-password', 'AuthController::processReset', ['as' => 'reset-password']);
});

// PROFILE
$routes->group('', ['filter' => 'login'], function($routes) {
    $routes->get('profile', 'ProfileController::index'); 
    $routes->get('profile/edit', 'ProfileController::edit'); 
    
    $routes->post('profile/update', 'ProfileController::update');

    $routes->get('profile/password', 'ProfileController::password');
    $routes->post('profile/password', 'ProfileController::updatePassword');
});

/*
|--------------------------------------------------------------------------
| SERVICE & PRODUCT PUBLIC
|--------------------------------------------------------------------------
*/
$routes->get('grooming', 'Grooming::index');
$routes->get('clinic', 'Clinic::index');

$routes->get('product/(:num)', 'Home::detail/$1');


/*
|--------------------------------------------------------------------------
| SHOP & CART
|--------------------------------------------------------------------------
*/
$routes->get('shop', 'Shop::index');
$routes->get('shop/category/(:any)', 'Shop::category/$1');
$routes->get('shop/detail/(:any)', 'Shop::detail/$1');

$routes->post('shop/add-to-cart', 'Shop::addToCart');
$routes->get('shop/cart', 'Shop::cart');
$routes->get('shop/cart/delete/(:num)', 'Shop::deleteCart/$1');

$routes->post('cart/add', 'Cart::add');
$routes->get('cart', 'Cart::index');
$routes->get('cart/updateQty/(:num)/(:segment)', 'Cart::updateQty/$1/$2'); 
$routes->get('cart/delete/(:num)', 'Cart::delete/$1');      
$routes->post('checkout/selected', 'Checkout::selected');


/*
|--------------------------------------------------------------------------
| CHECKOUT
|--------------------------------------------------------------------------
*/
$routes->get('checkout', 'Checkout::index');
$routes->post('checkout/buyNow', 'Checkout::buyNow');
$routes->post('checkout/cart', 'Checkout::checkoutCart');

$routes->post('shop/process_order', 'Shop::process_order');


/*
|--------------------------------------------------------------------------
| BOOKING
|--------------------------------------------------------------------------
*/
$routes->get('booking/form/(:segment)/(:num)', 'Booking::index/$1/$2');
$routes->post('booking/checkout', 'Booking::checkout');
$routes->post('booking/process', 'Booking::process');
$routes->get('booking/success/(:any)', 'Booking::success/$1');
$routes->get('booking/history', 'Booking::history');

$routes->get('booking/cetak/tiket/(:segment)', 'Booking::cetakTiket/$1');
$routes->get('booking/cetak/struk/(:segment)', 'Booking::cetakStruk/$1');

$routes->post('booking/upload', 'Booking::uploadBukti');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (PROTECTED)
|--------------------------------------------------------------------------
*/
$routes->group('admin', [
    'namespace' => 'App\Controllers\Admin',
    'filter'    => 'role:admin'
], function ($routes) {

    // Dashboard
    $routes->get('/', 'Admin::index');

    // Produk (CRUD)
    $routes->get('products', 'ProductController::index');
    $routes->get('products/create', 'ProductController::create');
    $routes->post('products/store', 'ProductController::store');
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'ProductController::update/$1');
    $routes->post('products/delete/(:num)', 'ProductController::delete/$1');

    // // Profil Admin
    // $routes->get('profile', 'Admin::profile');
    // $routes->get('profile/password', 'Admin::changePassword');
    // $routes->post('profile/password', 'Admin::updatePassword');

    // Detail Pesanan
    $routes->get('detail/(:any)', 'Admin::detail/$1');
    $routes->post('update-status', 'Admin::updateStatus');
});

$routes->get('search', 'SearchController::index');

$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function($routes) {
    
    // Halaman Edit
    $routes->get('home/edit', 'HomeEditor::edit');
    
    // Proses Update 
    $routes->post('home/update', 'HomeEditor::update');

});

$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {

    // =========================
    // CLINIC
    // =========================
    $routes->get('services/clinic', 'ClinicController::index');
    $routes->get('services/clinic/create', 'ClinicController::create');
    $routes->post('services/clinic/store', 'ClinicController::store');
    $routes->get('services/clinic/edit/(:num)', 'ClinicController::edit/$1');
    $routes->post('services/clinic/update/(:num)', 'ClinicController::update/$1');
    $routes->get('services/clinic/delete/(:num)', 'ClinicController::delete/$1');

});

$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {

    // ===== GROOMING SERVICES =====
    $routes->get('services/grooming', 'ServiceController::index');
    $routes->get('services/grooming/create', 'ServiceController::create');
    $routes->post('services/grooming/store', 'ServiceController::store');

    $routes->get('services/grooming/edit/(:num)', 'ServiceController::edit/$1');
    $routes->post('services/grooming/update/(:num)', 'ServiceController::update/$1');

    $routes->get('services/grooming/delete/(:num)', 'ServiceController::delete/$1');

});

// ============================
// Ulasan
// ============================
$routes->group('ulasan', function($routes) {
    $routes->get('/', 'Ulasan::index');
    $routes->get('create', 'Ulasan::create');
    $routes->post('store', 'Ulasan::store');
});

