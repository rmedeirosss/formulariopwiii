<?php

require 'Usuario.class.php';

$usuario = new Usuario();
$conecta = $usuario->conn();

if( $conecta ){
    $user = $usuario->checkUser("admin@gmail.com");
    if( $user ){
        echo "P A R A B E N S ! Usuario existe no banco de dados!";
    }else{
        echo "Nao existe usuario com esse email cadastrado no banco!";
    }

    $pass = $usuario->checkPass("admin@gmail.com", "123");
    
    if( $pass){
        echo "<script>alert('Usuario e senha Cadastrados')</script>";
    }else{
        echo "<script>alert('NAO ENCONTREI Usuario e senha!')</script>";
    }
}else{
    echo "<h1>Erro ao conectar. Tente mais tarde!";
}