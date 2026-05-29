// ================================
//  login.js
//  Golqi Chicken
//  resources/js/auth/login.js
// ================================

document.addEventListener("DOMContentLoaded", function () {

    // Toggle show/hide password
    const togglePw = document.getElementById("togglePw");
    const pwInput  = document.getElementById("password");

    togglePw.addEventListener("click", function () {
        const isHidden     = pwInput.type === "password";
        pwInput.type       = isHidden ? "text" : "password";
        togglePw.className = isHidden
            ? "fa fa-eye-slash toggle-pw"
            : "fa fa-eye toggle-pw";
    });

    // Tombol login
    document.getElementById("btnLogin").addEventListener("click", doLogin);

    // Submit dengan Enter
    document.addEventListener("keydown", function (e) {
        if (e.key === "Enter") doLogin();
    });
});

async function doLogin() {
    const email    = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();
    const btn      = document.getElementById("btnLogin");
    const spinner  = document.getElementById("spinner");
    const btnText  = document.getElementById("btnText");
    const errBox   = document.getElementById("alertError");
    const okBox    = document.getElementById("alertSuccess");

    hideAlert(errBox);
    hideAlert(okBox);

    if (!email || !password) {
        showAlert(errBox, "Email dan password wajib diisi.");
        return;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        showAlert(errBox, "Format email tidak valid.");
        return;
    }

    setLoading(true, btn, spinner, btnText);

    try {
        const formData = new FormData();
        formData.append("email",    email);
        formData.append("password", password);
        formData.append("_token",   CSRF_TOKEN); // dari blade

        const res  = await fetch(ROUTE_LOGIN_PROSES, { // dari blade
            method: "POST",
            body: formData
        });

        const data = await res.json();

        if (data.status === "success") {
            showAlert(okBox, data.message);
            setTimeout(() => {
                window.location.href = ROUTE_DASHBOARD; // dari blade
            }, 1000);
        } else {
            showAlert(errBox, data.message);
        }

    } catch (err) {
        showAlert(errBox, "Gagal terhubung ke server. Coba lagi.");
        console.error("Login error:", err);
    } finally {
        setLoading(false, btn, spinner, btnText);
    }
}

// ======= HELPERS =======

function showAlert(el, msg) {
    el.textContent   = msg;
    el.style.display = "block";
}

function hideAlert(el) {
    el.textContent   = "";
    el.style.display = "none";
}

function setLoading(isLoading, btn, spinner, btnText) {
    btn.disabled          = isLoading;
    spinner.style.display = isLoading ? "block" : "none";
    btnText.textContent   = isLoading ? "Masuk..." : "Login";
}