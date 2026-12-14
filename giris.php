
<?php
$hata = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kullanici = trim($_POST["kullanici"] ?? "");
    $sifre = $_POST["sifre"] ?? "";

    if ($kullanici == "" || $sifre == "") {
        $hata = "Lütfen zorunlu alanları doldur.";
    } else {
        $hata = "Kullanıcı adı veya şifren hatalı.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap | FitMYO</title>
    <link rel="stylesheet" href="giris.css">
</head>
<body>

<header class="login-header">
    <a href="index.html" class="logo">F<span>FitMYO</span></a>

    <nav>
        <a href="index.html">Ana Sayfa</a>
        <a href="index.html#program">Ders Programı</a>
        <a href="index.html#dersler">Dersler</a>
        <a href="index.html#hakkimizda">Hakkımızda</a>
        <a href="uye-kaydi.php">Üye Ol</a>
        <a href="giris.php" class="active">Giriş Yap</a>
    </nav>
</header>

<main class="login-main">

    <section class="login-card">

        <p class="login-label">FITMYO'YA HOŞ GELDİN</p>

        <h1>TEKRAR<br>ARAMIZDASIN.</h1>

        <p class="login-description">
            Hesabına giriş yap ve spor yolculuğuna kaldığın yerden devam et!
        </p>

        <?php if ($hata != ""): ?>
            <div class="message">
                <?php echo htmlspecialchars($hata); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="giris.php">

            <div class="form-group">
                <label>KULLANICI ADI *</label>
                <input
                    type="text"
                    name="kullanici"
                    placeholder="Kullanıcı adını gir."
                    required
                >
            </div>

            <div class="form-group">
                <label>ŞİFRE *</label>
                <input
                    type="password"
                    name="sifre"
                    placeholder="Şifreni gir."
                    required
                >
            </div>

            <div class="forgot-password">
                <a href="sifremi-unuttum.php">Şifremi Unuttum</a>
            </div>

            <button type="submit" class="login-button">
                GİRİŞ YAP
            </button>

        </form>

        <p class="register-link">
            Henüz hesabın yok mu?
            <a href="uye-kaydi.php">Kayıt Ol</a>
        </p>

    </section>

</main>

</body>
</html>
