<?php
interface Nadador
{
	public function nadar():string;
}

class Pato implements Nadador
{
	public function nadar(): string
	{
		return "El pato nada en la superficie.";
	}
}

class Pez implements Nadador
{
	public function nadar(): string
	{
		return "El pez nada bajo el agua.";
	}
}

class Persona implements Nadador
{
	public function nadar(): string
	{
		return "La persona nada tanto bajo como en la superficie";
	}
}

$animales = [new Pato(), new Pez(), new Persona()];

foreach ($animales as $animal){
	echo $animal->nadar().PHP_EOL;
}

echo PHP_EOL."¿Pato es Nadador? ".($animales[0] instanceof Nadador ? "Si" : "No").PHP_EOL;
echo "¿Pato es un tipo de Pez? ".($animales[0] instanceof Pez ? "Si" : "No").PHP_EOL;
echo "¿Persona es un tipo de Pez? ".($animales[2] instanceof Pez ? "Si" : "No").PHP_EOL;

?>