<?php
if(!isset($_SESSION)){
    session_start();
}
if(!isset($_SESSION['id'])){
    die("acesso negado.<p><a href=\"index.php\">Entrar</a></p>");
}
?>