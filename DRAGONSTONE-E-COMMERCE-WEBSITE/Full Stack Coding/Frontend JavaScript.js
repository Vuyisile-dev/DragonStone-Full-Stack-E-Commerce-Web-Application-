// (JavaScript)
const API_BASE = "https://yourdomain.com/api"; // Change to your actual API URL

const content = document.getElementById("content");
const cartCount = document.getElementById("cart-count");

let cart = JSON.parse(localStorage.getItem("cart")) || [];

function updateCartCount() {
    const totalCount = cart.reduce((acc, item) => acc + item.quantity, 0);
    cartCount.textContent = totalCount;
}

function saveCart() {
    localStorage.setItem("cart", JSON.stringify(cart));
    updateCartCount();
}

function fetchProducts() {
    fetch(`${API_BASE}/products`)
        .then((res) => res.json())
        .then(({ products }) => {
            content.innerHTML = `<h1>Products</h1>`;
            products.forEach((product) => {
                const div = document.createElement("div");
                div.className = "product";
                div.innerHTML = `
          <img src="${product.image || 'https://via.placeholder.com/150'}" alt="${product.title}" />
          <h2>${product.title}</h2>
          <p>${product.description}</p>
          <p>Price: R${product.price.toFixed(2)}</p>
          <p>Carbon footprint: ${product.carbon_kg} kg CO2</p>
          <button data-id="${product.product_id}">Add to Cart</button>
        `;
                div.querySelector("button").addEventListener("click", () => {
                    addToCart(product);
                });
                content.appendChild(div);
            });
        });
}

function addToCart(product) {
    const existing = cart.find((item) => item.product.product_id === product.product_id);
    if (existing) {
        existing.quantity++;
    } else {
        cart.push({ product, quantity: 1 });
    }
    saveCart();
    alert("Added to cart!");
}

function showCart() {
    content.innerHTML = "<h1>Shopping Cart</h1>";
    if (cart.length === 0) {
        content.innerHTML += "<p>Your cart is empty.</p>";
        return;
    }
    cart.forEach(({ product, quantity }, idx) => {
        const div = document.createElement("div");
        div.className = "cart-item";
        div.innerHTML = `
      <h2>${product.title}</h2>
      <p>Quantity: ${quantity}</p>
      <p>Price: R${(product.price * quantity).toFixed(2)}</p>
      <p>Carbon footprint: ${(product.carbon_kg * quantity).toFixed(2)} kg CO2</p>
      <button data-idx="${idx}">Remove</button>
    `;
        div.querySelector("button").addEventListener("click", () => {
            cart.splice(idx, 1);
            saveCart();
            showCart();
        });
        content.appendChild(div);
    });
    const totalPrice = cart.reduce((acc, i) => acc + i.product.price * i.quantity, 0);
    const totalCarbon = cart.reduce((acc, i) => acc + i.product.carbon_kg * i.quantity, 0);
    content.innerHTML += `<h3>Total Price: R${totalPrice.toFixed(2)}</h3>`;
    content.innerHTML += `<h3>Total Carbon Footprint: ${totalCarbon.toFixed(2)} kg CO2</h3>`;
    const checkoutBtn = document.createElement("button");
    checkoutBtn.textContent = "Checkout";
    checkoutBtn.addEventListener("click", showCheckout);
    content.appendChild(checkoutBtn);
}

function showCheckout() {
    if (cart.length === 0) {
        alert("Cart is empty!");
        return;
    }
    content.innerHTML = `
    <h1>Checkout</h1>
    <form id="checkout-form">
      <label>Shipping Address: <input type="text" name="shipping_address" required /></label><br/><br/>
      <button type="submit">Place Order</button>
    </form>
  `;

    const form = document.getElementById("checkout-form");
    form.addEventListener("submit", (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        const shipping_address = formData.get("shipping_address");

        const orderData = {
            items: cart.map(({ product, quantity }) => ({
                product_id: product.product_id,
                quantity,
                unit_price: product.price,
            })),
            shipping_address,
        };

        fetch(`${API_BASE}/orders`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-Encrypted-Yw-ID": "anonymous", // update with actual user id if auth implemented
            },
            body: JSON.stringify(orderData),
        })
            .then((res) => res.json())
            .then((data) => {
                alert("Order placed! Order ID: " + data.order_id);
                cart = [];
                saveCart();
                showProducts();
            })
            .catch(() => alert("Order failed."));
    });
}

function showProducts() {
    fetchProducts();
}

document.getElementById("products-link").addEventListener("click", (e) => {
    e.preventDefault();
    showProducts();
});
document.getElementById("cart-link").addEventListener("click", (e) => {
    e.preventDefault();
    showCart();
});

document.getElementById("home-link").addEventListener("click", (e) => {
    e.preventDefault();
    content.innerHTML = `
    <h1>Welcome to DragonStone</h1>
    <p>Shop sustainable, eco-friendly home products with us!</p>
  `;
});

updateCartCount();
content.innerHTML = `
  <h1>Welcome to DragonStone</h1>
  <p>Shop sustainable, eco-friendly home products with us!</p>
`;

