// =====================================================
// SHOW / HIDE PASSWORD
// =====================================================

function togglePassword() {

    const password = document.getElementById("password");
    const icon = document.getElementById("iconPassword");

    if (!password || !icon) return;

    if (password.type === "password") {
        password.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        password.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}


// =====================================================
// PILIH ROLE LOGIN
// =====================================================

function pilihRole(role) {

    document.getElementById("role").value = role;

    const btnMahasiswa = document.getElementById("btnMahasiswa");
    const btnAdmin = document.getElementById("btnAdmin");

    btnMahasiswa.classList.remove("active");
    btnAdmin.classList.remove("active");

    if (role === "mahasiswa") {
        btnMahasiswa.classList.add("active");
    } else {
        btnAdmin.classList.add("active");
    }

}


// =====================================================
// ANIMASI LOGIN BUTTON
// =====================================================

const loginButton = document.querySelector(".btn-login");

if (loginButton) {

    loginButton.addEventListener("mouseenter", function () {

        this.style.transform = "translateY(-3px)";

    });

    loginButton.addEventListener("mouseleave", function () {

        this.style.transform = "translateY(0px)";

    });

}


// =====================================================
// VALIDASI & LOADING LOGIN
// =====================================================

const form = document.querySelector("form");

if (form && loginButton) {

    form.addEventListener("submit", function (e) {

        const username = document.querySelector("input[name='username']").value.trim();
        const password = document.querySelector("input[name='password']").value.trim();

        if (username === "" || password === "") {

            e.preventDefault();

            alert("Username dan Password wajib diisi.");

            return;

        }

        loginButton.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Memproses...
        `;

        loginButton.disabled = true;

    });

}


// =====================================================
// ANIMASI CARD LOGIN
// =====================================================

window.addEventListener("load", () => {

    const card = document.querySelector(".login-card");

    if (card) {
        card.style.opacity = "1";
        card.style.transform = "translateY(0)";
    }

});