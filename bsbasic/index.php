<?php
if (!defined("RAIZ")) define("RAIZ", dirname(dirname(__FILE__)));    #Definimos la raíz del directorio
if (!defined("MINUTOS_EXPIRACION_SESION")) define("MINUTOS_EXPIRACION_SESION", 24 * 60);
# Punto clave para rutas
# Defino ruta de este proyecto para layouts y recursos
# Recursos y Layouts Globales
$layts = RAIZ . "/layouts/";
$rsrcs = "/recursos/";
# Nombre de las Variables usadas Globales
$rutalayouts = $layts;
$rutaresources = $rsrcs;
# Recursos y Layouts Locales
$laytslcl =  RAIZ . "/bsbasic/";
$lclrsrc = "/m/bsbasic/recursos/";
# Variables centrales - se definen por proyecto
include_once RAIZ . "/bsbasic/recursos/mfunctvar.php"; // Centralizando datos y variables incluidas listas 
# Si recibimos una página, se almacena en $pagina
$pagina = "inicio";
if (isset($_GET["pagina"])) {
    $pagina = $_GET["pagina"];
}
// Todas las listas blancas aqui
if ((!(in_array($pagina, $lista_pages))) && (!(in_array($pagina, $lista_php_page))) && (!(in_array($pagina, $lista_mtdata))) && (!(in_array($pagina, $lista_sesion)))) {
    $pagina = "inicio";
}
include_once $laytslcl . "/layouts/htmlhdcomun.php";
// Todas las listas blancas aqui
if (in_array($pagina, $lista_pages)){
    if (!(isset($_COOKIE['cookieagree']))){     // Si no dio entendido 
        if (!(isset($_COOKIE['visita']))){      // Si primera vez en el sitio
            include_once $layts . "body/cooky.php";     // Las cookies anteriores estan en la layout cooky.php
        } else {    
            echo "<script>document.cookie = 'cookieagree=true';</script>";  // si continua en el sitio
        }
    }
}
if (in_array($pagina, $lista_php_page)){
    include_once $laytslcl . "/layouts/autobd.php";     // manejo de bases de datos
} else if (in_array($pagina, $lista_mtdata)){
    include_once $laytslcl . "/layouts/autodata.php";   // manejo de metadatos u otros datos
} else if (in_array($pagina, $lista_sesion)){
    include_once $laytslcl . "/layouts/sesion.php";     // manejo de vistas de sesion
} else  {
    include_once $laytslcl . "/layouts/" . $pagina . ".php";
}
?>
</body>
</html>