<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kasir | ruang.</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;background:#f5f5f0;color:#26352c;font:14px Arial,sans-serif}
        header{background:#173e32;color:#fff;padding:22px 5%;display:flex;justify-content:space-between;align-items:center}
        .brand{font-size:25px;letter-spacing:2px;font-weight:700}
        header a{color:#fff;text-decoration:none}
        main{max-width:1100px;margin:32px auto;padding:0 22px}
        .top{display:flex;justify-content:space-between;align-items:end;margin-bottom:22px}
        h1{font-size:28px;font-weight:500;margin:0}
        .sub{color:#788078;margin-top:7px}
        .layout{display:grid;grid-template-columns:1.4fr 1fr;gap:20px}
        .panel{background:#fff;border:1px solid #e1e5dd;border-radius:12px;padding:22px}
        .panel h2{font-size:17px;font-weight:600;margin:0 0 18px}
        input{width:100%;padding:12px 14px;border:1px solid #dce1d9;border-radius:8px;font:inherit;outline-color:#527c66}
        .products{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:14px}
        .product{border:1px solid #e5e8e2;border-radius:9px;padding:15px}
        .product-name{font-weight:600;margin-bottom:7px}
        .stock{font-size:12px;color:#879087}
        .product-bottom{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:14px}
        .price{font-weight:600}
        button{font:inherit;border:0;border-radius:7px;padding:10px 13px;cursor:pointer}
        .add,.pay{background:#245743;color:#fff}
        .add:disabled{background:#aab5ad;cursor:not-allowed}
        .cart-item{display:flex;justify-content:space-between;gap:12px;padding:13px 0;border-bottom:1px solid #edf0eb}
        .item-name{font-weight:600}
        .item-detail{font-size:12px;color:#7b847d;margin-top:5px}
        .qty{display:flex;align-items:center;gap:8px}
        .qty button{background:#eef2ed;color:#245743;padding:5px 10px}
        .empty{color:#858d85;padding:12px 0}
        .summary{border-top:1px solid #e5e8e2;margin-top:18px;padding-top:16px}
        .summary-row{display:flex;justify-content:space-between;margin:10px 0}
        .grand{font-size:19px;font-weight:700}
        .pay{width:100%;margin-top:14px;padding:13px}
        #message{color:#245743;line-height:1.5;overflow-wrap:anywhere}
        @media(max-width:760px){.layout{grid-template-columns:1fr}.top{align-items:start;gap:10px;flex-direction:column}}
        @media(max-width:430px){.products{grid-template-columns:1fr}}
    </style>
</head>
<body>
<header>
    <div class="brand">ruang.</div>
    <a href="/">Dashboard</a>
</header>

<main>
    <div class="top">
        <div>
            <h1>Kasir</h1>
            <div class="sub">Pilih produk untuk memulai transaksi.</div>
        </div>
    </div>

    <div class="layout">
        <section class="panel">
            <h2>Produk</h2>
            <input id="search" type="search" placeholder="Cari produk...">
            <div class="products" id="products"></div>
        </section>

        <section class="panel">
            <h2>Keranjang</h2>
            <div id="cart"><div class="empty">Belum ada produk.</div></div>

            <div class="summary">
                <div class="summary-row grand"><span>Total</span><span id="total">Rp0</span></div>
                <input id="paid" type="number" min="0" placeholder="Uang diterima">
                <div class="summary-row"><span>Kembalian</span><span id="change">Rp0</span></div>
                <button class="pay" id="checkout">Selesaikan transaksi</button>
                <div id="message"></div>
            </div>
        </section>
    </div>
</main>

<script>
const products = @json($products);
const cart = {};
const money = n => new Intl.NumberFormat('id-ID',{
    style:'currency',currency:'IDR',maximumFractionDigits:0
}).format(n);

function renderProducts(){
    const query = document.getElementById('search').value.trim().toLowerCase();
    const area = document.getElementById('products');
    area.innerHTML = '';

    products.filter(p => p.name.toLowerCase().includes(query)).forEach(p => {
        const card = document.createElement('div');
        card.className = 'product';
        card.innerHTML = `
            <div class="product-name"></div>
            <div class="stock">Stok: ${p.stock}</div>
            <div class="product-bottom">
                <span class="price">${money(p.price)}</span>
                <button class="add" ${p.stock < 1 ? 'disabled' : ''}>Tambah</button>
            </div>`;
        card.querySelector('.product-name').textContent = p.name;
        card.querySelector('button').onclick = () => {
            if ((cart[p.id] || 0) < p.stock) cart[p.id] = (cart[p.id] || 0) + 1;
            renderCart();
        };
        area.appendChild(card);
    });

    if (!area.children.length) area.innerHTML = '<div class="empty">Produk tidak ditemukan.</div>';
}

function renderCart(){
    const area = document.getElementById('cart');
    area.innerHTML = '';
    let total = 0;
    const entries = Object.entries(cart).filter(([,qty]) => qty > 0);

    if (!entries.length) area.innerHTML = '<div class="empty">Belum ada produk.</div>';

    entries.forEach(([id,qty]) => {
        const p = products.find(item => item.id == id);
        const line = Number(p.price) * qty;
        total += line;

        const row = document.createElement('div');
        row.className = 'cart-item';
        row.innerHTML = `<div><div class="item-name"></div><div class="item-detail">${qty} × ${money(p.price)} · ${money(line)}</div></div>
            <div class="qty"><button class="minus">−</button><span>${qty}</span><button class="plus">+</button></div>`;
        row.querySelector('.item-name').textContent = p.name;
        row.querySelector('.minus').onclick = () => { cart[id]--; renderCart(); };
        row.querySelector('.plus').onclick = () => {
            if (cart[id] < p.stock) cart[id]++;
            renderCart();
        };
        area.appendChild(row);
    });

    document.getElementById('total').textContent = money(total);
    const paid = Number(document.getElementById('paid').value) || 0;
    document.getElementById('change').textContent = money(Math.max(0, paid - total));
}

document.getElementById('search').addEventListener('input', renderProducts);
document.getElementById('paid').addEventListener('input', renderCart);

document.getElementById('checkout').onclick = async () => {
    const items = Object.entries(cart)
        .filter(([,qty]) => qty > 0)
        .map(([id,quantity]) => ({id:Number(id),quantity}));
    const paid = Number(document.getElementById('paid').value);
    const message = document.getElementById('message');
    message.textContent = '';

    if (!items.length) { message.textContent = 'Pilih produk dulu.'; return; }
    if (!paid || paid < 0) { message.textContent = 'Isi uang diterima.'; return; }

    const response = await fetch('/kasir/checkout', {
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'Accept':'application/json',
            'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content
        },
        body:JSON.stringify({items,paid})
    });
    const result = await response.json();

    if (!response.ok) {
        message.textContent = result.message || 'Transaksi gagal disimpan.';
        return;
    }

    message.textContent = `Transaksi tersimpan · ${result.invoice} · Kembalian ${money(result.change)}`;
    Object.keys(cart).forEach(id => delete cart[id]);
    document.getElementById('paid').value = '';
    renderCart();
    location.reload();
};

renderProducts();
renderCart();
</script>
</body>
</html>
