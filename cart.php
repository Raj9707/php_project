<?php
session_start();
// Database connection will be added later
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart - Hamro Tarkari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .cart-item {
            background: white;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            border-left: 5px solid #28a745;
        }
        .empty-cart {
            text-align: center;
            padding: 50px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <!-- Simple Header -->
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="index.php">🛒 Your Cart</a>
            <a href="index.php" class="btn btn-light btn-sm">Continue Shopping</a>
        </div>
    </nav>
    
    <div class="container mt-4">
        <!-- Cart Title -->
        <h2 class="mb-4">Shopping Cart</h2>
        
        <!-- Cart Items Container -->
        <div id="cart-items">
            <!-- Items will be added here by JavaScript -->
        </div>
        
        <!-- Cart Summary -->
        <div class="card mt-3">
            <div class="card-body">
                <h5>Order Summary</h5>
                <table class="table">
                    <tr>
                        <td>Subtotal:</td>
                        <td class="text-end">Rs. <span id="subtotal">0</span></td>
                    </tr>
                    <tr>
                        <td>Delivery:</td>
                        <td class="text-end">Rs. <span id="delivery">50</span></td>
                    </tr>
                    <tr class="table-success">
                        <td><strong>Total:</strong></td>
                        <td class="text-end"><strong>Rs. <span id="total">50</span></strong></td>
                    </tr>
                </table>
                
                <button class="btn btn-success w-100 btn-lg" id="checkout-btn">
                    Proceed to Checkout
                </button>
                
            </div>
        </div>
        
        <!-- Continue Shopping -->
        <div class="text-center mt-3">
            <a href="products.php" class="btn btn-outline-success">Add More Items</a>
        </div>
    </div>
    
    <!-- Simple JavaScript -->
    <script>
        // Cart helpers
        function getCart() {
            return JSON.parse(localStorage.getItem('cart')) || [];
        }

        function saveCart(cart) {
            localStorage.setItem('cart', JSON.stringify(cart));
        }

        function updateCartCount() {
            const cart = getCart();
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            document.querySelectorAll('.cart-count, .cart-badge').forEach(el => {
                el.textContent = totalItems;
            });
        }

        function displayCart() {
            const cart = getCart();
            const container = document.getElementById('cart-items');

            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="empty-cart">
                        <h4>🛒 Your cart is empty</h4>
                        <p>Add some vegetables to your cart!</p>
                        <a href="products.php" class="btn btn-success">Browse Products</a>
                    </div>
                `;
                document.getElementById('subtotal').textContent = 0;
                document.getElementById('total').textContent = 50;
                updateCartCount();
                return;
            }

            let html = '';
            let subtotal = 0;

            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                subtotal += itemTotal;
                html += `
                    <div class="cart-item">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <h5>${item.name}</h5>
                                <p class="text-success mb-1">Rs. ${item.price}/kg</p>
                                <small class="text-muted">Item total: Rs. ${itemTotal}</small>
                            </div>
                            <div class="col-3">
                                <div class="input-group">
                                    <button class="btn btn-outline-secondary btn-sm" onclick="updateQuantity(${item.id}, -1)">-</button>
                                    <input type="text" class="form-control form-control-sm text-center" value="${item.quantity}" readonly>
                                    <button class="btn btn-outline-secondary btn-sm" onclick="updateQuantity(${item.id}, 1)">+</button>
                                </div>
                            </div>
                            <div class="col-3 text-end">
                                <button class="btn btn-danger btn-sm" onclick="removeItem(${item.id})">Remove</button>
                            </div>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
            document.getElementById('subtotal').textContent = subtotal;
            document.getElementById('total').textContent = subtotal + 50;
            updateCartCount();
        }

        function updateQuantity(id, change) {
            const cart = getCart();
            const item = cart.find(i => i.id === id);
            if (item) {
                item.quantity += change;
                if (item.quantity < 1) {
                    removeItem(id);
                    return;
                }
                saveCart(cart);
                displayCart();
            }
        }

        function removeItem(id) {
            const cart = getCart().filter(item => item.id !== id);
            saveCart(cart);
            displayCart();
        }

        document.getElementById('checkout-btn').addEventListener('click', function() {
            /*
            const cart = getCart();
            if (cart.length === 0) {
                alert('Your cart is empty!');
                return;
            }
            const total = document.getElementById('total').textContent;
            alert(`Order placed successfully!\nTotal: Rs. ${total}\n\n(In a real app, this would save the order.)`);
            saveCart([]);
            displayCart();
        });
        */
            const cart = getCart();
            if (cart.length === 0) {
                alert('Your cart is empty!');
                return;
            }
            // Redirect to checkout page
            window.location.href = 'checkout.php';
        }); 
        // Initialize
        displayCart();
    </script><br><br>
</body>
</html>