<?php
session_start();
// Database connection will be added later
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Hamro Tarkari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding-top: 70px;
            background-color: #f8f9fa;
        }
        .category-btn {
            margin: 5px;
            padding: 8px 15px;
        }
        .product-card {
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        .product-card:hover {
            transform: scale(1.03);
        }
        .cart-badge {
            font-size: 0.7rem;
            padding: 3px 7px;
        }
    </style>
</head>
<body>
    <!-- Simple Navigation -->
    <nav class="navbar navbar-dark bg-success fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">🍅 Hamro Tarkari</a>
            <div>
                <a href="cart.php" class="btn btn-light btn-sm">
                    Cart <span class="badge bg-danger cart-badge cart-count">0</span>
                </a>
                <a href="login.php" class="btn btn-outline-light btn-sm ms-2">Login</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <!-- Page Title -->
        <h2 class="mb-4 text-success">Our Organic Vegetables</h2>
        
        <!-- 7 Category Buttons -->
        <div class="mb-4">
            <h5>Categories:</h5>
            <div class="d-flex flex-wrap">
                <button class="btn btn-outline-success category-btn" data-category="all">All Vegetables</button>
                <button class="btn btn-outline-success category-btn" data-category="leafy">Leafy Greens</button>
                <button class="btn btn-outline-success category-btn" data-category="roots">Root Vegetables</button>
                <button class="btn btn-outline-success category-btn" data-category="fruits">Fruit Vegetables</button>
                <button class="btn btn-outline-success category-btn" data-category="pods">Pod Vegetables</button>
                <button class="btn btn-outline-success category-btn" data-category="bulbs">Bulb Vegetables</button>
                <button class="btn btn-outline-success category-btn" data-category="herbs">Fresh Herbs</button>
            </div>
        </div>

        <!-- Simple Search -->
        <div class="mb-4">
            <input type="text" id="searchBox" class="form-control" placeholder="Search vegetables...">
        </div>

        <!-- Products Grid -->
        <div class="row" id="productsContainer">
            <!-- Products will be added here by JavaScript -->
        </div>
    </div>

    <!-- Simple Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">© 2024 Hamro Tarkari | Fresh Organic Vegetables</p>
        </div>
    </footer>

    <!-- JavaScript (Simple) -->
    <script>
        // Simple Product Data with 7 Categories
        const vegetables = [
            // Leafy Greens (Category 1)
            { id: 1, name: "Spinach", price: 30, category: "leafy", image: "https://images.unsplash.com/photo-1576045057995-568f588f82fb?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            { id: 2, name: "Lettuce", price: 25, category: "leafy", image: "https://images.unsplash.com/photo-1540420773420-3366772f4999?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            { id: 3, name: "Cabbage", price: 35, category: "leafy", image: "https://images.unsplash.com/photo-1568702846914-96b305d2aaeb?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            
            // Root Vegetables (Category 2)
            { id: 4, name: "Potato", price: 40, category: "roots", image: "https://images.unsplash.com/photo-1518977676601-b53f82aba655?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            { id: 5, name: "Carrot", price: 55, category: "roots", image: "https://images.unsplash.com/photo-1598170845058-78131a90f4bf?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            { id: 6, name: "Radish", price: 40, category: "roots", image: "https://images.unsplash.com/photo-1592841200221-7ef5c955b0d4?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            
            // Fruit Vegetables (Category 3)
            { id: 7, name: "Tomato", price: 50, category: "fruits", image: "https://images.unsplash.com/photo-1592924357228-91a4daadcfea?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            { id: 8, name: "Cucumber", price: 45, category: "fruits", image: "https://images.unsplash.com/photo-1580201092675-a0a6a6cafbb1?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            { id: 9, name: "Bell Pepper", price: 90, category: "fruits", image: "https://images.unsplash.com/photo-1563565375-f3fdfdbefa9a?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            
            // Pod Vegetables (Category 4)
            { id: 10, name: "Green Beans", price: 65, category: "pods", image: "https://images.unsplash.com/photo-1592841200221-7ef5c955b0d4?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            { id: 11, name: "Peas", price: 75, category: "pods", image: "https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            
            // Bulb Vegetables (Category 5)
            { id: 12, name: "Onion", price: 45, category: "bulbs", image: "https://images.unsplash.com/photo-1580201092675-a0a6a6cafbb1?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            { id: 13, name: "Garlic", price: 80, category: "bulbs", image: "https://images.unsplash.com/photo-1587049633312-d628ae50a8ae?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            
            // Fresh Herbs (Category 6)
            { id: 14, name: "Coriander", price: 25, category: "herbs", image: "https://images.unsplash.com/photo-1576045057995-568f588f82fb?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            { id: 15, name: "Mint", price: 30, category: "herbs", image: "https://images.unsplash.com/photo-1599599810769-bcde5a160d32?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            
            // Add more for 7th category - Seasonal Vegetables
            { id: 16, name: "Cauliflower", price: 60, category: "leafy", image: "https://images.unsplash.com/photo-1592417817098-8fd3d9eb14a5?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            { id: 17, name: "Broccoli", price: 65, category: "leafy", image: "https://images.unsplash.com/photo-1459411621453-7b03977f4bfc?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            { id: 18, name: "Eggplant", price: 55, category: "fruits", image: "https://images.unsplash.com/photo-1591085686350-798c0f9faa7f?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            { id: 19, name: "Pumpkin", price: 55, category: "fruits", image: "https://images.unsplash.com/photo-1563565375-f3fdfdbefa9a?ixlib=rb-4.0.3&w=300&h=200&fit=crop" },
            { id: 20, name: "Sweet Potato", price: 70, category: "roots", image: "https://images.unsplash.com/photo-1518977676601-b53f82aba655?ixlib=rb-4.0.3&w=300&h=200&fit=crop" }
        ];

        // Function to display products
        function showProducts(filteredVegetables) {
            const container = document.getElementById('productsContainer');
            container.innerHTML = '';
            
            if (filteredVegetables.length === 0) {
                container.innerHTML = '<div class="col-12 text-center py-5"><h5>No vegetables found</h5></div>';
                return;
            }
            
            filteredVegetables.forEach(veg => {
                const col = document.createElement('div');
                col.className = 'col-md-3 col-sm-6';
                col.innerHTML = `
                    <div class="card product-card">
                        <img src="${veg.image}" class="card-img-top" alt="${veg.name}" style="height: 150px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="card-title">${veg.name}</h6>
                            <p class="card-text text-success fw-bold">Rs. ${veg.price}/kg</p>
                            <p class="card-text small text-muted">Category: ${veg.category}</p>
                            <button class="btn btn-sm btn-success add-to-cart"
                                data-id="${veg.id}"
                                data-name="${veg.name}"
                                data-price="${veg.price}"
                                data-image="${veg.image}">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                `;
                container.appendChild(col);
            });
            
            // Add click events to Add to Cart buttons
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const vegetable = {
                        id: parseInt(this.dataset.id),
                        name: this.dataset.name,
                        price: Number(this.dataset.price),
                        image: this.dataset.image
                    };
                    addToCart(vegetable);
                });
            });
        }

        // Cart helpers (localStorage)
        function getCart() {
            return JSON.parse(localStorage.getItem('cart')) || [];
        }

        function saveCart(cart) {
            localStorage.setItem('cart', JSON.stringify(cart));
        }

        function updateCartCount() {
            const cart = getCart();
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            document.querySelectorAll('.cart-badge, .cart-count').forEach(el => {
                el.textContent = totalItems;
            });
        }

        function addToCart(vegetable) {
            const cart = getCart();
            const existing = cart.find(item => item.id === vegetable.id);
            if (existing) {
                existing.quantity += 1;
            } else {
                cart.push({
                    id: vegetable.id,
                    name: vegetable.name,
                    price: vegetable.price,
                    image: vegetable.image,
                    quantity: 1
                });
            }
            saveCart(cart);
            updateCartCount();
            alert(`✅ ${vegetable.name} added to cart!`);
        }

        // Function to filter by category
        function filterByCategory(category) {
            if (category === 'all') {
                showProducts(vegetables);
            } else {
                const filtered = vegetables.filter(veg => veg.category === category);
                showProducts(filtered);
            }
            
            // Update active button
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-success');
            });
            event.target.classList.remove('btn-outline-success');
            event.target.classList.add('btn-success');
        }

        // Function to search vegetables
        function searchVegetables(searchTerm) {
            if (!searchTerm) {
                showProducts(vegetables);
                return;
            }
            
            const filtered = vegetables.filter(veg => 
                veg.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
                veg.category.toLowerCase().includes(searchTerm.toLowerCase())
            );
            showProducts(filtered);
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Show all products initially
            showProducts(vegetables);
            
            // Set up cart
            updateCartCount();
            
            // Add click events to category buttons
            document.querySelectorAll('.category-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const category = this.getAttribute('data-category');
                    filterByCategory(category);
                });
            });
            
            // Make "All Vegetables" button active by default
            document.querySelector('[data-category="all"]').classList.remove('btn-outline-success');
            document.querySelector('[data-category="all"]').classList.add('btn-success');
            
            // Add search functionality
            document.getElementById('searchBox').addEventListener('input', function() {
                searchVegetables(this.value);
            });
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>