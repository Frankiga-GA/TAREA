<?php

use App\Controllers\ReporteController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
//reportes
$routes->get('/reportes/r1','ReporteController::getReport1');
$routes->get('/reportes/r2','ReporteController::getReport2');
$routes->get('/filtro', 'FiltroController::index'); // Para mostrar el formulario
$routes->post('/reportes/r4','ReporteController::getReporte4'); // Para procesar el formulario y generar el reporte
$routes->get('/busqueda', 'BusquedaController::index');  