
<?php
$hata = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad = trim($_POST["ad"] ?? "");
    $soyad = trim($_POST["soyad"] ?? "");
    $kullanici = trim($_POST["kullanici"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telefon = trim($_POST["telefon"] ?? "");
    $sifre = $_POST["sifre"] ?? "";
    $sifreTekrar = $_POST["sifre_tekrar"] ?? "";

    if (
        $ad == "" || $soyad == "" ||
        $kullanici == "" || $email == "" ||
        $sifre == "" || $sifreTekrar == ""
    ) {
        $hata = "Lütfen zorunlu alanları doldur.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $hata = "Geçerli bir e-posta adresi gir.";
    } elseif (strlen($sifre) < 8) {
        $hata = "Şifren en az 8 karakterden oluşmalıdır.";
    } elseif ($sifre !== $sifreTekrar) {
        $hata = "Girdiğin şifreler eşleşmiyor.";
    } else {
        $hata = "Form bilgilerin doğru! Üyelik işlemi şu anda tamamlanamıyor.";
    }
}
?>

<!DOCTYPE html>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Üye Kaydı | FitMYO</title>
    <link rel="stylesheet" href="uye-kaydi.css">
</head>
<body>

<header class="register-header">
    <a href="index.html" class="logo">F<span>FitMYO</span></a>

    <nav>
        <a href="index.html">Ana Sayfa</a>
        <a href="index.html#program">Ders Programı</a>
        <a href="index.html#dersler">Dersler</a>
        <a href="index.html#hakkimizda">Hakkımızda</a>
        <a href="uye-kaydi.php" class="active">Üye Ol</a>
        <a href="giris.php">Giriş Yap</a>
    </nav>
</header>

<main class="register-main">

    <section class="register-card">

        <p class="register-label">FİT MYO'YA KATIL</p>

        <h1>HAREKETE GEÇ,<br>KENDİNİ KEŞFET.</h1>

        <p class="register-description">
            Fit Mia ailesine katıl, sağlıklı ve aktif bir yaşama ilk adımını at!
        </p>

        <?php if ($hata != ""): ?>
            <div class="message">
                <?php echo htmlspecialchars($hata); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="uye-kaydi.php">

            <div class="form-row">
                <div class="form-group">
                    <label>AD *</label>
                    <input type="text" name="ad" placeholder="Adını gir." required>
                </div>

                <div class="form-group">
                    <label>SOYAD *</label>
                    <input type="text" name="soyad" placeholder="Soyadını gir." required>
                </div>
            </div>

            <div class="form-group">
                <label>KULLANICI ADI *</label>
                <input type="text" name="kullanici" placeholder="Kullanıcı adını belirle." required>
            </div>

            <div class="form-group">
                <label>E-POSTA *</label>
                <input type="email" name="email" placeholder="Geçerli bir e-posta adresi gir." required>
            </div>

            <div class="form-group">
                <label>TELEFON (İSTEĞE BAĞLI)</label>
                <input type="tel" name="telefon" placeholder="Telefon numaranı gir.">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>ŞİFRE *</label>
                    <input type="password" name="sifre" placeholder="En az 8 karakter" minlength="8" required>
                </div>

                <div class="form-group">
                    <label>ŞİFRE TEKRAR *</label>
                    <input type="password" name="sifre_tekrar" placeholder="Şifreni tekrar gir." minlength="8" required>
                </div>
            </div>

            <p class="required-note">* Zorunlu alan</p>

            <label class="privacy">
                <input type="checkbox" required>
                Üyelik koşullarını ve gizlilik politikasını kabul ediyorum.
            </label>

            <button type="submit" class="register-button">KAYIT OL</button>

        </form>

        <p class="login-link">
            Zaten hesabın var mı?
            <a href="giris.php">Giriş Yap</a>
        </p>

    </section>

</main>

</body>
</html>
