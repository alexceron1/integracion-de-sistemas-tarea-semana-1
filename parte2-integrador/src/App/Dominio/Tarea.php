<?php

namespace App\Dominio;

use \DateTimeImmutable;

class Tarea extends Item implements Priorizable
{
	private const COLUMNAS = ['Por hacer', 'En progreso', 'Hecho'];

	private int $columna = 0;
	private int $prioridad;
	private DateTimeImmutable $fechaLimite;

	public function __construct(string $titulo, int $prioridad, DateTimeImmutable $fechaLimite = new DateTimeImmutable())
	{
		parent::__construct($titulo);
		$this->fechaLimite = $fechaLimite;
		$this->prioridad = $prioridad;
		
	}
	
	public function mover(int $indice): void
	{
		$this->columna = $indice;
	}

	public function esVencida(\DateTimeImmutable $hoy): bool
	{
		return $hoy > $this->fechaLimite;
	}
	
	public function estado(): string
	{
		return self::COLUMNAS[$this->columna];
	}

	public function prioridad(): int
	{
		return $this->prioridad;
	}

}

?>
