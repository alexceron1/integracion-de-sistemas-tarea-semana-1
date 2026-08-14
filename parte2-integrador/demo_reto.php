<?php

require_once __DIR__.'/src/App/Dominio/Priorizable.php';
require_once __DIR__ . '/src/App/Dominio/Item.php';
require_once __DIR__ . '/src/App/Dominio/Tarea.php';
require_once __DIR__ . '/src/App/Dominio/Nota.php';
require_once __DIR__.'/src/App/Dominio/Comentario.php';

use App\Dominio\Tarea;
use App\Dominio\Nota;
use App\Dominio\Comentario;

$items = [
    new Tarea('Refactorizar login', 1),
    new Nota('Recordar reunión con el cliente'),
    new Tarea('Escribir pruebas unitarias', 2),
    new Comentario('Comentario de prueba'),
];

foreach ($items as $item){
    echo $item->titulo()." -> ".$item->estado()." (prioridad ".$item->prioridad().")".PHP_EOL;
}

?>