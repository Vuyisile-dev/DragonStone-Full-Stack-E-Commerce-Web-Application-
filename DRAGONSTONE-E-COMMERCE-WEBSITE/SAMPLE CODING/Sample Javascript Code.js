function deleteProduct(id){
    if(!confirm('Delete product #'+id+'?')) return;
    fetch('/admin/product_delete.php', {
        method:'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({id:id})
    }).then(r=>r.json()).then(resp=>{
        if(resp.success) {
            alert('Deleted');
            location.reload();
        } else {
            alert('Error: '+resp.error);
        }
    });
}


