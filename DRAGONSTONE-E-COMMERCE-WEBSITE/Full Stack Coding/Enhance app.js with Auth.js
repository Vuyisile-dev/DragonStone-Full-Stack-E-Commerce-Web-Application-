const loginModal = document.getElementById("login-modal");
const loginForm = document.getElementById("login-form");
const loginError = document.getElementById("login-error");

let currentUser = null;

function showLogin() {
    loginError.style.display = "none";
    loginModal.style.display = "block";
}

function hideLogin() {
    loginModal.style.display = "none";
}

async function login(username, password) {
    try {
        const res = await fetch(`${API_BASE}/auth/login`, {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({username, password}),
            credentials: 'include'
        });
        if (!res.ok) {
            const err = await res.json();
            throw new Error(err.error || "Login failed");
        }
        currentUser = await res.json();
        alert("Login successful. Welcome " + currentUser.user.display_name);
        updateNav();
        hideLogin();
    } catch (e) {
        loginError.textContent = e.message;
        loginError.style.display = "block";
    }
}

async function logout() {
    await fetch(`${API_BASE}/auth/logout`, {
        method: "POST",
        credentials: 'include'
    });
    currentUser = null;
    updateNav();
    alert("Logged out");
}

loginForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const formData = new FormData(loginForm);
    login(formData.get("username"), formData.get("password"));
});

document.getElementById("login-cancel").addEventListener("click", () => {
    hideLogin();
});

function updateNav() {
    const nav = document.querySelector("nav");
    nav.innerHTML = `
    <a href="#" id="home-link">Home</a>
    <a href="#" id="products-link">Products</a>
    <a href="#" id="cart-link">Cart (<span id="cart-count">0</span>)</a>
    ${currentUser ? `
      <span>Welcome, ${currentUser.user.display_name || currentUser.user.username}</span>
      ${currentUser.user.is_admin ? `<a href="#" id="admin-link">Admin</a>` : ""}
      <a href="#" id="logout-link">Logout</a>
    ` : `<a href="#" id="login-link">Login</a>`}
  `;
    document.getElementById("cart-count").textContent = cart.reduce((acc, i) => acc + i.quantity, 0);

    document.getElementById("products-link").addEventListener("click", (e) => { e.preventDefault(); showProducts(); });
    document.getElementById("cart-link").addEventListener("click", (e) => { e.preventDefault(); showCart(); });
    document.getElementById("home-link").addEventListener("click", (e) => { e.preventDefault(); showHome(); });

    if (currentUser) {
        document.getElementById("logout-link").addEventListener("click", (e) => {
            e.preventDefault();
            logout();
        });
        if (currentUser.user.is_admin) {
            document.getElementById("admin-link").addEventListener("click", (e) => {
                e.preventDefault();
                showAdminDashboard();
            });
        }
    } else {
        document.getElementById("login-link").addEventListener("click", (e) => {
            e.preventDefault();
            showLogin();
        });
    }
}

function showHome() {
    content.innerHTML = `
    <h1>Welcome to DragonStone</h1>
    <p>Shop sustainable, eco-friendly home products with us!</p>
  `;
}

updateNav();
showHome();
