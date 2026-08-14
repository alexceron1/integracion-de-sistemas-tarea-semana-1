<?php

require_once __DIR__.'/src/App/Dominio/Priorizable.php';
require_once __DIR__.'/src/App/Dominio/Item.php';
require_once __DIR__.'/src/App/Dominio/Tarea.php';

use App\Dominio\Tarea;

$tarea1 = new Tarea('Construir clase Tarea (PHP)', 1, new DatetimeImmutable()->modify('+1 days'));
$tarea2 = new Tarea('Configurar tablero Kanban', 2, new DateTimeImmutable());
$tarea3 = new Tarea('Configurar la base de datos', 2, new DatetimeImmutable()->modify('-1 days'));
$tarea4 = new Tarea('Configurar la imagen Docker', 1, new DateTimeImmutable()->modify('+10 days'));

echo "{$tarea1->titulo()} -> {$tarea1->estado()} (prioridad {$tarea1->prioridad()})".PHP_EOL;
echo "{$tarea2->titulo()} -> {$tarea2->estado()} (prioridad {$tarea2->prioridad()})".PHP_EOL.PHP_EOL;

// Confirmar vencimiento de las tareas
$statusTarea3 = $tarea3->esVencida(new DateTimeImmutable()) ? 'Sí' : 'No';
$statusTarea4 = $tarea4->esVencida(new DateTimeImmutable()) ? 'Sí' : 'No';
echo "Tarea del pasado vencida: {$statusTarea3}".PHP_EOL;
echo "Tarea del futuro vencida: {$statusTarea4}".PHP_EOL.PHP_EOL;

$tarea1->mover(1); // 1 = "En progreso"
echo "Después de mover tarea1: ".$tarea1->estado().PHP_EOL;
echo "tarea2 sigue en: ".$tarea2->estado()." (no se vio afectada)".PHP_EOL;

?>