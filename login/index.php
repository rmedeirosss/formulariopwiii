<?php
require 'Usuario.class.php';
$usuario = new Usuario();;

$conn = $usuario->conecta();


if ( $conn ){
    ?>
    <form method = "post" action="login.php" >
    <input type="text"      placeholder = "Digite um nome" name = "nome" ><p>
    <input type="text"      placeholder = "Digite um email" name = "email" ><p>
    <input type="password"  placeholder = "Digite uma senha" name = "senha" ><p>
    <input type="submit"    value = "Login">
    <a href="cadastrar.php">Novo por aqui? Cadastre-se</a>
    </form>
    <?php
}




