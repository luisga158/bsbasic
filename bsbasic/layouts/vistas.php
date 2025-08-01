<?php
$titlemdl = 'Paginas';
$arnmbtns = array("Tabla Lib JS","Tabla Lib","Vistas","Listado de Links","Ver metadatos de url","Bases de datos","Panel Principal","Referencia","Primeras pruebas");
$arhrefbtns =  array("tablajs","tabla","vistas","lnk","urlmetadata","showdbauto","inicio","referencia","primera");
include $layts . "modals/modalbtn.php";
?>
<div class="container-fluid px-1">
    <div class="container-flex p-3 my-1">
        <div class=" text-center">
            <div class="display-5 text-bg-dark p-1 my-2">Trabajando con vistas.</div>
            <a type="button" href="login" class="btn btn-info">Empecemos con las de sesion - Login</a>
            <hr>
            <div class="text-bg-primary p-1 my-2">
                Ya estan las de full screen, sin imagen, pero hay que modificar internamente.
                <br>registerfull, en direccion muestra la vista de registro full screen
            </div>
            <div class="text-bg-dark p-1 my-2">
                Aqui tenemos el grupo de vistas - login - register - recoverypass, o  forgotpass - resendverify; de ser necesario - chekmail - setnewwpass
                <br>Hay que tener en cuenta las variables internas, ya en $rutalayouts = $layts; fue necesario. Es mejor unificar.
                <br>Por otra parte las funciones, involucradas, eventos, ver como globalizar.
            </div>
            <hr>
            <button class="btn btn-primary" id="upmodalbtn" data-bs-toggle="modal" data-bs-target="#modalbtn">Tenemos un modal dinamico</button>
            <div class="text-bg-dark p-1 my-2">
                Modificando los arrays se modifica el contenido y titulo
            </div>
            <hr>
                <a type="button" href="../" target="_blank" class="btn btn-info">Encabezados de navbar centrada de dos colores un template con variables</a>
            <hr>
        </div>
    </div>
</div>