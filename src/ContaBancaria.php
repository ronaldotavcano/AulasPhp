<?php

namespace Unimar\Poo;

use Unimar\Poo\Pessoa;

class ContaBancaria{
    protected Pessoa $titular;
    protected float $saldo = 0.0;

    public function __construct(Pessoa $titular, float $saldo){
        $this->titular = $titular;
        $this->saldo = $saldo;
    }       

    public function getSaldo(){
        return $this->saldo;
    }

    public function depositar(float $valor): void{
        $this->saldo +=$valor;
    }

    public function sacar(float $valor): void{
        $this->saldo -=$valor;
    }
}


