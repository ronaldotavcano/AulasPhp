<?php

namespace Unimar\Poo;

use Unimar\Poo\ContaBancaria;
// Class ContaCorrente herdando de ContaCorrente(classe mãe)
class ContaCorrente extends ContaBancaria{
    public function RetornarDados(): string{
        $saldo = $this->saldo;
        $cpf = $this->titular->getCpf();
        $nome = $this->titular->getNomeCompleto();

        $dados = "CPF: $cpf\nNome Completo: $nome\n---\nSaldo atual: $saldo";

        return $dados;
    }

    public function Transferir(ContaBancaria $destinatario, float $valor): void{
        if ($this->saldo < $valor){
            echo "Saldo Insuficiente.\n";
            return;
        }

        // como eu vou transferir eu retiro o valor de $this e envio para o destinatario
        $this->sacar($valor);
        $destinatario->depositar($valor);
    }
}