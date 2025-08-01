<!-- Usando microlayouts comunes  -->
<?php
include_once $layts . "headhtml/hdopenttlicon.php";
include_once $layts . "headhtml/hdbswes.php";
include_once $layts . "headhtml/hdjqyjqeas.php";
include_once $layts . "headhtml/hdcdntablas.php";
echo '<link href="' . $lclrsrc . 'bsbasic.css" rel="stylesheet">';
echo '<script src="' . $lclrsrc . 'bsbasics.js"></script>';
?>
</head>
<body style="margin-top: 4rem;">
    <!-- bootstrap -->
    <!-- nav class="navbar navbar-light bg-dark fixed-top"  requiere text-white para titulo -->
    <nav class="navbar navbar-light bg-primary fixed-top">
        <div class="container-fluid">
            <a class="text-white" data-bs-toggle="dropdown" data-bs-target="mnizq" href="#">
            <img src="https://img.icons8.com/?size=40&id=68555&format=png&color=000000">
            <!-- Otras opciones para este icono -->
            <!--img src="https://img.icons8.com/?size=30&id=ZmsyfshyA9PA&format=png&color=000000"-->
            <!--img src="https://img.icons8.com/?size=30&id=YOrgWKvUdGE3&format=png&color=000000"-->
            </a>
            <ul class="dropdown-menu" id="mnizq">
                <?php
                    menubsizqpg($lista_pages,$lista_name_pages_to_menu);
                ?>
            </ul>
            <a class="navbar-brand" href="inicio">
            <img src="https://i.imgur.com/Ik1TAEA.png" alt="" class="d-inline-block align-text-top" width="auto" style="height:1.8rem">
                My App 2025
            </a>
            <a class="text-white" onclick=toglemnizq() id="mnder">
                <!-- Icons8 no bootstrap -->
                <!-- El que sigue lo monte yo -->
                <img src="https://img.icons8.com/?size=30&id=XyoZ7BcPG8h2&format=png&color=FFFFFF">
                <!-- Otras opciones para este icono -->
                <!--img src="https://img.icons8.com/?size=30&id=364&format=png&color=FFFFFF"-->
                <!--img src="https://img.icons8.com/?size=30&id=maX5E3MY7MuN&format=png&color=000000"-->
                <!--img src="https://img.icons8.com/?size=30&id=9028&format=png&color=000000"-->
                <!--img src="https://img.icons8.com/?size=30&id=3473&format=png&color=000000"-->
                <!-- bootstrap fa -->
                <!-- i class="fa-solid fa-gear"></i-->
            </a>
            <!-- Este bloque se externo inicialmente por ubicacion aunque es parte de la navbar y llamado con bs metodo -->
            <div id="mnblock" class="bg-white p-3 my-3" hidden>
                <div type="button" title="Cambiar Tema" data-bs-toggle="tooltip" data-placement="left" id="changtema" onmouseover="mouseOverlclder('changtema')" onmouseout="mouseOutlclder('changtema')" onclick="changetema()" style="color: black; background-color: white;">
                    <img src="https://img.icons8.com/?size=20&id=8141&format=png&color=000000"> - Cambiar Tema
                </div>
            </div>
        </div>
    </nav>
