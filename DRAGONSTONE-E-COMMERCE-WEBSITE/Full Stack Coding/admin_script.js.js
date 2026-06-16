const products = [
    {id:1,title:'Bamboo Utensil Set', price:129.99},
    {id:2,title:'Beeswax Wrap', price:69.50}
];
function show(id){ document.querySelectorAll('.admin-pane').forEach(p=>p.classList.add('d-none')); document.getElementById(id).classList.remove('d-none'); }
function populateProducts(){
    const tbody = document.querySelector('#productTable tbody'); tbody.innerHTML='';
    products.forEach(p=> {
        const tr = document.createElement('tr');
        tr.innerHTML=`<td>${p.id}</td><td>${p.title}</td><td>R ${p.price.toFixed(2)}</td>
      <td><button class="btn btn-sm btn-warning">Edit</button> <button class="btn btn-sm btn-danger">Delete</button></td>`;
        tbody.appendChild(tr);
    });
    document.getElementById('stat-products').innerText = products.length;
}
function newProduct(){ alert('Show product create form (prototype)'); }
populateProducts();

