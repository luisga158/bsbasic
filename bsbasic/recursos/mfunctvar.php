<?php
$bstrapicon = "https://getbootstrap.com/docs/5.0/assets/img/favicons/favicon-16x16.png";
$iconPg = $bstrapicon;
$ttlPg = "Usando BS-5 from w3school";
$server="localhost";
$db_user = "root";
$db_pass = "";
$database = "lnk";
$lista_pages = array("tablajs","tabla","vistas","lnk","urlmetadata","showdbauto","inicio","referencia","primera");
$lista_name_pages_to_menu = array("Tabla Lib JS","Tabla Lib","Vistas","Listado de Links","Ver metadatos de url","Bases de datos","Panel Principal","Referencia","Primeras pruebas");
$lista_php_page = array("showdbauto","seltblactnauto","shwtblactnauto");
$lista_mtdata = array("urlmetadata","metadata");
/* Variables para vistas de sesion - $Pghref destino de login */
$Pghref = "lnk";
$lista_sesion = array("login","register","forgot-password","registerfull");
/* Funcion para menus al agregar pagina - requiere dos arrays */
/* $lista_pages y $lista_name_pages_to_menu */
function menubsizqpg($arpages,$arnamepages){
    //$rtrn = '';
    $n = count($arpages);
    for ($i = 0; $i<$n; $i++){
        echo '<li><a class="dropdown-item" href="'.$arpages[$i].'">'.$arnamepages[$i].'</a></li>';
    }
    //return $rtrn;
}

/* Funcion especifica para poner el favicon y ttl en la tabla recursos */
/* No hace todo de una - se para con el tiempo */
function updateicottl(){
    include RAIZ . "/m/recursos/php/class/Cobjdb.php";
    $server="localhost";
    $db_user = "root";
    $db_pass = "";
    $database = "lnk";
    $tbl = 'recursos';
    $objrecursos = new Cobjdb($tbl, $database, $server, $db_user, $db_pass);
    for ($j = 70; $j < $objrecursos->getNumfilas(); $j++) {
    /*for ($j = 29; $j < 50; $j++) {*/
        /* Toma  los datos de la fila actual */
        $ardata = $objrecursos->getrowdata($j, 'id');
        /* Para los datos a agregar */
        $pgttl = page_title($ardata[2]);
        $pgicon = get_favicon($ardata[2]);
        //$rest = substr($pgicon, -4, 1); 
        if ((substr($pgicon, -3, 1) == '.') || (substr($pgicon, -4, 1) != '.') || (substr($pgicon, -1, 1) == '/')){
            $pgicon = '';
        }
        $arupdate = array($pgicon,$pgttl);
        $arnmcols = array('FavIcon','TtlPage');
        /* Agregando datos */
        console_log($pgttl.'  ttl - icon '.$pgicon);
        $objrecursos->updateConId($tbl,$arnmcols,$arupdate,$ardata[0]);
        /*$objrecursos->setCampo($tbl,$ardata[0],'FavIcon',$pgicon);
        $objrecursos->setCampo($tbl,$ardata[0],'TtlPage',$pgttl);*/
    }
}
/* Vistas con funciones */
/* Funcion que escribe los botones con un formato bs*/
/*  Para $col = 10 es multicolor 
    $col de 0 a 9 uniforme
*/
function loadresoursesvar($tbl, $lblid, $col)
{
    include RAIZ . "/recursos/php/class/Cobjdb.php";
    $server="localhost";
    $db_user = "root";
    $db_pass = "";
    $database = "lnk";
    $objrecursos = new Cobjdb($tbl, $database, $server, $db_user, $db_pass);
    $i = 0;
    /* Para los colores de botones varados */
    $arcolors = ['', 'btn-primary', 'btn-success', 'btn-info', 'btn-warning', 'btn-danger', 'btn-secondary', 'btn-light', 'btn-dark'];
    for ($j = 1; $j < $objrecursos->getNumfilas()+1; $j++) {
        /* Para los colores de botones varados */
        if ($col == 10) {
            $i++;
            if ($i == 9) {
                $i = 1;
            }
        } else {
            $i = $col;
        }
        $ardata = $objrecursos->getrowdata($j, $lblid);
        $iconsi = $ardata[13];
        if ($iconsi == ""){
            $iconsi = 'https://i.imgur.com/rWTPT9z.png';
        }
        echo '<a class="btn btn-block ' . $arcolors[$i] . '" href="' . $ardata[2] . '" target="_blank"> - '.$j.' -
        <img src="' . $iconsi . '" style="width:2rem">' . $ardata[1] . '</a>';
    }
}
/* Para modal por ahora */
function modalbtnsmn(){
    echo'<div></div>';
}

// funcion para depurar en PHP
function console_log( $data ){
    echo '<script>';
    //echo 'console.log('. ( $data ) .')';
    echo 'console.log('. json_encode( $data ) .')';
    echo '</script>';
}

// viendo metadatos por url 2
// auxiliar o magistral getUrlContents
function getUrlContents($url, $maximumRedirections = null, $currentRedirection = 0)
{
    $result = false;    
    $contents = @file_get_contents($url);    
    // Check if we need to go somewhere else    
    if (isset($contents) && is_string($contents))    {
        preg_match_all('/<[\s]*meta[\s]*http-equiv="?REFRESH"?' . '[\s]*content="?[0-9]*;[\s]*URL[\s]*=[\s]*([^>"]*)"?' . '[\s]*[\/]?[\s]*>/si', $contents, $match);        
        if (isset($match) && is_array($match) && count($match) == 2 && count($match[1]) == 1)
        {
            if (!isset($maximumRedirections) || $currentRedirection < $maximumRedirections)
            {
                return getUrlContents($match[1][0], $maximumRedirections, ++$currentRedirection);
            }            
            $result = false;
        } else {
            $result = $contents;
        }
    }    
    return $contents;
}
// metadatos viendo
function getUrlData($url)
{
    $result = false;    
    $contents = getUrlContents($url);
    if (isset($contents) && is_string($contents))
    {
        $title = null;
        $metaTags = null;        
        $metaTagsitmpro = null;
        preg_match('/<title>([^>]*)<\/title>/si', $contents, $match );
        if (isset($match) && is_array($match) && count($match) > 0){
            $title = strip_tags($match[1]);
        }        
        preg_match_all('/<[\s]*meta[\s]*name="?' . '([^>"]*)"?[\s]*' . 'content="?([^>"]*)"?[\s]*[\/]?[\s]*>/si', $contents, $match);        
        if (isset($match) && is_array($match) && count($match) == 3){
            $originals = $match[0];
            $names = $match[1];
            $values = $match[2];
            if (count($originals) == count($names) && count($names) == count($values)){
                $metaTags = array();                
                for ($i=0, $limiti=count($names); $i < $limiti; $i++){
                    $metaTags[$names[$i]] = array (
                        'html' => htmlentities($originals[$i]),
                        'value' => $values[$i]
                    );
                }
            }
        }
        preg_match_all('/<[\s]*meta[\s]*itemprop="?' . '([^>"]*)"?[\s]*' . 'content="?([^>"]*)"?[\s]*[\/]?[\s]*>/si', $contents, $match);        
        if (isset($match) && is_array($match) && count($match) == 3){
            $originals = $match[0];
            $names = $match[1];
            $values = $match[2];
            if (count($originals) == count($names) && count($names) == count($values)){
                $metaTagsitmpro = array();                
                for ($i=0, $limiti=count($names); $i < $limiti; $i++){
                    $metaTagsitmpro[$names[$i]] = array (
                        'html' => htmlentities($originals[$i]),
                        'value' => $values[$i]
                    );
                }
            }
        }
        $result = array (
            'title' => $title,
            'metaTags' => $metaTags,
            'metaTagsitmpro' => $metaTagsitmpro
        );
    }
    return $result;
}

function page_title($url) {
    $fp = file_get_contents($url);
    if (!$fp) 
        return null;

    $res = preg_match("/<title>(.*)<\/title>/siU", $fp, $title_matches);
    if (!$res) 
        return null; 

    // Clean up title: remove EOL's and excessive whitespace.
    $title = preg_replace('/\s+/', ' ', $title_matches[1]);
    $title = trim($title);
    return $title;
}

function get_favicon($url) {
    # make the URL simpler
    $elems = parse_url($url);

    $url = $elems['scheme'] . '://' . $elems['host'];

    if(@file_get_contents($url, false, NULL, 0, 1)) { //Check the first byte to see if the URL exists
        $output = file_get_contents($url);
        $regex_pattern = "/rel=\"(shortcut )?icon\" (?:href=[\'\"]([^\'\"]+)[\'\"])?/";
        preg_match_all($regex_pattern, $output, $matches);
        if(isset($matches[2][0])) {
            $favicon = $matches[2][0];
            # check if absolute url or relative path
            $favicon_elems = parse_url($favicon);
            # if relative
            if(!isset($favicon_elems['host'])) {
                if(substr($favicon, 0, 1) == '/') $favicon = substr($favicon, 1);
                $favicon = "$url/$favicon";
            }
            return $favicon;
        }
        $favicon = "$url/favicon.ico";
        if(@file_get_contents($favicon, false, NULL, 0, 1)) {  //Check the first byte to see if favicon.ico exists
            return $favicon;
        }
        $favicon = "$url/favicon.png";
        if(@file_get_contents($favicon, false, NULL, 0, 1)) {  //Check the first byte to see if favicon.png exists
            return $favicon;
        }

    }
    return false;
}
// Cokies functions
function showcookiesvar(){
    console_log($_COOKIE);
}
?>