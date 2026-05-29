// ================================
//  reset_password.js
//  Golqi Chicken
//  resources/js/auth/reset_password.js
// ================================

document.addEventListener("DOMContentLoaded", function () {
    setupToggle("togglePw1", "password");
    setupToggle("togglePw2", "konfirmasi");

    document.getElementById("password").addEventListener("input", function () {
        checkStrength(this.value);
    });

    document.getElementById("btnReset").addEventListener("click", resetPassword);
    document.addEventListener("keydown", e => { if (e.key === "Enter") resetPassword(); });
});

// ======= TOGGLE SHOW/HIDE =======
function setupToggle(toggleId, inputId) {
    const toggle = document.getElementById(toggleId);
    const input  = document.getElementById(inputId);

    toggle.addEventListener("click", function () {
        const isHidden   = input.type === "password";
        input.type       = isHidden ? "text" : "password";
        toggle.className = isHidden
            ? "fa fa-eye-slash toggle-pw"
            : "fa fa-eye toggle-pw";
    });
}

// ======= STRENGTH BAR =======
function checkStrength(pw) {
    const fill  = document.getElementById("strengthFill");
    const label = document.getElementById("strengthLabel");

    let score = 0;
    if (pw.length >= 8)           score++;
    if (/[A-Z]/.test(pw))         score++;
    if (/[0-9]/.test(pw))         score++;
    if (/[^A-Za-z0-9]/.test(pw))  score++;

    const levels = [
        { pct: "0%",   color: "transparent", text: "" },
        { pct: "25%",  color: "#ff6b6b",     text: "Lemah" },
        { pct: "50%",  color: "#ffa94d",     text: "Cukup" },
        { pct: "75%",  color: "#74c0fc",     text: "Kuat" },
        { pct: "100%", color: "#69db7c",     text: "Sangat Kuat" },
    ];

    const lvl             = levels[score] || levels[0];
    fill.style.width      = lvl.pct;
    fill.style.background = lvl.color;
    label.textContent     = lvl.text;
}

// ======= RESET PASSWORD =======
async function resetPassword() {
    const password   = document.getElementById("password").value;
    const konfirmasi = document.getElementById("konfirmasi").value;
    const btn        = document.getElementById("btnReset");
    const spinner    = document.getElementById("spinner");
    const btnText    = document.getElementById("btnText");
    const errBox     = document.getElementById("alertError");
    const okBox      = document.getElementById("alertSuccess");

    hideAlert(errBox);
    hideAlert(okBox);

    if (!password || !konfirmasi) {
        showAlert(errBox, "Semua field wajib diisi."); return;
    }
    if (password.length < 8) {
        showAlert(errBox, "Password minimal 8 karakter."); return;
    }
    if (password !== konfirmasi) {
        showAlert(errBox, "Password dan konfirmasi tidak cocok."); return;
    }

    setLoading(true, btn, spinner, btnText, "Menyimpan...");

    try {
        const form = new FormData();
        form.append("password",   password);
        form.append("konfirmasi", konfirmasi);
        form.append("email",      sessionStorage.getItem("reset_email") || "");
        form.append("_token",     CSRF_TOKEN);

        const res  = await fetch(ROUTE_RESET_SIMPAN, { method: "POST", body: form });
        const data = await res.json();

        if (data.status === "success") {
            showAlert(okBox, "Password berhasil diubah! Mengarahkan ke login...");
            sessionStorage.clear();
            setTimeout(() => { window.location.href = ROUTE_LOGIN; }, 2000);
        } else {
            showAlert(errBox, data.message || "Terjadi kesalahan.");
        }
    } catch {
        showAlert(errBox, "Gagal terhubung ke server.");
    } finally {
        setLoading(false, btn, spinner, btnText, "Simpan Password");
    }
}

function showAlert(el, msg) { el.textContent = msg; el.style.display = "block"; }
function hideAlert(el)      { el.textContent = "";  el.style.display = "none"; }
function setLoading(state, btn, spinner, text, label) {
    btn.disabled          = state;
    spinner.style.display = state ? "block" : "none";
    text.textContent      = label;
}