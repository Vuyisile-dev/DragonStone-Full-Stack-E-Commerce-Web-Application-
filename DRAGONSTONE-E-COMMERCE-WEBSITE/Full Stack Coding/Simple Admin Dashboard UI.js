function showAdminDashboard() {
    if (!currentUser || !currentUser.user.is_admin) {
        alert("Admin access required");
        return;
    }
    content.innerHTML = `<h1>Admin Dashboard</h1><button id="load-products">Manage Products</button><div id="admin-content"></div>`;

    document.getElementById("load-products").addEventListener("click", () => {
        loadAdminProducts();
    });
}

async function loadAdminProducts() {
    const adminContent = document.getElementById("admin-content");
    try {
        const res = await fetch(`${API_BASE}/admin/products`, { credentials: 'include' });
        if (!res.ok) throw new Error("Failed to load products");
        const data = await res.json();
        adminContent.innerHTML = `
      <h2>Products</h2>
      <button id="add-product">Add New Product</button>
      <div id="products-list"></div>
    `;
        const productsList = document.getElementById("products-list");

        data.products.forEach(product => {
            const div = document.createElement("div");
            div.innerHTML = `
        <b>${product.title}</b> - R${product.price.toFixed(2)}
        <button data-id="${product.product_id}" class="edit-btn">Edit</button>
        <button data-id="${product.product_id}" class="delete-btn">Delete</button>
      `;
            productsList.appendChild(div);
        });

        document.querySelectorAll(".delete-btn").forEach(btn => {
            btn.addEventListener("click", async () => {
                if (!confirm("Delete this product?")) return;
                const id = btn.dataset.id;
                const res = await fetch(`${API_BASE}/admin/products/${id}`, {
                    method: "DELETE",
                    credentials: 'include'
                });
                if (res.ok) {
                    alert("Deleted");
                    loadAdminProducts();
                } else alert("Delete failed");
            });
        });

        document.getElementById("add-product").addEventListener("click", () => {
            showProductForm();
        });

    } catch (e) {
        adminContent.textContent = e.message;
    }
}

function showProductForm(product = {}) {
    const adminContent = document.getElementById("admin-content");
    adminContent.innerHTML = `
    <h2>${product.product_id ? "Edit" : "Add"} Product</h2>
    <form id="product-form">
      <label>Title: <input type="text" name="title" value="${product.title || ''}" required></label><br/>
      <label>Description:<br/><textarea name="description" required>${product.description || ''}</textarea></label><br/>
      <label>Price: <input type="number" name="price" step="0.01" value="${product.price || ''}" required></label><br/>
      <label>Stock: <input type="number" name="stock" value="${product.stock || ''}" required></label><br/>
      <label>Category ID: <input type="number" name="category_id" value="${product.category_id || ''}" required></label><br/>
      <label>Carbon kg: <input type="number" name="carbon_kg" step="0.01" value="${product.carbon_kg || ''}" required></label><br/>
      <label>Image URL: <input type="text" name="image" value="${product.image || ''}"></label><br/>
      <button type="submit">${product.product_id ? "Update" : "Add"}</button>
      <button type="button" id="cancel-product">Cancel</button>
    </form>
  `;

    document.getElementById("cancel-product").addEventListener("click", () => {
        loadAdminProducts();
    });

    document.getElementById("product-form").addEventListener("submit", async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const productData = Object.fromEntries(fd.entries());
        productData.price = parseFloat(productData.price);
        productData.stock = parseInt(productData.stock);
        productData.category_id = parseInt(productData.category_id);
        productData.carbon_kg = parseFloat(productData.carbon_kg);

        try {
            let url = `${API_BASE}/admin/products`;
            let method = "POST";
            if (product.product_id) {
                url += `/${product.product_id}`;
                method = "PUT";
            }
            const res = await fetch(url, {
                method,
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(productData),
                credentials: 'include'
            });
            if (!res.ok) throw new Error("Failed to save");
            alert(`${product.product_id ? "Updated" : "Added"} successfully`);
            loadAdminProducts();
        } catch (err) {
            alert(err.message);
        }
    });
}

