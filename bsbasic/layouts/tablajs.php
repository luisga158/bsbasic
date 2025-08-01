<div class="container px-1 border text-center">
    <div class="h5">
        Tabla <?php if ((isset($_COOKIE['nmtbl'])) && ($_COOKIE['nmtbl'] != "")) {
            echo ' '.$_COOKIE['nmtbl'];
            } else {
                echo ' example';
            } ?>
    </div>
</div>
<div class="container px-1 text-center">
<table id="example" class="display" width="100%"></table>
</div>
<!--script src="./layouts/example.js"></script-->
<?php 
if ((isset($_COOKIE['nmtbl'])) && ($_COOKIE['nmtbl'] != "")) {
    echo '<script src="./'.$_COOKIE['nmtbl'].'.js"></script>;';
}   else {
        echo '<script src="./layouts/example.js"></script>;';
    }
?>