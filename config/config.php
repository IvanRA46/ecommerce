<?php 
define("CLIENT_ID", "AcjN0iEzNwkjcOl8EgiFgGBHcGnY9RGyRQ8-uup9Xw52BjciROpSOY2KVkxxy0cgT97i2UDQqLh7E0N2");
define("CURRENCY", "MXN");
define("KEY_TOKEN", "APR.wqc-4658");
define("MONEDA", "$");

session_start();

$num_cart = 0;
if(isset($_SESSION['carrito']['productos'])){
    $num_cart = count($_SESSION['carrito']['productos']);
}
?>