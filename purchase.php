<?php 
$total = $_GET['total']; 
?> 
<!DOCTYPE html> 
<html> 
    <head> 
        <title>Confirmar Compra</title> 
        <link rel="stylesheet" href="style.css"> 
    </head> <body> <div class="purchase-container"> 
        <h2>Confirmar Compra</h2> 
        <h3> Total a pagar: $
            <?php echo $total; ?> 
        </h3> 
        <p> ¿Desea realizar la compra? </p> 
        <div class="purchase-buttons"> 
            <button onclick="confirmPurchase()"> Confirmar Compra </button> 
            <button onclick="cancelPurchase()"> Cancelar </button> 
        </div> 
    </div> 
    <script> function confirmPurchase(){ 
    alert("Compra realizada correctamente"); 
    window.location.href = "index.php"; } 
    function cancelPurchase(){ 
    alert("Compra cancelada"); 
    window.location.href = "index.php"; 
    } 
    </script> 
    </body> 
    </html>