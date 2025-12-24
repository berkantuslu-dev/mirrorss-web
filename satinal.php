<?php
include 'db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Veritabanından ürün bilgilerini al
$stmt = $pdo->prepare("SELECT * FROM urunler WHERE id = ?");
$stmt->execute([$id]);
$urun = $stmt->fetch();

if (!$urun) {
    echo "Ürün bulunamadı.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mirrorss</title>
  <link rel="stylesheet" href="satinal.css">
  <link rel="icon" href="./pics/mirrorss.ico" type="image/x-icon">
  <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
  <div class="product-section" id="urun-<?php echo $urun['id']; ?>">
    <div class="left">
      <img src="uploads/<?php echo htmlspecialchars($urun['resim']); ?>" alt="Ürün Resmi">
    </div>
    <div class="right">
      <h2><?php echo htmlspecialchars($urun['baslik']); ?></h2>
      <p><?php echo nl2br(htmlspecialchars($urun['detay'])); ?></p>
      <div class="payment-info">
      <strong>UYARI: ÜRÜNÜ SİPARİŞ ETMEDEN ÖNCE ÜRÜN KODUNU NOT ETMEYİ UNUTMAYINIZ</strong> <br> <br>
      <strong>İade koşulları: </strong> Taşıma durumunda hasar gören deforme olan ürünler  görselli olarak teyit edilip iade talebinde bulunabilirsiniz. Bunun dışında iade kabul edilmemektedir<br> <br>
        <strong>Ödeme Bilgisi:</strong><br>
        Lütfen bu ürünü satın almak için <u>havale ya da EFT</u> ile aşağıdaki banka hesabına ödeme yapınız. <strong style="color:red;"> Ödeme tamamlandıktan bizimle iletişime geçiniz.</strong> <br><br>
        <strong>İstenen bilgiler: </strong><br> İsim-Soyisim <br> Teslimat adresi <br> Sipariş adeti <br> Ürün kodu <br> Ödeme dekontu <br><br>
        <strong>Banka:</strong> Yapı Kredi Bankası<br>
        <strong>IBAN:</strong> TR720006701000000033333919<br>
        <strong>Gönderilen İsim: </strong> Orhan Karaca<br> <br>
        <strong>Banka:</strong> Vakıfbank<br>
        <strong>IBAN:</strong> TR72 0001 5001 5800 7353 6198 62<br>
        <strong>Gönderilen İsim: </strong> Orhan Karaca<br> <br>
        <strong>Ürün kodu: </strong><?php echo $urun['id']; ?> <br>
        <strong>Fiyat: </strong><?php echo $urun['fiyat']; ?> TL <br>
        <strong></strong> <a href="https://www.shopier.com/Mirrorss">Shopier üzerinden kart ile öde</a>
      </div>
    </div>
  </div>


  <?php include('footer.php');?>
</body>
</html>
