// ================================
//  verifikasi_email.js
//  Golqi Chicken
//  resources/js/auth/verifikasi_email.js
// ================================

let countdownInterval;

document.addEventListener("DOMContentLoaded", function () {
    setupOTP();
    startCountdown(60);
    document.getElementById("btnVerif").addEventListener("click", verifikasi);
    document.getElementById("btnResend").addEventListener("click", resendKode);
});

// ======= OTP AUTO-FOCUS =======
function setupOTP() {
    const boxes = document.querySelectorAll(".otp-box");

    boxes.forEach((box, i) => {
        box.addEventListener("input", function () {
            this.value = this.value.replace(/[^0-9]/g, "");
            if (this.value && i < boxes.length - 1) {
                boxes[i + 1].focus();
            }
        });

        box.addEventListener("keydown", function (e) {
            if (e.key === "Backspace" && !this.value && i > 0) {
                boxes[i - 1].focus();
            }
            if (e.key === "Enter") verifikasi();
        });

        box.addEventListener("paste", function (e) {
            e.preventDefault();
            const text = e.clipboardData.getData("text").replace(/\D/g, "").slice(0, 6);
            [...text].forEach((char, idx) => {
                if (boxes[idx]) boxes[idx].value = char;
            });
            if (boxes[text.length - 1]) boxes[text.length - 1].focus();
        });
    });
}

// ======= COUNTDOWN =======
function startCountdown(seconds) {
    const timerText = document.getElementById("timerText");
    const countdown = document.getElementById("countdown");
    const btnResend = document.getElementById("btnResend");

    timerText.style.display = "inline";
    btnResend.classList.add("hidden");
    countdown.textContent = seconds;

    clearInterval(countdownInterval);
    countdownInterval = setInterval(() => {
        seconds--;
        countdown.textContent = seconds;
        if (seconds <= 0) {
            clearInterval(countdownInterval);
            timerText.style.display = "none";
            btnResend.classList.remove("hidden");
        }
    }, 1000);
}

// ======= VERIFIKASI =======
async function verifikasi() {
    const boxes   = document.querySelectorAll(".otp-box");
    const kode    = [...boxes].map(b => b.value).join("");
    const btn     = document.getElementById("btnVerif");
    const spinner = document.getElementById("spinner");
    const btnText = document.getElementById("btnText");
    const errBox  = document.getElementById("alertError");
    const okBox   = document.getElementById("alertSuccess");

    hideAlert(errBox);
    hideAlert(okBox);

    if (kode.length < 6) {
        showAlert(errBox, "Masukkan 6 digit kode verifikasi.");
        return;
    }

    setLoading(true, btn, spinner, btnText, "Memverifikasi...");

    try {
        const form = new FormData();
        form.append("kode",   kode);
        form.append("email",  sessionStorage.getItem("reset_email") || "");
        form.append("_token", CSRF_TOKEN);

        const res  = await fetch(ROUTE_VERIFIKASI_KIRIM, { method: "POST", body: form });
        const data = await res.json();

        if (data.status === "success") {
            showAlert(okBox, "Kode valid! Mengarahkan ke reset password...");
            sessionStorage.setItem("otp_verified", "1");
            setTimeout(() => { window.location.href = ROUTE_RESET; }, 1500);
        } else {
            showAlert(errBox, data.message || "Kode tidak valid.");
        }
    } catch {
        showAlert(errBox, "Gagal terhubung ke server.");
    } finally {
        setLoading(false, btn, spinner, btnText, "Verifikasi");
    }
}

// ======= KIRIM ULANG =======
async function resendKode() {
    const email  = sessionStorage.getItem("reset_email") || "";
    const errBox = document.getElementById("alertError");
    const okBox  = document.getElementById("alertSuccess");

    hideAlert(errBox);
    hideAlert(okBox);

    try {
        const form = new FormData();
        form.append("email",  email);
        form.append("_token", CSRF_TOKEN);

        const res  = await fetch(ROUTE_KIRIM, { method: "POST", body: form });
        const data = await res.json();

        if (data.status === "success") {
            showAlert(okBox, "Kode baru telah dikirim.");
            startCountdown(60);
            document.querySelectorAll(".otp-box").forEach(b => b.value = "");
            document.querySelector(".otp-box").focus();
        } else {
            showAlert(errBox, data.message || "Gagal mengirim ulang kode.");
        }
    } catch {
        showAlert(errBox, "Gagal mengirim ulang kode.");
    }
}

function showAlert(el, msg) { el.textContent = msg; el.style.display = "block"; }
function hideAlert(el)      { el.textContent = "";  el.style.display = "none"; }
function setLoading(state, btn, spinner, text, label) {
    btn.disabled          = state;
    spinner.style.display = state ? "block" : "none";
    text.textContent      = label;
}