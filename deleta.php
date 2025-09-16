<?php

session_start();

$id = $_GET["id"];

array_splice($_SESSION["livros"], $id, 1);

header("location: listagem.php");