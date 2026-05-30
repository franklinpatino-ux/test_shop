$(document).ready(function(){

    $('.add-to-cart').on('click', function(){
        var productId = $(this).data('id');

        $.ajax({
            url: 'add_to_cart.php',
            method: 'POST',
            data: { id: productId },
            success: function(response){
                alert("Producto añadido a la cesta");
            }
        });

    });

});