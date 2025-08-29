<?php

require_once "vendor/autoload.php";

// importando a classe Pessoa
use Unimar\Poo\Pessoa;
// importando a classe ContaBancaria
use Unimar\Poo\ContaBancaria;

$alguem = new Pessoa("00001122233", "Ronaldo", "Tavares");

echo $alguem->getCpf() . ": " . $alguem->getNomeCompleto();

$itau = new ContaBancaria($alguem, 1400);
