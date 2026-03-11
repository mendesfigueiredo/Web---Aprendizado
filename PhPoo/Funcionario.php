<?php
    class Funcionario{
        var $nome, $salario;
        var $validacao;
        /*function Funcionario($n, $s){
            $this->nome = $n;
            $this->salario = $s;
        } */
       function preenchimento($v){
            $this->validacao = $v;
       }
       function __construct($n, $s){
            $this->nome = $n;
            $this->salario = $s;
       }
       function aumentoSalario($valor){
            $this->salario += $valor;
       }
    }
?>