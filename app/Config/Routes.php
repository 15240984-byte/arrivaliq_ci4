<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Route Halaman Utama - Form Input Prediksi
$routes->get('/', 'ArrivalIQ::index');
$routes->get('arrivaliq', 'ArrivalIQ::index');

// Route Proses Prediksi & Time-Margin Engine
$routes->post('arrivaliq/predict', 'ArrivalIQ::predict');
$routes->post('predict', 'ArrivalIQ::predict');

// Route Dashboard Hasil Prediksi & Rekomendasi Preskriptif
$routes->get('arrivaliq/hasil/(:num)', 'ArrivalIQ::hasil/$1');
$routes->get('hasil/(:num)', 'ArrivalIQ::hasil/$1');

// Route Hapus Data Transaksi (tb_predictions)
$routes->get('arrivaliq/delete/(:num)', 'ArrivalIQ::delete/$1');
$routes->post('arrivaliq/delete/(:num)', 'ArrivalIQ::delete/$1');
$routes->get('arrivaliq/clear', 'ArrivalIQ::clear');
$routes->post('arrivaliq/clear', 'ArrivalIQ::clear');

// ==========================================
// RESTful API Routes (ArrivalIQ API v1)
// ==========================================
$routes->group('api/v1', ['namespace' => 'App\Controllers\Api'], function ($routes) {
    $routes->get('status', 'ArrivalIQApi::status');
    $routes->post('predict', 'ArrivalIQApi::predict');
    $routes->get('history', 'ArrivalIQApi::history');
    $routes->get('history/(:num)', 'ArrivalIQApi::show/$1');
    $routes->delete('history/(:num)', 'ArrivalIQApi::delete/$1');
});

// Alias ringkas /api/...
$routes->group('api', ['namespace' => 'App\Controllers\Api'], function ($routes) {
    $routes->get('status', 'ArrivalIQApi::status');
    $routes->post('predict', 'ArrivalIQApi::predict');
    $routes->get('history', 'ArrivalIQApi::history');
    $routes->get('history/(:num)', 'ArrivalIQApi::show/$1');
    $routes->delete('history/(:num)', 'ArrivalIQApi::delete/$1');
});
