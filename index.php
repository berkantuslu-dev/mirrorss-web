<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mirrorss</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
  <link rel="icon" href="./pics/mirrorss.ico" type="image/x-icon">
  <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="hero">
  <div class="hero-content">
    <div  data-aos="fade-up"
    data-aos-duration="3000" class="hero-left">
      <img src="./pics/atölye.jpg" alt="Hizmet Görseli">
    </div>
    <div  data-aos="fade-down"
     data-aos-easing="linear"
     data-aos-duration="1500" class="hero-right">
      <h1 >Doğadan Gelen Zarafet, Evinize Değer Katar.</h1>
      <h2>Atölyemizde özenle tasarlayıp ürettiğimiz ahşap ayna, masa, sehpa, sandalye ve dekoratif ürünler ile yaşam alanlarınıza doğal bir şıklık katıyoruz. Türkiye'nin her yerine güvenilir kargo ile ürünlerimizi ulaştırıyor, Trendyol ve Shopify gibi platformlarla da güvenli alışveriş deneyimi sunuyoruz. El emeği, doğal ve kaliteli ürünlerimizle hayalinizdeki atmosferi oluşturmanız artık çok kolay!</h2>
    </div>
  </div>
</div>

<div id="urunler"class="urunler-container">
  <div data-aos="fade-up"
  data-aos-duration="3000" class="urulerimiz-title">
  <h2>Ürünlerimiz</h2>
  </div>
  
<div class="container">
    <?php
    $stmt = $pdo->query("SELECT * FROM urunler");
    while ($row = $stmt->fetch()) {
        echo '
        <div  data-aos="fade-down"
     data-aos-easing="linear"
     data-aos-duration="1500" class="card">
          <img src="uploads/' . htmlspecialchars($row["resim"]) . '" alt="">
          <h3>' . htmlspecialchars($row["baslik"]) . '</h3>
          <div class="fiyat">' . number_format($row["fiyat"], 2) . ' TL</div>
          <a href="satinal.php?id=' . $row["id"] . '" class="buy-button">Ürünü Satın Al</a>
        </div>';
    }
    ?>
  </div>
</div>


<?php include('footer.php'); ?>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>
</body>
</html>
