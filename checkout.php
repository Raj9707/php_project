<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="index.php">Checkout</a>
            <a href="cart.php" class="btn btn-light btn-sm">← Cart</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h3>Complete Your Order</h3>
        
        <!-- Simple Form -->
        <form method="POST" class="mt-4">
            <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
            <input type="tel" name="phone" class="form-control mb-2" placeholder="Phone" required>
            <textarea name="address" class="form-control mb-2" placeholder="Address" required></textarea>
            
            <!-- Order Items (will show here) -->
            <div id="cart-items" class="mb-3"></div>
            
            <div id="order-total" class="alert alert-success"></div>
            
            <button type="submit" name="place_order" class="btn btn-success w-100">
                Place Order
            </button>
        </form>
    </div>

    <script>
        // Get cart from localStorage
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const container = document.getElementById('cart-items');
        const totalDiv = document.getElementById('order-total');
        
        if(cart.length === 0) {
            container.innerHTML = '<p class="text-danger">Cart is empty!</p>';
            totalDiv.innerHTML = 'Total: Rs. 0';
        } else {
            let html = '<h5>Items:</h5>';
            let total = 0;
            
            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                html += `<p>${item.name} (${item.quantity}kg) - Rs. ${itemTotal}</p>`;
            });
            
            container.innerHTML = html;
            totalDiv.innerHTML = `<strong>Total: Rs. ${total + 50}</strong><br>
                                  <small>(Items: Rs. ${total} + Delivery: Rs. 50)</small>`;
        }
        
        // Clear cart after order
        <?php if(isset($_POST['place_order'])): ?>
        localStorage.setItem('cart', '[]');
        alert('Order placed! Cart cleared.');
        window.location.href = "index.php";
        <?php endif; ?>
    </script>
</body>
</html>