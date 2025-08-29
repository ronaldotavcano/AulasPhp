<?php

namespace Unimar\Poo;

class Pessoa{
    private string $cpf;
    protected string $nome;
    protected string $sobrenome;

    public function __construct(string $cpf, string $nome, string $sobrenome) {
        $this->cpf = $cpf;
        $this->nome = $nome;
        $this->sobrenome = $sobrenome;
    }

    public function getCpf(): string{
        return $this->cpf;
    }

    public function getNomeCompleto(): string{
        return $this->nome. " " . $this->sobrenome;
    }
}    