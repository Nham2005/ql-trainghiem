document.addEventListener("DOMContentLoaded", function () {
    const root = document.getElementById("nvK10DatLich");
    if (!root) return;

    const giaNL = parseInt(root.dataset.giaNl || "0", 10) || 0;
    const giaTE = parseInt(root.dataset.giaTe || "0", 10) || 0;

    const inputNL = document.getElementById("sl_nl");
    const inputTE = document.getElementById("sl_te");
    const valNL = document.getElementById("k10_val_nl");
    const valTE = document.getElementById("k10_val_te");

    const labelNL = document.getElementById("k10_label_nl");
    const sumNL = document.getElementById("k10_sum_nl");
    const rowTE = document.getElementById("k10_row_te");
    const labelTE = document.getElementById("k10_label_te");
    const sumTE = document.getElementById("k10_sum_te");
    const summarySumTE = document.getElementById("k10_summary_sum_te");
    const tamTinhEl = document.getElementById("text_tam_tinh");
    const tongCongEl = document.getElementById("k10_tong_cong");
    const rowGiamGia = document.getElementById("k10_row_giam_gia");
    const labelGiamGia = document.getElementById("k10_label_giam_gia");
    const sumGiamGia = document.getElementById("k10_sum_giam_gia");
    const promoMsg = document.getElementById("k10_promo_msg");
    const promoEligibleCount = document.getElementById("k10_eligible_count");

    const promoInput = document.getElementById("ma_code");
    const promoClear = document.getElementById("k10_promo_clear");
    const promoApply = document.getElementById("k10_promo_apply");
    const btnDoiCa = document.getElementById("k10_btn_doi_ca");
    const slotPicker = document.getElementById("k10_slot_picker");
    const ghiChuInput = document.getElementById("GhiChu");
    const charCountEl = document.getElementById("k10_char_count");
    const checkCircleSvg =
        '<svg class="nv-k10-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
        '<circle cx="12" cy="12" r="9"/><polyline points="8.5 12.5 11 15 15.5 9.5"/>' +
        "</svg>";

    function formatVND(num) {
        return Math.max(0, Math.round(num)).toLocaleString("vi-VN") + "đ";
    }

    function tinhGiamGiaChoVoucher(voucherEl, tamTinh) {
        const loai = voucherEl.dataset.loai || "";
        const phanTram = parseFloat(voucherEl.dataset.phanTram || "0") || 0;
        const soTien = parseFloat(voucherEl.dataset.soTien || "0") || 0;
        const giamToiDa = parseFloat(voucherEl.dataset.giamToiDa || "0") || 0;

        let giam = 0;
        if (loai === "phan_tram" && phanTram > 0) {
            giam = (tamTinh * phanTram) / 100;
            if (giamToiDa > 0) {
                giam = Math.min(giam, giamToiDa);
            }
        } else {
            giam = soTien;
        }
        return Math.min(tamTinh, Math.max(0, Math.round(giam)));
    }

    function capNhatVoucherVaTien() {
        const nl = Math.max(
            1,
            Math.min(30, parseInt(inputNL ? inputNL.value : "1", 10) || 1),
        );
        const te = Math.max(
            0,
            Math.min(30, parseInt(inputTE ? inputTE.value : "0", 10) || 0),
        );

        if (inputNL) inputNL.value = nl;
        if (inputTE) inputTE.value = te;
        if (valNL) valNL.textContent = nl;
        if (valTE) valTE.textContent = te;

        const tienNL = nl * giaNL;
        const tienTE = te * giaTE;
        const tamTinh = tienNL + tienTE;

        if (labelNL) labelNL.textContent = `Người lớn × ${nl}`;
        if (sumNL) sumNL.textContent = formatVND(tienNL);

        if (rowTE) rowTE.style.display = te > 0 ? "flex" : "none";
        if (labelTE) labelTE.textContent = `Trẻ em × ${te}`;
        if (sumTE) sumTE.textContent = formatVND(tienTE);
        if (summarySumTE) summarySumTE.textContent = formatVND(tienTE);

        let codeDangNhap = (promoInput ? promoInput.value : "")
            .trim()
            .toUpperCase();
        let soMaDungDuoc = 0;
        let voucherHopLeDangChon = null;

        document
            .querySelectorAll("[data-k10-voucher]")
            .forEach(function (card) {
                const code = (card.dataset.code || "").toUpperCase();
                const minOrder = parseFloat(card.dataset.minOrder || "0") || 0;
                const chuaBatDau = card.dataset.notStarted === "1";
                const startDate = card.dataset.startDate || "";
                const hetHan = card.dataset.expired === "1";
                const ngungHoatDong = card.dataset.inactive === "1";

                const statusEl = card.querySelector("[data-voucher-status]");
                const reasonEl = card.querySelector("[data-voucher-reason]");

                let lyDoKhoa = "";
                if (ngungHoatDong) {
                    lyDoKhoa = "Chương trình đã tạm ngừng";
                } else if (hetHan) {
                    lyDoKhoa = "Đã hết hạn sử dụng";
                } else if (chuaBatDau) {
                    lyDoKhoa = startDate
                        ? `Áp dụng từ ngày ${startDate}`
                        : "Chưa đến thời gian áp dụng";
                } else if (tamTinh < minOrder) {
                    lyDoKhoa =
                        "Cần thêm " +
                        formatVND(minOrder - tamTinh) +
                        " để áp dụng";
                }

                const duDieuKien = lyDoKhoa === "";
                if (duDieuKien) soMaDungDuoc++;

                card.disabled = !duDieuKien;
                card.classList.toggle("is-eligible", duDieuKien);
                card.classList.toggle("is-locked", !duDieuKien);

                const dangChon = duDieuKien && code === codeDangNhap;
                card.classList.toggle("is-selected", dangChon);

                if (dangChon) {
                    voucherHopLeDangChon = card;
                }

                if (statusEl) {
                    if (!duDieuKien) {
                        statusEl.textContent = "Chưa đủ ĐK";
                    } else if (dangChon) {
                        statusEl.textContent = "Đang dùng";
                    } else {
                        statusEl.textContent = "Dùng ngay";
                    }
                }

                if (reasonEl) {
                    reasonEl.textContent = lyDoKhoa;
                    reasonEl.style.display = lyDoKhoa ? "block" : "none";
                }
            });

        if (promoEligibleCount) {
            promoEligibleCount.textContent = `${soMaDungDuoc} mã dùng được`;
        }

        if (codeDangNhap && !voucherHopLeDangChon) {
            const cardTrung = document.querySelector(
                `[data-k10-voucher][data-code="${codeDangNhap}"]`,
            );
            if (cardTrung && cardTrung.disabled) {
                if (promoInput) promoInput.value = "";
                codeDangNhap = "";
            }
        }

        let soTienGiam = 0;
        if (voucherHopLeDangChon) {
            soTienGiam = tinhGiamGiaChoVoucher(voucherHopLeDangChon, tamTinh);
            const desc = (
                voucherHopLeDangChon.dataset.desc || ""
            ).toLowerCase();
            if (rowGiamGia) rowGiamGia.style.display = "flex";
            if (labelGiamGia)
                labelGiamGia.textContent = `Giảm giá (${codeDangNhap})`;
            if (sumGiamGia)
                sumGiamGia.textContent = "-" + formatVND(soTienGiam);
            if (promoMsg) {
                promoMsg.style.display = "flex";
                promoMsg.style.color = "#15803D";
                promoMsg.innerHTML = `${checkCircleSvg}<span>Áp dụng thành công – ${desc}</span>`;
            }
        } else if (codeDangNhap) {
            if (rowGiamGia) rowGiamGia.style.display = "flex";
            if (labelGiamGia)
                labelGiamGia.textContent = `Mã khuyến mãi (${codeDangNhap})`;
            if (sumGiamGia) sumGiamGia.textContent = "Kiểm tra khi tạo đơn";
            if (promoMsg) {
                promoMsg.style.display = "flex";
                promoMsg.style.color = "#B45309";
                promoMsg.textContent =
                    "Mã nhập tay sẽ được kiểm tra khi tiếp tục thanh toán.";
            }
        } else {
            if (rowGiamGia) rowGiamGia.style.display = "none";
            if (promoMsg) {
                promoMsg.style.display = "none";
                promoMsg.textContent = "";
            }
        }

        if (tongCongEl) {
            tongCongEl.textContent = formatVND(tamTinh - soTienGiam);
        }
    }

    function capNhatCaDangChon() {
        const checked = document.querySelector(
            'input[type="radio"][name="MaLich"]:checked',
        );
        document.querySelectorAll("[data-k10-slot]").forEach(function (row) {
            const radio = row.querySelector(
                'input[type="radio"][name="MaLich"]',
            );
            row.classList.toggle(
                "is-selected",
                Boolean(radio && radio.checked && !radio.disabled),
            );
        });

        if (!checked) return;
        const setText = function (id, val) {
            const el = document.getElementById(id);
            if (el && val) el.textContent = val;
        };
        setText("k10_ca_date", checked.dataset.date);
        setText("k10_ca_time", checked.dataset.time);
        setText("k10_ca_hdv", checked.dataset.hdv);
        setText("k10_ca_seats", checked.dataset.seats);
    }

    document.querySelectorAll(".k10-qty-step").forEach(function (btn) {
        btn.addEventListener("click", function () {
            const target = btn.dataset.target === "te" ? inputTE : inputNL;
            const delta = parseInt(btn.dataset.delta || "0", 10) || 0;
            const minVal = btn.dataset.target === "te" ? 0 : 1;
            if (!target) return;
            target.value = Math.max(
                minVal,
                Math.min(30, (parseInt(target.value || "0", 10) || 0) + delta),
            );
            capNhatVoucherVaTien();
        });
    });

    if (inputNL) inputNL.addEventListener("change", capNhatVoucherVaTien);
    if (inputTE) inputTE.addEventListener("change", capNhatVoucherVaTien);

    document
        .querySelectorAll('input[type="radio"][name="MaLich"]')
        .forEach(function (radio) {
            radio.addEventListener("change", function () {
                capNhatCaDangChon();
                if (slotPicker) slotPicker.classList.add("is-collapsed");
            });
        });

    if (btnDoiCa && slotPicker) {
        btnDoiCa.addEventListener("click", function () {
            slotPicker.classList.toggle("is-collapsed");
        });
    }

    document.querySelectorAll("[data-k10-voucher]").forEach(function (card) {
        card.addEventListener("click", function () {
            if (card.disabled || !promoInput) return;
            const code = (card.dataset.code || "").toUpperCase();
            promoInput.value =
                promoInput.value.trim().toUpperCase() === code ? "" : code;
            capNhatVoucherVaTien();
        });
    });

    if (promoClear && promoInput) {
        promoClear.addEventListener("click", function () {
            promoInput.value = "";
            capNhatVoucherVaTien();
        });
    }

    if (promoApply) {
        promoApply.addEventListener("click", function () {
            if (promoInput)
                promoInput.value = promoInput.value.trim().toUpperCase();
            capNhatVoucherVaTien();
        });
    }

    if (ghiChuInput && charCountEl) {
        const updateCount = () => {
            charCountEl.textContent = `${ghiChuInput.value.length}/500`;
        };
        ghiChuInput.addEventListener("input", updateCount);
        updateCount();
    }

    capNhatVoucherVaTien();
    capNhatCaDangChon();
});
