<?php
namespace App\Dominio;

class Comentario extends Item implements Priorizable
{
    public function estado(): string
    {
        return "Comentario";
    }
    public function prioridad(): int
    {
        return 5;
    }
}

?>