<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$link = mysqli_connect("localhost", "root", "", "porva");

$email = $_POST["email"];
$senha = $_POST["senha"];
$result = mysqli_query($link, "SELECT * FROM usuario where email='$email' and senha='$senha'");

/* Obtém o número de linhas no resultado */
$row_cnt = mysqli_num_rows($result);

if($row_cnt === 1){
    header("Location: ./dashboard.php");
}else{
    header("Location: ./erro.php");
}

?>