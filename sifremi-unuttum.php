
<?php
$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");

    if ($email == "") {
        $mesaj = "Lütfen e-posta adresini gir.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mesaj = "Geçerli bir e-posta adresi gir.";
    } else {
        $mesaj = "E-posta adresin kontrol edildi. Şifre yenileme işlemi için veritabanı ve e-posta bağlantısı gerekiyor.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Şifremi Unuttum | Fit Mia</title>
    <link rel="stylesheet" href="sifremi-unuttum.css">
</head>
<body>

    <header class="header">
        <a href="index.html" class="logo">FIT MIA</a>

        <nav>
            <a href="index.html">Ana Sayfa</a>
            <a href="uye-kaydi.php">Kayıt Ol</a>
            <a href="giris.php">Giriş Yap</a>
        </nav>
    </header>

    <main class="container">
        <section class="reset-card">

            <h1>Şifreni mi Unuttun?</h1>

            <p>
                Şifreni yenilemek için kayıtlı e-posta adresini gir.
            </p>

            <?php if ($mesaj != ""): ?>
                <div class="message">
                    <?php echo htmlspecialchars($mesaj); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <label for="email">E-posta Adresi *</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="E-posta adresini gir"
                    required
                >

                <button type="submit">Devam Et</button>
            </form>

            <a href="giris.php" class="back-link">
                Giriş sayfasına geri dön
            </a>

        </section>
    </main>

</body>
</html>
