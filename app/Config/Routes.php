
<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// --------------------------------------------------
// Public pages
// --------------------------------------------------

$routes->get('/', 'Pages::view/home');
$routes->get('home', 'Pages::view/home');
$routes->get('about', 'Pages::view/about');

// --------------------------------------------------
// News routes
// --------------------------------------------------

// Public news pages
$routes->get('news', 'News::index');
$routes->get('news/index', 'News::index');

// Create article
$routes->get('news/new', 'News::new', [
    'filter' => 'role:author,editor,admin'
]);

$routes->post('news', 'News::create', [
    'filter' => 'role:author,editor,admin'
]);

// Edit article
$routes->get('news/(:segment)/edit', 'News::edit/$1', [
    'filter' => 'role:author,editor,admin'
]);

// Update article
$routes->post('news/(:segment)/update', 'News::update/$1', [
    'filter' => 'role:author,editor,admin'
]);

// Delete article
$routes->post('news/(:segment)/delete', 'News::delete/$1', [
    'filter' => 'role:author,editor,admin'
]);

// View article - keep after specific news routes
$routes->get('news/(:segment)', 'News::show/$1');

// --------------------------------------------------
// Author routes
// --------------------------------------------------

$routes->get('authors', 'Authors::index');
$routes->get('authors/(:segment)', 'Authors::show/$1');

// --------------------------------------------------
// Category routes - Admin only
// --------------------------------------------------

$routes->get('categories', 'Categories::index', [
    'filter' => 'role:admin'
]);

$routes->get('categories/create', 'Categories::create', [
    'filter' => 'role:admin'
]);

$routes->post('categories/store', 'Categories::store', [
    'filter' => 'role:admin'
]);

$routes->get('categories/(:num)/edit', 'Categories::edit/$1', [
    'filter' => 'role:admin'
]);

$routes->post('categories/(:num)/update', 'Categories::update/$1', [
    'filter' => 'role:admin'
]);

$routes->post('categories/(:num)/delete', 'Categories::delete/$1', [
    'filter' => 'role:admin'
]);

// --------------------------------------------------
// Authentication routes
// --------------------------------------------------

$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::authenticate');

$routes->get('logout', 'Auth::logout');

// --------------------------------------------------
// Dashboard
// --------------------------------------------------

$routes->get('dashboard', 'Dashboard::index', [
    'filter' => 'auth'
]);

// --------------------------------------------------
// Editor dashboard and review actions
// --------------------------------------------------

$routes->get('editor', 'Editor::index', [
    'filter' => 'role:editor,admin'
]);

$routes->post('editor/publish/(:num)', 'Editor::publish/$1', [
    'filter' => 'role:editor,admin'
]);

$routes->post('editor/reject/(:num)', 'Editor::reject/$1', [
    'filter' => 'role:editor,admin'
]);

$routes->post('admin/users/(:num)/role', 'Admin::updateRole/$1', [
    'filter' => 'role:admin'
]);

$routes->post('admin/users/(:num)/status', 'Admin::toggleStatus/$1', [
    'filter' => 'role:admin'
]);

// --------------------------------------------------
// Pages routes
// --------------------------------------------------

$routes->get('admin/users', 'Admin::users', [
    'filter' => 'role:admin'
]);

$routes->get('pages', 'Pages::index');
$routes->get('my-articles', 'News::myArticles', [
    'filter' => 'role:author'
]);


// --------------------------------------------------
// Catch-all route - MUST remain last
// --------------------------------------------------

$routes->get('(:segment)', 'Pages::view/$1');
