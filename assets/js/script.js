function addToCart(productId, quantity) {
    $.ajax({
        url: 'cart.php',
        type: 'POST',
        data: { add_to_cart: true, product_id: productId, quantity: quantity },
        success: function(response) {
            alert('Added to cart!');
        }
    });
}