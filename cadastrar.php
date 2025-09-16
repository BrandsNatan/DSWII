<?php
session_start();

$titulo = $_GET["titulo"];
$autor = $_GET["autor"];
$ano = $_GET["ano"];
$isbn = $_GET["isbn"];

if( !isset( $_SESSION["livros"] ) ) {
    $_SESSION["livros"] = array();
}

$prod = [
    "titulo" => $titulo,
    "autor" => $autor,
    "ano" => $ano,
    "isbn"   => $isbn
];

array_push( $_SESSION["livros"], $prod );

header( "location: listagem.php" );
