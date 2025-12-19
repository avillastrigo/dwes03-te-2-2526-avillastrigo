<?php

require_once 'Router/Router.php';
require_once 'Views/JsonView.php';
require_once 'Models/CsvModel.php'; 
require_once 'Models/ClaseModel.php';
require_once 'Models/ReservaModel.php';

$router = new Router();

// --- Definición de Rutas (Endpoints) para CRUD CLASES ---

// GET /clases -> obtener todas las clases
$router->add('GET', '/clases', 'Clase@getAll'); 

// GET /clases/{id} -> obtener clase por ID
$router->add('GET', '/clases/{id}', 'Clase@getById'); 

// POST /clases -> crear una nueva clase
$router->add('POST', '/clases', 'Clase@create'); 

// PUT /clases/{id} -> actualizar clase por ID
$router->add('PUT', '/clases/{id}', 'Clase@update'); 

// DELETE /clases/{id} -> eliminar clase por ID
$router->add('DELETE', '/clases/{id}', 'Clase@delete');

// --- Definición de Rutas (Endpoints) para CRUD RESERVAS ---

// GET /reservas -> obtener todas las reservas
$router->add('GET', '/reservas', 'Reserva@getAll'); 

// GET /reservas/{id} -> obtener reserva por ID
$router->add('GET', '/reservas/{id}', 'Reserva@getById');

// POST /reservas -> crear una nueva reserva
$router->add('POST', '/reservas', 'Reserva@create');

// PUT /reservas/{id} -> actualizar reserva por ID
$router->add('PUT', '/reservas/{id}', 'Reserva@update');

// DELETE /reservas/{id} -> eliminar reserva por ID
$router->add('DELETE', '/reservas/{id}', 'Reserva@delete');

$router->dispatch();