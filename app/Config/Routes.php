<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('CvController'); // Mengubah default controller
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

$routes->setAutoRoute(false); // Menonaktifkan auto-routing untuk keamanan

$routes->get('/', 'CvController::index');
$routes->get('/pendidikan', 'CvController::pendidikan');
$routes->get('/pengalaman', 'CvController::pengalaman');
$routes->get('/keahlian', 'CvController::keahlian');
$routes->get('/portofolio', 'CvController::portofolio');

if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}