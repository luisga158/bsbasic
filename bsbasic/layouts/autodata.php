<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js" integrity="sha512-+k1pnlgt4F1H8L7t3z95o3/KO+o78INEcXTbnoJQ/F2VqDVhWoaiVml/OEHv9HsVgxUaVW+IbiZPUJQfF/YxZw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<div class="container-fluid px-1">
    <div class="container-flex p-3 text-bg-secondary text-center">
        <h1><img src="https://img.icons8.com/?size=50&id=KZHjwwenS7oK&format=png&color=000000"> Ver Metadatos de Url </h1>
    </div>
</div>
<?php
if ($pagina == "urlmetadata") {    
    echo'
            <div class="container mt-3">
              <h2>Digite la url</h2>
              <form onsubmit="sendurl()">
                <div class="mb-3 mt-3">
                  <label for="url">Url o direccion Web:</label>
                  <input type="url" class="form-control" id="url" placeholder="Digite la url" name="url">
                </div>
                <button onclick="sendurl()" class="btn btn-primary">Ver metadatos</button>
              </form>
            </div>
    ';
} else if ($pagina == "metadata") {
    $urlcl = $_COOKIE['url'];
    console_log($urlcl);
    $ardt = getUrlData($urlcl);
    console_log($ardt);
    foreach ($ardt as $dat){
        console_log($dat);
        //echo $dat;
    }
    /*$ardtmt = $ardt[1];
    $ardtmtip = $ardt[2];*/
    echo '<div class="container-flex p-3 text-bg-secondary text-center">';
    $srt = array_slice($ardt,1);
    console_log($srt);
    echo '<hr>WTF;  <hr>' . var_dump($ardt);
    /*foreach ($ardtmtip as $dat){
        echo $dat;
    }*/
    echo '<hr>WTF;  <hr>' . json_encode($ardt);
    echo '</div>';
}
?>
<script>
    function sendurl(){
        $urlt = document.getElementById("url");
        document.cookie = "url=" + $urlt.value;
        alert($urlt.value);
        location.href = "metadata";
    }
</script>
