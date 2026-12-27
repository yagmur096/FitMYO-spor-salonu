const contactForm = document.getElementById("contactForm");

contactForm.addEventListener("submit", function(event) {
    event.preventDefault();

    const fullname = document.getElementById("fullname");
    const email = document.getElementById("email");
    const phone = document.getElementById("phone");
    const subject = document.getElementById("subject");
    const message = document.getElementById("message");
    const status = document.getElementById("form-status");

    let isValid = true;

    document.querySelectorAll(".error-message").forEach(error => {
        error.textContent = "";
    });

    document.querySelectorAll(".form-group input, .form-group select, .form-group textarea").forEach(input => {
        input.classList.remove("input-error");
        input.removeAttribute("aria-invalid");
    });

    status.textContent = "";
    status.className = "";

    function showError(input, errorMessage) {
        const errorElement = input.parentElement.querySelector(".error-message");
        errorElement.textContent = errorMessage;
        input.classList.add("input-error");
        input.setAttribute("aria-invalid", "true");
        isValid = false;
    }

    if (fullname.value.trim().length < 3) {
        showError(fullname, "Lütfen adınızı ve soyadınızı giriniz.");
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email.value.trim() === "") {
        showError(email, "E-posta adresi zorunludur.");
    } else if (!emailPattern.test(email.value.trim())) {
        showError(email, "Geçerli bir e-posta adresi giriniz.");
    }

    const phonePattern = /^(?:\+90|0)?5\d{9}$/;
    const cleanPhone = phone.value.replace(/[\s()-]/g, "");

    if (phone.value.trim() === "") {
        showError(phone, "Telefon numarası zorunludur.");
    } else if (!phonePattern.test(cleanPhone)) {
        showError(phone, "Geçerli bir telefon numarası giriniz.");
    }

    if (subject.value === "") {
        showError(subject, "Lütfen mesaj konusunu seçiniz.");
    }

    if (message.value.trim().length < 10) {
        showError(message, "Mesajınız en az 10 karakter olmalıdır.");
    }

    if (!isValid) {
        status.textContent = "Lütfen hatalı alanları kontrol ediniz.";
        status.className = "error";
        const firstError = contactForm.querySelector(".input-error");
        if (firstError) firstError.focus();
        return;
    }

    status.textContent = "Form başarıyla doğrulandı! Teşekkür ederiz.";
    status.className = "success";
    contactForm.reset();
});
 /* =================================
   FITMYO - MİSAFİR ÜYE PANELİ
   ================================= */

const openMemberPanel = document.getElementById("openMemberPanel");
const closeMemberPanel = document.getElementById("closeMemberPanel");
const guestDrawer = document.getElementById("guestDrawer");
const drawerBackdrop = document.getElementById("drawerBackdrop");

if (openMemberPanel && closeMemberPanel && guestDrawer && drawerBackdrop) {
    let previousFocus = null;
    let closeTimer;

    function openDrawer() {
        clearTimeout(closeTimer);

        previousFocus = document.activeElement;

      drawerBackdrop.hidden = false;

guestDrawer.classList.remove("is-open");

requestAnimationFrame(() => {
    requestAnimationFrame(() => {
        drawerBackdrop.classList.add("is-visible");
        guestDrawer.classList.add("is-open");
    });
});
        guestDrawer.removeAttribute("inert");
        guestDrawer.setAttribute("aria-hidden", "false");

        openMemberPanel.setAttribute("aria-expanded", "true");
        document.body.classList.add("drawer-locked");

        closeMemberPanel.focus();
    }

    function closeDrawer() {
        if (!guestDrawer.classList.contains("is-open")) return;

        guestDrawer.classList.remove("is-open");
        guestDrawer.setAttribute("aria-hidden", "true");
        guestDrawer.setAttribute("inert", "");

        drawerBackdrop.classList.remove("is-visible");

        openMemberPanel.setAttribute("aria-expanded", "false");
        document.body.classList.remove("drawer-locked");

        closeTimer = setTimeout(() => {
            drawerBackdrop.hidden = true;
        }, 350);

        if (previousFocus) {
            previousFocus.focus();
        }
    }

    openMemberPanel.addEventListener("click", openDrawer);
    closeMemberPanel.addEventListener("click", closeDrawer);
    drawerBackdrop.addEventListener("click", closeDrawer);

    document.addEventListener("keydown", function(event) {
        if (
            event.key === "Escape" &&
            guestDrawer.classList.contains("is-open")
        ) {
            closeDrawer();
        }
    });

    guestDrawer.querySelectorAll("[data-close-drawer]").forEach(link => {
        link.addEventListener("click", closeDrawer);
    });
}
