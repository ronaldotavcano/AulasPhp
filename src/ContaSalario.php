<?php

namespace Unimar\Poo;

use Unimar\Poo\ContaCorrente;

class ContaSalario extends ContaCorrente{
    protected ContaCorrente $empresa;
    protected float $salario = 5000.00;

}