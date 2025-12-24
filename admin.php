<?php include 'db.php'; ?>

<?php
// Ürün ekleme
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ekle'])) {
    $baslik = $_POST['baslik'];
    $detay = $_POST['detay'];
    $fiyat = $_POST['fiyat'];

    $resim_adi = $_FILES['resim']['name'];
    $resim_tmp = $_FILES['resim']['tmp_name'];
    $upload_dir = "uploads/";
    move_uploaded_file($resim_tmp, $upload_dir . $resim_adi);

    $stmt = $pdo->prepare("INSERT INTO urunler (baslik, detay, fiyat, resim) VALUES (?, ?, ?, ?)");
    $stmt->execute([$baslik, $detay, $fiyat, $resim_adi]);
    header("Location: admin.php");
    exit;
}

// Ürün silme
if (isset($_GET['sil'])) {
    $id = $_GET['sil'];
    $stmt = $pdo->prepare("DELETE FROM urunler WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['fiyat_guncelle'])) {
  $id = $_POST['guncelle_id'];
  $yeni_fiyat = $_POST['yeni_fiyat'];

  $stmt = $pdo->prepare("UPDATE urunler SET fiyat = ? WHERE id = ?");
  $stmt->execute([$yeni_fiyat, $id]);

  header("Location: admin.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
  <style>
    body {
      font-family: Arial;
      padding: 20px;
    }

    .form-card, .urun-card {
      border: 1px solid #ccc;
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 20px;
      width: 100%;
      max-width: 500px;
      margin: 0 auto 20px;
    }

    .form-card input[type="text"],
    .form-card textarea,
    .form-card input[type="number"] {
      width: 100%;
      padding: 8px;
      margin: 8px 0;
    }

    .form-card input[type="file"] {
      margin: 10px 0;
    }

    .form-card button {
      padding: 10px 20px;
      background-color: green;
      color: white;
      border: none;
      cursor: pointer;
    }

    .urun-card {
      background-color: #f9f9f9;
      text-align: center;
    }

    .urun-card img {
      max-width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 5px;
    }

    .urun-card h3 {
      margin: 10px 0 5px;
    }

    .urun-card .fiyat {
      color: green;
      font-weight: bold;
      margin: 5px 0;
    }

    .urun-card form {
      margin-top: 10px;
    }

    .urun-card button {
      background-color: red;
      color: white;
      border: none;
      padding: 6px 12px;
      cursor: pointer;
    }
    .admin-products {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
  gap: 10px;
  margin-top: 30px;
}

.admin-products .product-card {
  border: 1px solid #ccc;
  padding: 8px;
  border-radius: 6px;
  text-align: center;
  font-size: 12px;
  max-width: 100px;
  overflow: hidden;
}

.admin-products .product-card img {
  width: 100%;
  height: auto;
  max-height: 60px;
  object-fit: cover;
  margin-bottom: 4px;
}

.admin-products .product-card h3 {
  font-size: 12px;
  margin: 4px 0;
}

.admin-products .product-card p {
  font-size: 10px;
  margin: 4px 0;
}

.admin-products .product-card .price {
  font-weight: bold;
  color: #28a745;
  font-size: 11px;
}

.admin-products .product-card button {
  background-color: #dc3545;
  color: white;
  border: none;
  padding: 4px 6px;
  font-size: 11px;
  border-radius: 4px;
  cursor: pointer;
}

  </style>
</head>
<body>

  <h1>Admin Panel - Ürün Ekle</h1>

  <div class="form-card">
    <form action="" method="POST" enctype="multipart/form-data">
      <label>Resim:</label><br>
      <input type="file" name="resim" required><br>
      <label>Başlık:</label><br>
      <input type="text" name="baslik" required><br>
      <label>Detay:</label><br>
      <textarea name="detay" rows="3" required></textarea><br>
      <label>Fiyat (TL):</label><br>
      <input type="number" step="0.01" name="fiyat" required><br>
      <button type="submit" name="ekle">Ürün Ekle</button>
    </form>
  </div>

  <h2>Mevcut Ürünler</h2>

  <?php
$stmt = $pdo->query("SELECT * FROM urunler");
while ($row = $stmt->fetch()) {
    echo '
    <div class="urun-card">
      <img src="uploads/' . htmlspecialchars($row["resim"]) . '" alt="görsel">
      <h3>' . htmlspecialchars($row["baslik"]) . '</h3>
      <p>' . nl2br(htmlspecialchars($row["detay"])) . '</p>
      <div class="fiyat">' . number_format($row["fiyat"], 2) . ' TL</div>

      <form method="GET">
        <input type="hidden" name="sil" value="' . $row["id"] . '">
        <button type="submit">Ürünü Kaldır</button>
      </form>

      <form method="POST" style="margin-top:10px;">
        <input type="hidden" name="guncelle_id" value="' . $row["id"] . '">
        <input type="number" step="0.01" name="yeni_fiyat" placeholder="Yeni Fiyat" required>
        <button type="submit" name="fiyat_guncelle">Ürün Fiyatını Değiştir</button>
      </form>

    </div>';
}
?>

</body>
</html>
