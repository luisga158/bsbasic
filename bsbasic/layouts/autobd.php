<div class="container-fluid px-1">
    <div class="container-flex p-3 text-bg-secondary text-center">
        <h1><img src="https://img.icons8.com/?size=50&id=KZHjwwenS7oK&format=png&color=000000"> Al fin las bases de datos </h1>
    </div>
</div>
<?php
include RAIZ . $rsrcs ."php/class/Cobjdb.php";
if ($pagina == "showdbauto") {
    echo "<script>document.cookie = 'accion='</script>";
    echo "<script>document.cookie = 'mycount=0'</script>";
    echo "<script>document.cookie = 'nmtbl='</script>";
    echo '      <div class="container p-3 my-3 text-bg-dark">
                    <h5>Seleccione la base de datos a trabajar</h5>';
    $databasesel = "";
    $obj = new Cobjdb('', $database, $server, $db_user, $db_pass);
    $obj->showrCObjeto();
    echo '<br>
                    <input type="button" onclick="seltblsactionauto()" class="btn btn-success btn-sm" value=" Seleccionar ">
                </div>';
} else if ($pagina == "seltblactnauto") {
    if ($_COOKIE['dbSel'] != "") {
        $databasesel = $_COOKIE['dbSel'];
    } else {
        $databasesel = $database;
    }
    echo "<script>document.cookie = 'accion='</script>";
    echo "<script>document.cookie = 'mycount=0'</script>";
    echo "<script>document.cookie = 'nmtbl='</script>";
    echo '<div class="container p-3 my-3 text-bg-dark">';
    $obj = new Cobjdb("", $databasesel, $server, $db_user, $db_pass);
    echo $obj->seltblFrmselact("shwtblactnauto");
    echo '</div>';
} else if ($pagina == "shwtblactnauto") {
    if ((isset($_COOKIE['accion'])) && ($_COOKIE['accion'] != "")) {
        $action = $_COOKIE['accion'];
    } else if (isset($_GET['accion'])) {
        $action = $_GET['accion'];
    } else if (isset($_POST['accion'])) {
        $action = $_POST['accion'];
    }

    echo "<script>document.cookie = 'accion=" . $action . "'</script>";

    if ((isset($_COOKIE['nmtbl'])) && ($_COOKIE['nmtbl'] != "")) {
        $nmtbl = $_COOKIE['nmtbl'];
    } else if ((isset($_GET['nmtbl'])) || (isset($_POST['nmtbl'])) || (isset($_POST['listsel']))) {
        if (isset($_GET['nmtbl'])) {
            $nmtbl = $_GET['nmtbl'];
        } else if (isset($_POST['nmtbl'])) {
            $nmtbl = $_POST['nmtbl'];
        } else if (isset($_GET['listsel'])) {
            $sel = $_GET['listsel'];
            $nmtbl = $sel;
        } else if (isset($_POST['listsel'])) {
            $sel = $_POST['listsel'];
            $nmtbl = $sel;
        }
    }
    console_log($action.' - '.$nmtbl.' - '.$_COOKIE['dbSel']);
    echo "<script>document.cookie = 'nmtbl=" . $nmtbl . "'</script>";
    echo "<script>document.cookie = 'mycount=0'</script>";
    if (($action == 'shwtbl') || ($action == 'wrttblcsv') || ($action == 'wrttbljs') || ($action == 'wrtbljstolib') || ($action == 'slideregs') || ($action == 'tablatrib') || ($action == 'editregtabla')) {
        if ($action == 'seldb') {
            $obj = new Cobjdb('', $database, $server, $db_user, $db_pass);
            echo '<div class="container p-3 my-3 text-bg-dark">';
            $obj->showrCObjeto();
            echo '</div>';
        }
        if ($action == 'shwtbl') {
            if ($_COOKIE['dbSel'] != "") {
                $database = $_COOKIE['dbSel'];
            } else {
                $databasesel = $database;
            }
            $obj = new Cobjdb($nmtbl, $database, $server, $db_user, $db_pass);
            echo '<div class="container px-1 border text-center">';
            $obj->showrCObjeto();
            echo "<script>let table = new DataTable('#myTable');</script>";
            echo '</div>';
        }
        if ($action == 'tablatrib') {
            if ($_COOKIE['dbSel'] != "") {
                $database = $_COOKIE['dbSel'];
            } else {
                $databasesel = $database;
            }
            $obj = new Cobjdb($nmtbl, $database, $server, $db_user, $db_pass);
            $obj->console_log('nametable: ' . $nmtbl);
            echo '<div class="container p-3 my-3 text-bg-dark">';
            $obj->drawtblinfo();
            echo '</div>';
        }
        if ($action == 'wrttblcsv') {
            if ($_COOKIE['dbSel'] != ''){$database = $_COOKIE['dbSel'];}
            $obj = new Cobjdb($nmtbl, $database, $server, $db_user, $db_pass);
            $obj->wrttblcsv($nmtbl, RAIZ . "/bsbasic/" . $nmtbl);
            echo "<script>alert('Archivo " . $nmtbl . " CSV generado.');</script>";
            echo "<script>location.href = './inicio';</script>";
        }
        if ($action == 'editregtabla') {
            if ($_COOKIE['dbSel'] != "") {
                $database = $_COOKIE['dbSel'];
            } else {
                $databasesel = $database;
            }
            $obj = new Cobjdb($nmtbl, $database, $server, $db_user, $db_pass);
            echo '<div class="container p-3 my-3 divscrl">';
            $obj->showregtablacrud();
            echo '</div>';
        }
        if ($action == 'wrttbljs') {
            if ($_COOKIE['dbSel'] != ''){$database = $_COOKIE['dbSel'];}
            $obj = new Cobjdb($nmtbl, $database, $server, $db_user, $db_pass);
            $obj->wrttbljs($nmtbl, RAIZ . "/bsbasic/" . $nmtbl);
            echo "<script>alert('Archivo " . $nmtbl . " JS generado.');</script>";
            echo "<script>location.href = './inicio';</script>";
        }        
        if ($action == 'wrtbljstolib') {
            if ($_COOKIE['dbSel'] != ''){$database = $_COOKIE['dbSel'];}
            $obj = new Cobjdb($nmtbl, $database, $server, $db_user, $db_pass);
            $obj->wrttbljstolib($nmtbl, RAIZ . "/bsbasic/" . $nmtbl);
            //$obj->wrttbljstolib($nmtbl, RAIZ . "/bsbasic/layouts/example");
            echo "<script>alert('Archivo " . $nmtbl . " JS generado.');</script>";
            echo "<script>location.href = './inicio';</script>";
        }
        /* Cambiamos el valor de my count en caso de POST atras y next */
        if ($action == 'slideregs') {
            # guardamos las cookies necesarias para              
            echo "<script>document.cookie = 'accion=slideregs'</script>";
            //echo "<script>console.log('Que pasara = mycount: ".$mycount."')</script>";
            #Inicia y Recoge $mycount si la hay.
            $mycount = 0;
            if (isset($_COOKIE['mycount'])) {
                $mycount = $_COOKIE['mycount'];
            }
            # graba cookie con vr mycount
            echo "<script>document.cookie = 'mycount=" . $mycount . "'</script>";
            # muestra en consola mycount
            echo "<script>console.log('Cookie mycount = vr: " . $mycount . "')</script>";
            if ($_COOKIE['dbSel'] != "") {
                $databasesel = $_COOKIE['dbSel'];
            } else {
                $databasesel = $database;
            }
            echo "<script>console.log('Cookie nmtbl = vr: " . $nmtbl . "')</script>";
            $obj = new Cobjdb($nmtbl, $databasesel, $server, $db_user, $db_pass);
            echo '<div class="container p-3 my-3 text-bg-dark">';
            //$obj->drawFormseeksld($mycount,'');
            $obj->drawFormseeksldJS($mycount, 'shwtblactnauto');
            //console_log($database.' - '.$nmtbl.' - '.$mycount);
            echo '</div>';
            echo "<script>
                var nextBtn = document.getElementById('next');
                var backBtn = document.getElementById('atras');
                var capaSldr = document.getElementById('capaphp');
            </script>";
        } /* Accion que muestra los registros de la tabla en un form */
    } else {
        echo "<script>location.href = './showdbauto';</script>";
    }
}
?>