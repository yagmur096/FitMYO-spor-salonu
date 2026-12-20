
const contactForm = document.getElementById("contactForm");

contactForm.addEventListener("submit", function (event) {

    event.preventDefault();

    // Form elemanları
    const fullname = document.getElementById("fullname");
    const email = document.getElementById("email");
    const phone = document.getElementById("phone");
    const subject = document.getElementById("subject");
    const message = document.getElementById("message");

    const status = document.getElementById("form-status");

    let isValid = true;

    // Önceki hata mesajlarını temizle
    document.querySelectorAll(".error-message").forEach(error => {
        error.textContent = "";
    });

    document.querySelectorAll(".form-group input, .form-group select, .form-group textarea").forEach(input => {
        input.classList.remove("input-error");
        input.removeAttribute("aria-invalid");
    });

    status.textContent = "";
    status.className = "";

    // Hata gösterme fonksiyonu
    function showError(input, errorMessage) {

        const errorElement = input.parentElement.querySelector(".error-message");

        errorElement.textContent = errorMessage;
        input.classList.add("input-error");
        input.setAttribute("aria-invalid", "true");

        isValid = false;
    }

    // Ad Soyad kontrolü
    if (fullname.value.trim().length < 3) {
        showError(fullname, "Lütfen geçerli bir ad ve soyad giriniz.");
    }

    // E-posta kontrolü
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email.value.trim() === "") {
        showError(email, "E-posta adresi zorunludur.");
    } else if (!emailPattern.test(email.value.trim())) {
        showError(email, "Lütfen geçerli bir e-posta adresi giriniz.");
    }

    // Telefon kontrolü
    const phonePattern = /^(?:\+90|0)?5\d{9}$/;
    const cleanPhone = phone.value.replace(/[\s()-]/g, "");

    if (phone.value.trim() === "") {
        showError(phone, "Telefon numarası zorunludur.");
    } else if (!phonePattern.test(cleanPhone)) {
        showError(phone, "Lütfen geçerli bir cep telefonu numarası giriniz.");
    }

    // Konu kontrolü
    if (subject.value === "") {
        showError(subject, "Lütfen mesaj konusunu seçiniz.");
    }

    // Mesaj kontrolü
    if (message.value.trim().length < 10) {
        showError(message, "Mesajınız en az 10 karakter olmalıdır.");
    }

    // Hatalı alan varsa gönderimi durdur
    if (!isValid) {

        status.textContent = "Lütfen hatalı alanları kontrol ediniz.";
        status.className = "error";

        const firstError = contactForm.querySelector(".input-error");
        if (firstError) firstError.focus();

        return;
    }

    // Form doğrulaması başarılı
    status.textContent = "Form başarıyla doğrulandı! Teşekkür ederiz.";
    status.className = "success";

    // Formu temizle
    contactForm.reset();

});
