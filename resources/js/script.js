function fetchProducts() {
    let search = document.getElementById('search').value;
    let maker = document.getElementById('maker').value;
    fetch(`products.php?search=${search}&maker=${maker}`)
        .then(res => res.json())
        .then(data => {
            let rows = '';
            data.forEach(product => {
                rows += `<tr>
                            <td>${product.id}</td>
                            <td><img src="${product.image}" width="50"></td>
                            <td>${product.name}</td>
                            <td>¥${product.price}</td>
                            <td>${product.stock}</td>
                            <td>${product.maker}</td>
                            <td><button onclick="deleteProduct(${product.id})">削除</button></td>
                         </tr>`;
            });
            document.getElementById('product-list').innerHTML = rows;
        });
}
function deleteProduct(id) {
    if (confirm('本当に削除しますか？')) {
        fetch('delete.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `id=${id}`
        }).then(() => fetchProducts());
    }
}
document.addEventListener('DOMContentLoaded', fetchProducts);