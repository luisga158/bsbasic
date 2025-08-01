<?php
//include_once $layts . "sesion/comunupcol.php";     // Las cookies anteriores estan en la layout cooky.php
//include_once $layts . "sesion/comunup.php";     // Las cookies anteriores estan en la layout cooky.php
if ($pagina == "login") {
    include_once $layts . "sesion/comunup.php";     // Las cookies anteriores estan en la layout cooky.php
    include_once $layts . "sesion/login.php";     // Las cookies anteriores estan en la layout cooky.php
}
if ($pagina == "register") {
    include_once $layts . "sesion/register.php";     // Las cookies anteriores estan en la layout cooky.php
}
if ($pagina == "registerfull") {
    include_once $layts . "sesion/registerfull.php";     // Las cookies anteriores estan en la layout cooky.php
}
if ($pagina == "forgot-password") {
    include_once $layts . "sesion/comunup.php";     // Las cookies anteriores estan en la layout cooky.php
    include_once $layts . "sesion/forgot-password.php";     // Las cookies anteriores estan en la layout cooky.php
}
include_once $layts . "sesion/comundwn.php";     // Las cookies anteriores estan en la layout cooky.php
?>