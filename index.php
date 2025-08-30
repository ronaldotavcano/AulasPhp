<?php

require_once "vendor/autoload.php";

// importando a classe Pessoa
use Unimar\Poo\Pessoa;
// importando a classe ContaBancaria
use Unimar\Poo\ContaBancaria;
use Unimar\Poo\ContaCorrente;
use Unimar\Poo\ContaSalario;

$alguem = new Pessoa("00001122233", "Ronaldo", "Tavares");

echo $alguem->getCpf() . ": " . $alguem->getNomeCompleto();

$contaUser = new ContaBancaria($alguem, 1400);

echo "Saldo atual: " . $contaUser->getSaldo();
echo "\n";
echo"--------------\n";

// acionando a função depositar na contaUser

$contaUser->depositar(2500.42);

echo "Saldo atual: " . $contaUser->getSaldo();
echo "\n";
echo"--------------\n";
// tudo que é protected a classe filha tem acesso, public tudo tem acesso
$contaCorrente = new ContaCorrente($alguem, 5000);
echo "Saldo atual: " . $contaCorrente->getSaldo();
echo "\n";
echo "--------------\n";

$contaCorrente->sacar(1000);
echo "Saldo atual: " . $contaCorrente->getSaldo();
echo "\n";
echo "--------------\n";

echo $contaCorrente->RetornarDados();
// não vai dar certo pq a classe mãe nn recebe da filha
//echo $ContaUser->RetornarDados();

echo $contaCorrente->Transferir($contaUser, 50.00);
echo "\nSaldo atual da conta corrente: " . $contaCorrente->getSaldo();
echo "\n";

echo "Saldo atual da conta bancaria: " . $contaUser->getSaldo();
echo "\n";


