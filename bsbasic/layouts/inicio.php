<?php
//console_log(getUrlContents('https://compulg.com.co/'));
//console_log(getUrlData('https://compulg.com.co/m/volantes/HostalElParaiso.php'));
//include_once $layts . "modals/modalbtn.php";
$titlemdl = 'Paginas';
$arnmbtns = array("Tabla Lib JS", "Tabla Lib", "Vistas", "Listado de Links", "Ver metadatos de url", "Bases de datos", "Panel Principal", "Referencia", "Primeras pruebas");
$arhrefbtns = array("tablajs", "tabla", "vistas", "lnk", "urlmetadata", "showdbauto", "inicio", "referencia", "primera");
include $layts . "modals/modalbtn.php";
?>
<!-- bootstrap modificado con css fucion para dark-teme bs, se crea la funcion js -->
<!-- Encabezado navbar - container fluid con encabezado y margen top para navbar fija -->
<div class="container px-1 border text-center">
    <h3>
        <i class="fa fa-car animate__animated animate__heartBeat animate__infinite infinite" style="font-size:30px;color:red;"></i> - Rrrrrmm - Despegando - Panel Principal
    </h3>
    <div class="h5">
        Centralizando recursos, herramientas propias - y diseños.
    </div>
</div>
<!-- Inicio contenedor botones de secciones -->
<div class="container-fluid px-1">
    <div class="container-flex p-3">
        <!-- Inicio botones -->
        <div class=" text-center">
            <button class="btn btn-primary" id="upmodalbtn" data-bs-toggle="modal" data-bs-target="#modalbtn">Menu Modal BS</button>
            <button class="btn btn-primary" onclick="showThis('spk-cont')">My Menu Pop UP</button>
            <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#db">Usando Cobjdb</button>
            <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#exp">Metadtos Cookies y Funcions</button>
            <a href="vistas"><button class="btn btn-primary">Vistas</button></a>
        </div>
    </div>
</div>
<!-- Inicio contenedor de secciones -->
<div id="db" class="collapse show container-flex p-3 my-1 text-bg-dark">
    <div class=" text-center">
        <div class="h5 text-bg-light p-1 my-2">Usando mi clase PHP - Cobjdb.</div>
        <a type="button" href="lnk" class="btn btn-danger">Link</a>
        <a type="button" href="showdbauto" class="btn btn-success">Bases de Datos</a>
    </div>
</div>
<div id="exp" class="collapse container-fluid px-1">
    <div class="container-flex p-3 my-1 text-bg-primary">
        <div class=" text-center">
            <div class="h5 text-bg-success p-1 my-2">Trabajando con metadatos, cookies y funciones.</div>
            <a type="button" href="urlmetadata" class="btn btn-info">Ver metadatos de URL</a>
            <button class="btn btn-success" onclick='showCookiesInConsol()'>Ver cookies en consola</button>
            <button class="btn btn-danger" onclick='getfaviconJS()'>Funcion libre</button>
            <hr>
        </div>
    </div>
</div>
<div class="container-flex p-3 my-1 text-bg-dark">
    <!-- Seccion de acompañamiento mostrando el bloque de tamaño diferente -->
    <div class="animate__animated animate__backInDown">
        <div class="container p-3 my-3 animate__animated animate__delay-3s animate__pulse animate__repeat-3 text-bg-primary h5"><i class="fa-solid fa-face-smile" style="font-size:30px;color:yellow;"></i> - Objetivo automatizar la creacion de páginas, y plataformas.</div>
    </div>
</div>
<!-- Hidden secciones -->
<div class="spk-cont" id="spk-cont" hidden>
    <div class="spk-clg border shadow bg-white">
        <div class="h4 my-3 mapfrm text-center">Paginas</div>
        <div class="mapfrm text-center border-top border-bottom border-dark p-3">
            <div class="btn-group-vertical">
                <?php
                $n = count($arnmbtns);
                for ($i = 0; $i < $n; $i++) {
                    echo '<a type="button" href="' . $arhrefbtns[$i] . '" class="btn btn-success">' . $arnmbtns[$i] . '</a>';
                }
                ?>
            </div>
        </div>
        <div class="my-3 mapfrm text-center">
            <button class="btn btn-primary" onclick="hideThis('spk-cont')">Cerrar</button>
        </div>
    </div>
</div>