<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Parkir</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #eef2f7; padding: 30px; }
.container { max-width: 480px; margin:auto; }
.card { background:white; padding:25px; border-radius:14px; box-shadow:0 10px 25px rgba(0,0,0,.1); }
h2 { text-align:center; margin-bottom:20px; }
label { font-weight:600; display:block; margin-top:15px; }
input { width:100%; padding:10px; margin-top:6px; border-radius:8px; border:1px solid #ccc; }
.btn-group { display:flex; gap:10px; margin-top:20px; }
button { flex:1; background:#3498db; color:white; border:none; border-radius:8px; padding:10px; font-weight:bold; cursor:pointer; }
a { flex:1; text-align:center; padding:10px; background:#95a5a6; color:white; border-radius:8px; text-decoration:none; }
ul#suggest-box { list-style:none; padding:0; margin-top:5px; border:1px solid #ccc; display:none; position:absolute; background:white; width:100%; z-index:999; }
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>➕ Tambah Data Parkir</h2>

        <form action="/parkir" method="POST">
            @csrf

            <label>Nama Pemilik</label>
            <input type="text"
                   id="nama_pemilik"
                   name="nama_pemilik"
                   placeholder="Ketik nama"
                   autocomplete="off"
                   required>

            <label>No Kendaraan</label>
            <input type="text"
                   id="no_kendaraan"
                   name="no_kendaraan"
                   placeholder="B 1234 ABC"
                   autocomplete="off"
                   required>

            <ul id="suggest-box"></ul>

            <label>Jam Masuk</label>
            <input type="datetime-local" name="jam_masuk" required>

            <label>Jam Keluar</label>
            <input type="datetime-local" name="jam_keluar" required>

            <div class="btn-group">
                <button type="submit">Simpan</button>
                <a href="/parkir">Kembali</a>
            </div>
        </form>
    </div>
</div>

<script>
const namaInput = document.getElementById('nama_pemilik');
const platInput = document.getElementById('no_kendaraan');
const box = document.getElementById('suggest-box');

function fetchSuggestions(url, query) {
    fetch(`${url}?q=${query}`)
        .then(res => res.json())
        .then(data => {
            box.innerHTML = '';
            if (data.length === 0) { box.style.display = 'none'; return; }

            data.forEach(item => {
                const li = document.createElement('li');
                li.textContent = `${item.nama_pemilik} (${item.no_kendaraan})`;
                li.style.padding = '8px';
                li.style.cursor = 'pointer';
                li.onclick = () => {
                    namaInput.value = item.nama_pemilik;
                    platInput.value = item.no_kendaraan;
                    box.style.display = 'none';
                };
                box.appendChild(li);
            });
            box.style.display = 'block';
        });
}

namaInput.addEventListener('keyup', () => {
    if (namaInput.value.length > 0)
        fetchSuggestions('/pemilik-suggest', namaInput.value);
});

platInput.addEventListener('keyup', () => {
    if (platInput.value.length > 0)
        fetchSuggestions('/kendaraan-suggest', platInput.value);
});
</script>

</body>
</html>
