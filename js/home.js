// Simple product list for the homepage
const products = [
    {id: 1, name: "Organic Tomato", price: 50, image: "https://images.unsplash.com/photo-1592924357228-91a4daadcfea?auto=format&fit=crop&w=300&q=80"},
    {id: 2, name: "Organic Potato", price: 40, image: "https://images.unsplash.com/photo-1518977676601-b53f82aba655?auto=format&fit=crop&w=300&q=80"},
    {id: 3, name: "Organic Cauliflower", price: 60, image: "https://images.unsplash.com/photo-1592417817098-8fd3d9eb14a5?auto=format&fit=crop&w=300&q=80"},
    {id: 4, name: "Organic Spinach", price: 30, image: "https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=300&q=80"},
    {id: 5, name: "Organic Carrot", price: 55, image: "https://images.unsplash.com/photo-1598170845058-78131a90f4bf?auto=format&fit=crop&w=300&q=80"},
    {id: 6, name: "Organic Onion", price: 45, image: "https://images.unsplash.com/photo-1580201092675-a0a6a6cafbb1?auto=format&fit=crop&w=300&q=80"}
];

function displayProducts() {
    const productGrid = document.getElementById('product-grid');
    const cards = products.slice(0, 6).map(product => `
        <div class="col-md-4 col-lg-2 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="${product.image}" class="card-img-top" alt="${product.name}" height="150">
                <div class="card-body">
                    <h6 class="card-title mb-1">${product.name}</h6>
                    <p class="card-text text-success fw-bold mb-2">Rs. ${product.price}/kg</p>
                    <button class="btn btn-sm btn-success w-100 add-to-cart" data-id="${product.id}">
                        <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                </div>
            </div>
        </div>
    `);
    productGrid.innerHTML = cards.join('');

    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', () => addToCart(button.dataset.id));
    });
}

function getCart() {
    return JSON.parse(localStorage.getItem('cart')) || [];
}

function saveCart(cart) {
    localStorage.setItem('cart', JSON.stringify(cart));
}

function addToCart(productId) {
    const cart = getCart();
    const product = products.find(p => p.id == productId);
    const existing = cart.find(item => item.id == productId);

    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push({...product, quantity: 1});
    }

    saveCart(cart);
    updateCartCount();
    alert(`${product.name} added to cart!`);
}

function updateCartCount() {
    const totalItems = getCart().reduce((sum, item) => sum + item.quantity, 0);
    document.querySelectorAll('.cart-count').forEach(el => {
        el.textContent = totalItems;
    });
}

document.addEventListener('DOMContentLoaded', () => {
    displayProducts();
    updateCartCount();
});

