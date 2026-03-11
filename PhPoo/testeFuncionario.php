<?php
    include "Funcionario.php";

    $f = new Funcionario("Pedro Cabral", 1200);
    echo("O funcionário " . $f->nome . " recebe R$ " . $f->salario . "<br /><br />");

    $f->aumentoSalario(200);
    echo("Novo salário " . $f->salario . "<br /><br />");

    $f->preenchimento(true);
    if($f->validacao == true){
        echo("Novo modo de estudos ativado!! ");
    }

?>