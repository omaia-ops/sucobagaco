<?php
$host="localhost";
$user="root";
$pass="";
$db="suco";

$conexao = mysqli_connect($host,$user,$pass,$db);

if($conexao){
    echo "";
}else{
    echo "Falhou.";
}
?>