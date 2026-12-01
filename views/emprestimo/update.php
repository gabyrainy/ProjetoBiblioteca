<?php
    require "../../autoload.php";

    // Instanciar um objeto da classe Usuario (bean)
    $emprestimo = new Emprestimo();

    // Definir os valores dos atributos a partir dos dados do form 
    $emprestimo->setDescricao($_POST['descricao']);
    $emprestimo->setId($_POST['id']);

    // Instanciar um objeto da classe UsuarioDAO
    $dao = new EmprestimoDAO();

    //invocar o método update da classe UsuarioDAO
    $dao->update ($emprestimo);

    //Redirecionar para o index 
    header ('Location: index.php');