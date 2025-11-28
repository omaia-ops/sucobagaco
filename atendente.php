<?php
include("conecta.php");
$nome=$_POST['nome'];
$email=$_POST['email'];
$senha=$_POST['senha'];
$telefone=$_POST['telefone'];
$cpf=$_POST['cpf'];
$idade=$_POST['idade'];

mysqli_query($conexao,"INSERT INTO `funcionario`(`id_funcionario`, `nome`, `email`, `senha`, `telefone`, `cpf`, `idade`) VALUES (default, '$nome','$email','$senha','$telefone','$cpf','$idade')");

if($_POST){
header("location:cadatendente.php");
}
?>