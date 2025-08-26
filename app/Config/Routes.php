<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('Homepage', 'Homepage::homepage');
$routes->get('Seminar', 'Seminar::seminar');
$routes->get('Webinar', 'Webinar::webinar');
$routes->get('Tentang', 'Tentang::tentang');
$routes->get('Kemitraan', 'Kemitraan::kemitraan');
$routes->get('Card/kec', 'Card::kec');
$routes->get('Card/iai', 'Card::iai');
$routes->get('Card/datcamp', 'Card::datcamp');  
$routes->get('Card/ace', 'Card::ace');
$routes->get('Card/paragon', 'Card::paragon');
$routes->get('Card/motivasi', 'Card::motivasi');
$routes->get('Card/kesehatan', 'Card::kesehatan');
$routes->get('Card/pemilahan', 'Card::pemilahan');
$routes->get('Card/pradima', 'Card::pradima');
$routes->get('Daftar', 'Daftar::daftar');
$routes->get('Daftarakun', 'Daftarakun::daftarakun');
$routes->post('masukakun/save', 'Daftarakun::save');
$routes->get('masukakun', 'masukakun::masukakun');
$routes->post('masukakun/proseslogin', 'masukakun::proseslogin');
$routes->get('Homepage', 'Home::homepage'); // Homepage user biasa



$routes->get('profile', 'Profile::profile');
$routes->get('logout', 'Profile::logout');
$routes->get('landingpage', 'Landingpage::index');
$routes->get('Daftar', 'Daftar::daftar');
$routes->post('Daftar/save', 'Daftar::save');
$routes->get('/login', 'Auth::index');
$routes->post('/login', 'Auth::verify');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::registered');
$routes->get('auth/logout', 'Auth::logout');

$routes->get('/', 'Auth::index');
$routes->get('/auth', 'Auth::index');
$routes->post('/auth', 'Auth::verify');
$routes->get('/auth/register', 'Auth::register');
$routes->post('/auth/register', 'Auth::registered');
$routes->get('/auth/logout', 'Auth::logout');

// Profile management
$routes->get('profile', 'Users::profile');
$routes->get('profile/edit', 'Users::editProfile');
$routes->put('profile', 'Users::updateProfile');
$routes->get('change-password', 'Users::changePassword');
$routes->put('change-password', 'Users::updatePassword');


// Group routes that require authentication
$routes->group('', ['filter' => '\App\Filters\AuthFilter'], function ($routes) {
    // ✅ Tambahkan route dashboard utama (redirect ke event)
    $routes->get('dashboard', function () {
        return redirect()->to('/dashboard/event');
    });


    // Users
    $routes->get('users/active/(:num)/(:num)', 'Users::active/$1/$2');
    $routes->resource('users', ['controller' => '\App\Controllers\Users']);

    // ✅ Group for dashboard routes
    $routes->group('dashboard', ['namespace' => 'App\Controllers\Dashboard'], function ($routes) {
        $routes->get('event', 'EventController::index');
        $routes->get('event/new', 'EventController::new');
        $routes->post('event', 'EventController::create');
        $routes->get('event/(:num)/edit', 'EventController::edit/$1');
        $routes->put('event/(:num)', 'EventController::update/$1');
        $routes->delete('event/(:num)', 'EventController::delete/$1');
    });
});
