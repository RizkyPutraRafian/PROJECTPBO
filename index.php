<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// gunakan id_user di session jika tersedia (beberapa project pakai id_user)
$user_id = isset($_SESSION['id_user']) ? (int)$_SESSION['id_user'] : (isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0);

// --- Ambil data wisata + kategori ---
$wisataQuery = mysqli_query($conn, "
    SELECT w.*, k.kategori 
    FROM wisata w 
    JOIN kategori k ON w.id_kategori = k.id_kategori
");
if (!$wisataQuery) {
    die("SQL WISATA ERROR: " . mysqli_error($conn));
}

$kategoriQuery = mysqli_query($conn, "SELECT * FROM kategori");
if (!$kategoriQuery) {
    die("SQL KATEGORI ERROR: " . mysqli_error($conn));
}

// Convert hasil wisata ke array agar bisa dipakai JS
$wisataData = [];
while ($w = mysqli_fetch_assoc($wisataQuery)) {
    $wisataData[] = $w;
}

// --- Ambil favorite dari DB (sesuai struktur yang kamu sebutkan: id_user, id_wisata) ---
$favQuery = mysqli_query($conn, "
    SELECT f.id_favorite, f.id_wisata, w.nama_wisata 
    FROM favorite f
    JOIN wisata w ON f.id_wisata = w.id_wisata
    WHERE f.id_user = $user_id
");
if (!$favQuery) {
    die("SQL FAVORITE ERROR: " . mysqli_error($conn));
}

$favorites = [];
while ($f = mysqli_fetch_assoc($favQuery)) {
    $favorites[] = $f;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Info Pariwisata Indonesia</title>

  <style>
    /* (SEMUA CSS DARI DESAINMU TETAP SAMA, TIDAK DIUBAH) */
    body { font-family: Arial; margin:0; padding:0; background:#f5f5f5; }
    header { position:relative; background:#009688; color:white; padding:20px 0; text-align:center; }
    .header-right{ position:absolute; top:15px; right:20px; display:flex; align-items:center; gap:10px;}
    .profile-img{ width:35px; height:35px; border-radius:50%; border:2px solid white; object-fit:cover;}
    .logout-btn{ background:#e91e63; padding:5px 10px; border-radius:5px; color:white; text-decoration:none;}
    .container{ padding:20px;}
    .search-box{text-align:center; margin-bottom:20px;}
    .search-box input{ padding:10px; width:300px; border:1px solid #ccc; border-radius:5px;}
    .categories{text-align:center; margin-bottom:20px;}
    .categories button{ margin:5px; padding:10px 15px; border:none; border-radius:5px; background:#009688; color:white; cursor:pointer;}
    .cards{ display:flex; flex-wrap:wrap; gap:20px; justify-content:center;}
    .card{ background:white; border-radius:10px; box-shadow:0 2px 5px rgba(0,0,0,0.1); width:250px; overflow:hidden; }
    .card img{ width:100%; height:150px; object-fit:cover;}
    .card-content{ padding:15px;}
    .card-content h3{ margin:0 0 10px;}
    .buttons{ display:flex; justify-content:space-between;}
    .detail-btn{ background:#2196f3; color:white; border:none; padding:5px 10px; border-radius:5px;}
    .favorite-btn{ background:#ff5722; color:white; border:none; padding:5px 10px; border-radius:5px;}
    .favorites{ margin-top:30px; padding:15px; background:#fff3e0; border-radius:10px;}
    .modal{ display:none; position:fixed; z-index:10; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.7); justify-content:center; align-items:center;}
    .modal-content{ background:white; padding:20px; border-radius:10px; max-width:500px;}
    .close{ float:right; cursor:pointer; color:red;}
  </style>
</head>
<body>

  <header>
    <h1>Info Pariwisata Indonesia</h1>

    <div class="header-right">
      <img src="img/profile.png" class="profile-img">
      <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
      <a href="logout.php" class="logout-btn">Log Out</a>
    </div>
  </header>

  <div class="container">

    <!-- Search -->
    <div class="search-box">
      <input type="text" id="search" placeholder="Cari tempat wisata...">
    </div>

    <!-- Kategori dynamic dari database -->
    <div class="categories">
      <button onclick="filterCategory('all')">Semua</button>

      <?php while ($k = mysqli_fetch_assoc($kategoriQuery)): ?>
        <button onclick="filterCategory('<?php echo htmlspecialchars($k['kategori']); ?>')">
          <?php echo htmlspecialchars($k['kategori']); ?>
        </button>
      <?php endwhile; ?>
    </div>

    <div class="cards" id="cards-container"></div>

    <div class="favorites">
      <h2>Tempat Wisata Favorit Saya</h2>
      <ul id="favorite-list">
        <?php foreach ($favorites as $f): ?>
          <li><?php echo htmlspecialchars($f['nama_wisata']); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal" id="detailModal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <h2 id="detail-title"></h2>
      <img id="detail-image" style="width:100%; border-radius:10px;">
      <p id="detail-description"></p>
      <p><strong>Lokasi:</strong> <span id="detail-location"></span></p>
    </div>
  </div>

  <script>
    // ============================
    //  Data dari PHP → ke JavaScript
    // ============================
    const wisataList = <?php echo json_encode($wisataData); ?>;
    const container = document.getElementById("cards-container");
    const favoriteList = document.getElementById("favorite-list");

    function renderWisata(list) {
      container.innerHTML = "";
      if (list.length === 0) {
        container.innerHTML = "<p>Wisata tidak ditemukan</p>";
        return;
      }

      list.forEach((item, index) => {
        container.innerHTML += `
          <div class="card">
            <img src="gambar/${item.gambar_wisata}" alt="${item.nama_wisata}">
            <div class="card-content">
              <h3>${item.nama_wisata}</h3>
              <p>${item.lokasi}</p>
              <div class="buttons">
                <button class="detail-btn" onclick="showDetail(${index})">Detail</button>
                <button class="favorite-btn" onclick="addFavorite(${item.id_wisata}, ${userIdLiteral}, '${escapeJs(item.nama_wisata)}')">Favorite</button>
              </div>
            </div>
          </div>
        `;
      });
    }

    // small helper to escape ' in JS string when injecting PHP value
    function escapeJs(s){ return s.replace(/'/g, "\\'"); }

    // render functions need a userId literal from PHP
    const userIdLiteral = <?php echo (int)$user_id; ?>;

    function filterCategory(cat) {
      if (cat === "all") return renderWisata(wisataList);
      renderWisata(wisataList.filter(i => i.kategori === cat));
    }

    function addFavorite(id, userId, name) {
      if (!userId || userId === 0) {
        alert('Silakan login terlebih dahulu.');
        return;
      }

      // POST ke save_favorite.php (menggunakan nama kolom DB: id_user, id_wisata)
      fetch("save_favorite.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id_user=" + encodeURIComponent(userId) + "&id_wisata=" + encodeURIComponent(id)
      })
      .then(r => r.text())
      .then(text => {
        if (text.trim() === "ok") {
          // update UI: tambahkan nama ke daftar favorit (tanpa reload)
          favoriteList.innerHTML += "<li>" + name + "</li>";
        } else if (text.trim() === "exists") {
          alert("Sudah ada di favorit.");
        } else {
          alert("Gagal menambahkan favorit.");
          console.log("save_favorite response:", text);
        }
      })
      .catch(err => {
        console.error(err);
        alert('Gagal terhubung ke server.');
      });
    }

    function showDetail(i) {
      const w = wisataList[i];
      document.getElementById("detail-title").innerText = w.nama_wisata;
      document.getElementById("detail-image").src = "gambar/" + w.gambar_wisata;
      document.getElementById("detail-description").innerText = w.deskripsi;
      document.getElementById("detail-location").innerText = w.lokasi;
      document.getElementById("detailModal").style.display = "flex";
    }

    function closeModal() {
      document.getElementById("detailModal").style.display = "none";
    }

    document.getElementById("search").addEventListener("input", function () {
      const key = this.value.toLowerCase();
      renderWisata(
        wisataList.filter(i => i.nama_wisata.toLowerCase().includes(key))
      );
    });

    // initial render
    renderWisata(wisataList);
  </script>

</body>
</html>
