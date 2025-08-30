<?php

require_once "vendor/autoload.php";

// importando a classe Pessoa
use Unimar\Poo\Pessoa;
// importando a classe ContaBancaria
use Unimar\Poo\ContaBancaria;

$alguem = new Pessoa("00001122233", "Ronaldo", "Tavares");

echo $alguem->getCpf() . ": " . $alguem->getNomeCompleto();

$ContaUser = new ContaBancaria($alguem, 1400);

echo "Saldo atual: " . $ContaUser->getSaldo();
echo"\n";

// acionando a função depositar na contaUser

$ContaUser->depositar(2500.42);

echo "Saldo atual: " . $ContaUser->getSaldo();
echo"\n";

