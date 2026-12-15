document.addEventListener("DOMContentLoaded", function () {
    const ticketEl = document.getElementById("nv-ve-dien-tu");
    if (!ticketEl) return;

    const maVe = ticketEl.dataset.maVe || "";
    const qrContainer = document.getElementById("nv-qr-checkin");

    // Sinh mã QR nếu thư viện QRCode có sẵn, fallback sang ảnh QR nếu chưa tải thư viện
    if (qrContainer && maVe) {
        if (typeof window.QRCode === "function") {
            qrContainer.innerHTML = "";
            new window.QRCode(qrContainer, {
                text: maVe,
                width: 140,
                height: 140,
                colorDark: "#1c1917",
                colorLight: "#ffffff",
                correctLevel: window.QRCode.CorrectLevel.M,
            });
        } else if (!qrContainer.querySelector("img")) {
            const img = document.createElement("img");
            img.alt = "Mã QR vé " + maVe;
            img.src =
                "https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=" +
                encodeURIComponent(maVe);
            qrContainer.appendChild(img);
        }
    }

    // Nút Tải vé (PDF)
    const btnTaiVe = document.getElementById("btn-tai-ve-pdf");
    if (btnTaiVe) {
        btnTaiVe.addEventListener("click", function () {
            window.print();
        });
    }

    // Nút Gửi lại email
    const btnGuiLaiEmail = document.getElementById("btn-gui-lai-email");
    const thongBaoEmail = document.getElementById("nv-email-feedback");
    if (btnGuiLaiEmail) {
        btnGuiLaiEmail.addEventListener("click", async function () {
            const url = btnGuiLaiEmail.dataset.url;
            const csrf =
                document
                    .querySelector('meta[name="csrf-token"]')
                    ?.getAttribute("content") || "";

            if (!url) return;

            btnGuiLaiEmail.disabled = true;
            const originalText = btnGuiLaiEmail.textContent.trim();
            btnGuiLaiEmail.textContent = "Đang gửi...";

            try {
                const res = await fetch(url, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": csrf,
                        Accept: "application/json",
                        "Content-Type": "application/json",
                    },
                });
                const data = await res.json().catch(() => ({}));

                if (res.ok) {
                    if (thongBaoEmail) {
                        thongBaoEmail.textContent =
                            data.message ||
                            "Đã gửi lại vé điện tử tới email của bạn.";
                        thongBaoEmail.classList.remove("hidden");
                    }
                } else {
                    alert(data.message || "Không thể gửi lại email lúc này.");
                }
            } catch (e) {
                alert("Có lỗi kết nối khi gửi lại email.");
            } finally {
                btnGuiLaiEmail.disabled = false;
                btnGuiLaiEmail.textContent = originalText;
            }
        });
    }
});
