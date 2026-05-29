// ================================
//  lupa_password.js
//  Golqi Chicken
//  resources/js/auth/lupa_password.js
// ================================

document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("btnKirim").addEventListener("click", kirimKode);
    document.addEventListener("keydown", e => { if (e.key === "Enter") kirimKode(); });
});

async function kirimKode() {
    const email   = document.getElementById("email").value.trim();
    const btn     = document.getElementById("btnKirim");
    const spinner = document.getElementById("spinner");
    const btnText = document.getElementById("btnText");
    const errBox  = document.getElementById("alertError");
    const okBox   = document.getElementById("alertSuccess");

    hideAlert(errBox);
    hideAlert(okBox);

    if (!email) { showAlert(errBox, "Email wajib diisi."); return; }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) { showAlert(errBox, "Format email tidak valid."); return; }

    setLoading(true, btn, spinner, btnText, "Mengirim...");

    try {
        const form = new FormData();
        form.append("email",  email);
        form.append("_token", CSRF_TOKEN); // didefinisikan di blade via <script> inline

        const res  = await fetch(ROUTE_KIRIM, { method: "POST", body: form });
        const data = await res.json();

        if (data.status === "success") {
            showAlert(okBox, "Kode verifikasi telah dikirim ke email kamu.");
            sessionStorage.setItem("reset_email", email);
            setTimeout(() => { window.location.href = ROUTE_VERIFIKASI; }, 1500);
        } else {
            showAlert(errBox, data.message || "Terjadi kesalahan.");
        }
    } catch {
        showAlert(errBox, "Gagal terhubung ke server.");
    } finally {
        setLoading(false, btn, spinner, btnText, "Kirim Kode");
    }
}

function showAlert(el, msg) { el.textContent = msg; el.style.display = "block"; }
function hideAlert(el)      { el.textContent = "";  el.style.display = "none"; }

function setLoading(state, btn, spinner, text, label) {
    btn.disabled          = state;
    spinner.style.display = state ? "block" : "none";
    text.textContent      = label;
}