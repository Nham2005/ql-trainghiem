document.addEventListener("DOMContentLoaded", function () {
    // 1. Thanh 4 tab cố định: bấm lướt mượt xuống khu vực & tự active khi cuộn
    const thanhTab = document.getElementById("thanh-tab-chitiet");
    const danhSachTab = document.querySelectorAll("#thanh-tab-chitiet .tab-nv");
    const danhSachMuc = document.querySelectorAll(".khu-vuc-tab");

    function layChieuCaoHeaderVaTab() {
        const header = document.querySelector("header");
        const hHeader = header ? header.offsetHeight : 80;
        const hTab = thanhTab ? thanhTab.offsetHeight : 44;
        return hHeader + hTab;
    }

    function kichHoatTab(targetId) {
        danhSachTab.forEach((tab) => {
            const isMatch = tab.getAttribute("data-target") === targetId;
            tab.classList.toggle("active", isMatch);
            if (isMatch && thanhTab) {
                tab.scrollIntoView({
                    behavior: "smooth",
                    block: "nearest",
                    inline: "center",
                });
            }
        });
    }

    danhSachTab.forEach((tab) => {
        tab.addEventListener("click", function (e) {
            e.preventDefault();
            const targetId = this.getAttribute("data-target");
            const mucDich = document.getElementById(targetId);
            if (!mucDich) return;

            kichHoatTab(targetId);

            // Chỗ 1: tính vị trí đích khi bấm tab
            const chieuCaoTab = layChieuCaoHeaderVaTab();
            const viTriDich =
                mucDich.getBoundingClientRect().top +
                window.scrollY -
                chieuCaoTab -
                20;

            window.scrollTo({
                top: Math.max(0, viTriDich),
                behavior: "smooth",
            });
        });
    });

    function capNhatTabKhiCuon() {
        if (!danhSachMuc.length) return;
        // Chỗ 2: tính mốc kiểm tra khi đang cuộn trang
        const chieuCaoTab = layChieuCaoHeaderVaTab();
        const mocKiemTra = chieuCaoTab + 45;

        let idHienTai = danhSachMuc[0].getAttribute("id");

        danhSachMuc.forEach((muc) => {
            const topSoVoiManHinh = muc.getBoundingClientRect().top;
            if (topSoVoiManHinh <= mocKiemTra) {
                idHienTai = muc.getAttribute("id");
            }
        });

        if (
            window.innerHeight + window.scrollY >=
            document.documentElement.scrollHeight - 10
        ) {
            idHienTai = danhSachMuc[danhSachMuc.length - 1].getAttribute("id");
        }

        kichHoatTab(idHienTai);
    }

    window.addEventListener("scroll", capNhatTabKhiCuon, { passive: true });
    capNhatTabKhiCuon();

    // 2. Nút Chia sẻ
    const btnChiaSe = document.getElementById("btn-chia-se");
    if (btnChiaSe) {
        btnChiaSe.addEventListener("click", function () {
            navigator.clipboard?.writeText(window.location.href);
            const label = this.querySelector(".nhan-chia-se");
            if (label) {
                const goc = label.textContent;
                label.textContent = "Đã sao chép";
                setTimeout(() => {
                    label.textContent = goc;
                }, 2000);
            }
        });
    }

    // 3. Nút Yêu thích (đồng bộ với localStorage từ trang chủ)
    function layKhoaYeuThich(userKey) {
        return "nv_yeu_thich_" + (userKey || "guest");
    }

    function layDanhSachYeuThich(loggedIn, userKey) {
        if (!loggedIn) return [];
        try {
            const ds = JSON.parse(
                localStorage.getItem(layKhoaYeuThich(userKey)) || "[]",
            );
            return Array.isArray(ds) ? ds.map(String) : [];
        } catch (e) {
            return [];
        }
    }

    function luuDanhSachYeuThich(loggedIn, userKey, ids) {
        if (!loggedIn) return;
        localStorage.setItem(layKhoaYeuThich(userKey), JSON.stringify(ids));
    }

    function capNhatTrangThaiTim(btn, daThich, inactiveTextClass, toggleBorder) {
        if (!btn) return;
        btn.classList.toggle("text-[#9E1B1B]", daThich);
        btn.classList.toggle(inactiveTextClass, !daThich);
        if (toggleBorder) {
            btn.classList.toggle("border-[#9E1B1B]", daThich);
            btn.classList.toggle("border-stone-200", !daThich);
        }
        btn.setAttribute("aria-pressed", daThich ? "true" : "false");

        const svg = btn.querySelector("svg");
        if (svg) {
            svg.setAttribute("fill", daThich ? "#9E1B1B" : "none");
            svg.setAttribute("stroke", daThich ? "#9E1B1B" : "currentColor");
        }
    }

    function dongBoTatCaNutYeuThich() {
        const btnYeuThich = document.getElementById("btn-yeu-thich");
        if (btnYeuThich) {
            const expId = String(btnYeuThich.dataset.expId || "");
            const loggedIn = btnYeuThich.dataset.loggedIn === "1";
            const userKey = btnYeuThich.dataset.userKey || "guest";
            const likedIds = layDanhSachYeuThich(loggedIn, userKey);
            capNhatTrangThaiTim(
                btnYeuThich,
                expId !== "" && likedIds.includes(expId),
                "text-stone-700",
                true,
            );
        }

        document.querySelectorAll(".btn-similar-fav").forEach((btn) => {
            const expId = String(btn.dataset.similarFavId || "");
            const loggedIn = btn.dataset.loggedIn === "1";
            const userKey = btn.dataset.userKey || "guest";
            const likedIds = layDanhSachYeuThich(loggedIn, userKey);
            capNhatTrangThaiTim(
                btn,
                expId !== "" && likedIds.includes(expId),
                "text-stone-500",
                false,
            );
        });
    }

    function daoTrangThaiYeuThich(event, expId, loggedIn, userKey) {
        if (
            typeof window.yeuCauDangNhap === "function" &&
            !window.yeuCauDangNhap(event, "lưu trải nghiệm yêu thích")
        ) {
            return;
        }
        if (!loggedIn || !expId) return;

        let likedIds = layDanhSachYeuThich(loggedIn, userKey);
        if (likedIds.includes(expId)) {
            likedIds = likedIds.filter((item) => item !== expId);
        } else {
            likedIds.push(expId);
        }

        luuDanhSachYeuThich(loggedIn, userKey, likedIds);
        dongBoTatCaNutYeuThich();
    }

    const btnYeuThich = document.getElementById("btn-yeu-thich");
    if (btnYeuThich) {
        btnYeuThich.addEventListener("click", function (e) {
            daoTrangThaiYeuThich(
                e,
                String(this.dataset.expId || ""),
                this.dataset.loggedIn === "1",
                this.dataset.userKey || "guest",
            );
        });
    }

    document.querySelectorAll(".btn-similar-fav").forEach((btn) => {
        btn.addEventListener("click", function (e) {
            e.preventDefault();
            e.stopPropagation();
            daoTrangThaiYeuThich(
                e,
                String(this.dataset.similarFavId || ""),
                this.dataset.loggedIn === "1",
                this.dataset.userKey || "guest",
            );
        });
    });

    dongBoTatCaNutYeuThich();
    window.addEventListener("pageshow", dongBoTatCaNutYeuThich);

    // 4. Nút Xem thêm đánh giá
    const btnXemThemDG = document.getElementById("btn-xem-them-danh-gia");
    if (btnXemThemDG) {
        btnXemThemDG.addEventListener("click", function () {
            const dangMoRong = this.dataset.moRong === "1";
            const tong = this.dataset.tong || "";
            document.querySelectorAll(".item-danh-gia-an").forEach((el) => {
                el.classList.toggle("hidden", dangMoRong);
            });
            this.dataset.moRong = dangMoRong ? "0" : "1";
            this.textContent = dangMoRong
                ? `Xem tất cả đánh giá (${tong})`
                : "Thu gọn đánh giá";
        });
    }

    // 5. Khung đặt vé tương tác
    const khung = document.getElementById("khung-dat-ve-chitiet");
    if (!khung) return;

    const dsLich = JSON.parse(khung.dataset.lich || "[]");
    const giaNL = parseInt(khung.dataset.giaNguoiLon || "0", 10);
    const giaTE = parseInt(khung.dataset.giaTreEm || "0", 10);

    let ngayDangChon =
        khung.dataset.ngayMacDinh || new Date().toISOString().slice(0, 10);
    let maLichDangChon = null;
    let soNL = 2;
    let soTE = 0;

    const partsMacDinh = ngayDangChon.split("-");
    let namHienTai = parseInt(partsMacDinh[0], 10);
    let thangHienTai = parseInt(partsMacDinh[1], 10) - 1;

    const mapTrangThaiNgay = new Map();
    dsLich.forEach((item) => {
        const hienTai = mapTrangThaiNgay.get(item.ngay);
        if (item.cho_phep_dat) {
            mapTrangThaiNgay.set(item.ngay, "con_cho");
        } else if (!hienTai) {
            mapTrangThaiNgay.set(item.ngay, "het_cho");
        }
    });

    function formatTien(so) {
        return so.toLocaleString("vi-VN") + "đ";
    }

    function veLichThang() {
        const tieuDe = document.getElementById("tieu-de-thang");
        const luoi = document.getElementById("luoi-lich-thang");
        if (!tieuDe || !luoi) return;

        const mmTieuDe = String(thangHienTai + 1).padStart(2, "0");
        tieuDe.textContent = `Tháng ${mmTieuDe}/${namHienTai}`;
        luoi.innerHTML = "";

        const ngayDauThang = new Date(namHienTai, thangHienTai, 1);
        let thuDau = ngayDauThang.getDay();
        thuDau = thuDau === 0 ? 6 : thuDau - 1;

        const soNgayTrongThang = new Date(
            namHienTai,
            thangHienTai + 1,
            0,
        ).getDate();

        for (let i = 0; i < thuDau; i++) {
            luoi.innerHTML += "<div></div>";
        }

        for (let d = 1; d <= soNgayTrongThang; d++) {
            const mm = String(thangHienTai + 1).padStart(2, "0");
            const dd = String(d).padStart(2, "0");
            const chuoiNgay = `${namHienTai}-${mm}-${dd}`;
            const ttNgay = mapTrangThaiNgay.get(chuoiNgay);
            const dangChon = chuoiNgay === ngayDangChon;

            const btn = document.createElement("button");
            btn.type = "button";
            btn.className =
                "o-ngay-lich " +
                (ttNgay ? "o-ngay-co-lich " : "text-stone-400 ") +
                (dangChon ? "o-ngay-dang-chon" : "");
            btn.textContent = d;

            if (ttNgay) {
                const dot = document.createElement("span");
                dot.className =
                    "cham-xanh-lich " +
                    (ttNgay === "het_cho" ? "!bg-stone-400" : "");
                btn.appendChild(dot);
                btn.addEventListener("click", () => {
                    ngayDangChon = chuoiNgay;
                    const caTrongNgay = dsLich.find(
                        (c) => c.ngay === chuoiNgay && c.cho_phep_dat,
                    );
                    if (caTrongNgay) maLichDangChon = caTrongNgay.ma_lich;
                    veLichThang();
                    veDanhSachCa();
                });
            }
            luoi.appendChild(btn);
        }
    }

    function veDanhSachCa() {
        const hopCa = document.getElementById("danh-sach-ca");
        const nhanNgay = document.getElementById("nhan-ngay-dang-chon");
        if (!hopCa || !nhanNgay) return;

        if (dsLich.length === 0) {
            nhanNgay.textContent = "Chưa có lịch";
            hopCa.innerHTML =
                '<p class="text-xs text-stone-400">Chưa có ca tổ chức cho trải nghiệm này.</p>';
            return;
        }

        if (!maLichDangChon) {
            const caMacDinh =
                dsLich.find((c) => c.ngay === ngayDangChon && c.cho_phep_dat) ||
                dsLich.find((c) => c.cho_phep_dat);
            maLichDangChon = caMacDinh ? caMacDinh.ma_lich : null;
        }

        const caDangChonObj = dsLich.find((c) => c.ma_lich === maLichDangChon);
        nhanNgay.textContent = caDangChonObj
            ? caDangChonObj.ngay_hien_thi
            : `${dsLich.length} ca tổ chức`;

        const inputMaLich = document.getElementById("input-ma-lich");
        if (inputMaLich) inputMaLich.value = maLichDangChon || "";

        hopCa.innerHTML = "";
        hopCa.className = "space-y-2 max-h-[260px] overflow-y-auto pr-1";

        dsLich.forEach((ca) => {
            const hetCho = !ca.cho_phep_dat;
            const isSelected = ca.ma_lich === maLichDangChon && !hetCho;

            const badgeClass = hetCho
                ? "bg-stone-100 text-stone-400 border border-stone-200"
                : "bg-emerald-50 text-emerald-700 border border-emerald-200";

            const moTaPhu = hetCho
                ? `HDV: ${ca.ten_hdv} · đã kín chỗ`
                : `HDV: ${ca.ten_hdv} · còn ${ca.so_cho_con} chỗ`;

            const div = document.createElement("div");
            div.className = `the-ca-item flex items-center justify-between ${hetCho ? "het-cho" : ""} ${isSelected ? "dang-chon" : ""}`;
            div.innerHTML = `
                <div class="flex items-center gap-2.5">
                    <span class="w-3.5 h-3.5 rounded-full border-2 flex items-center justify-center shrink-0 ${isSelected ? "border-[#9E1B1B]" : "border-stone-300"}">
                        ${isSelected ? '<span class="w-1.5 h-1.5 rounded-full bg-[#9E1B1B]"></span>' : ""}
                    </span>
                    <div>
                        <p class="text-xs font-bold ${hetCho ? "text-stone-400" : "text-stone-900"}">
                            ${ca.gio_bat_dau} – ${ca.gio_ket_thuc}
                            <span class="font-normal text-[11px] text-stone-400 ml-1">(${ca.ngay_ngan})</span>
                        </p>
                        <p class="text-[11px] ${hetCho ? "text-stone-400" : "text-stone-500"}">${moTaPhu}</p>
                    </div>
                </div>
                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full shrink-0 ${badgeClass}">
                    ${hetCho ? "• Hết chỗ" : "• Còn chỗ"}
                </span>
            `;

            if (!hetCho) {
                div.addEventListener("click", () => {
                    maLichDangChon = ca.ma_lich;
                    ngayDangChon = ca.ngay;
                    const p = ca.ngay.split("-");
                    namHienTai = parseInt(p[0], 10);
                    thangHienTai = parseInt(p[1], 10) - 1;
                    if (inputMaLich) inputMaLich.value = maLichDangChon;
                    veLichThang();
                    veDanhSachCa();
                });
            }
            hopCa.appendChild(div);
        });
    }

    function capNhatTien() {
        document.getElementById("so-nguoi-lon").textContent = soNL;
        document.getElementById("so-tre-em").textContent = soTE;
        document.getElementById("input-so-nl").value = soNL;
        document.getElementById("input-so-te").value = soTE;

        const tienNL = soNL * giaNL;
        const tienTE = soTE * giaTE;

        document.getElementById("dong-tinh-nl").textContent =
            `${soNL} × ${formatTien(giaNL)}`;
        document.getElementById("tien-nl").textContent = formatTien(tienNL);

        const khungTE = document.getElementById("khung-tinh-te");
        if (soTE > 0) {
            khungTE.classList.remove("hidden");
            document.getElementById("dong-tinh-te").textContent =
                `${soTE} × ${formatTien(giaTE)}`;
            document.getElementById("tien-te").textContent = formatTien(tienTE);
        } else {
            khungTE.classList.add("hidden");
        }

        document.getElementById("tong-tam-tinh").textContent = formatTien(
            tienNL + tienTE,
        );
    }

    document
        .getElementById("btn-thang-truoc")
        ?.addEventListener("click", () => {
            thangHienTai--;
            if (thangHienTai < 0) {
                thangHienTai = 11;
                namHienTai--;
            }
            veLichThang();
        });

    document.getElementById("btn-thang-sau")?.addEventListener("click", () => {
        thangHienTai++;
        if (thangHienTai > 11) {
            thangHienTai = 0;
            namHienTai++;
        }
        veLichThang();
    });

    document.querySelectorAll(".btn-thay-doi-khach").forEach((btn) => {
        btn.addEventListener("click", () => {
            const loai = btn.dataset.loai;
            const delta = parseInt(btn.dataset.delta, 10);
            if (loai === "nl") soNL = Math.max(1, Math.min(20, soNL + delta));
            if (loai === "te") soTE = Math.max(0, Math.min(15, soTE + delta));
            capNhatTien();
        });
    });

    veLichThang();
    veDanhSachCa();
    capNhatTien();

    // 6. Chặn submit form đặt lịch khi chưa đăng nhập & mở popup "Yêu cầu đăng nhập"
    const daDangNhap = khung.dataset.daDangNhap === "1";
    const formDatLich = document.getElementById("form-dat-lich");
    const btnDatLichNgay = document.getElementById("btn-dat-lich-ngay");
    const modalDangNhap = document.getElementById("modal-yeu-cau-dang-nhap");
    const btnDongModal = document.getElementById("btn-dong-modal-dang-nhap");
    const linkDangNhapNgay = document.getElementById("link-dang-nhap-ngay");

    function capNhatLinkDangNhapDatLich() {
        if (!formDatLich || !linkDangNhapNgay) return;

        const actionUrl = formDatLich.getAttribute("action") || "";
        const params = new URLSearchParams({
            MaLich: document.getElementById("input-ma-lich")?.value || "",
            SLNguoiLon:
                document.getElementById("input-so-nl")?.value || String(soNL),
            SLTreEm:
                document.getElementById("input-so-te")?.value || String(soTE),
        });

        const urlDatLich = `${actionUrl}?${params.toString()}`;
        const baseHref =
            linkDangNhapNgay.dataset.baseHref ||
            (linkDangNhapNgay.getAttribute("href") || "/dang-nhap").split(
                "?",
            )[0];

        linkDangNhapNgay.setAttribute(
            "href",
            `${baseHref}?redirect=${encodeURIComponent(urlDatLich)}`,
        );
    }

    function moModalDangNhap() {
        if (!modalDangNhap) return;
        capNhatLinkDangNhapDatLich();
        modalDangNhap.classList.remove("hidden");
        modalDangNhap.classList.add("flex");
    }

    function dongModalDangNhap() {
        if (!modalDangNhap) return;
        modalDangNhap.classList.add("hidden");
        modalDangNhap.classList.remove("flex");
    }

    function xuLyChanChuaDangNhap(e) {
        if (!daDangNhap) {
            e.preventDefault();
            moModalDangNhap();
            return true;
        }
        return false;
    }

    btnDatLichNgay?.addEventListener("click", xuLyChanChuaDangNhap);
    formDatLich?.addEventListener("submit", xuLyChanChuaDangNhap);

    btnDongModal?.addEventListener("click", dongModalDangNhap);

    modalDangNhap?.addEventListener("click", function (e) {
        if (e.target === modalDangNhap) {
            dongModalDangNhap();
        }
    });

    document.addEventListener("keydown", function (e) {
        if (
            e.key === "Escape" &&
            modalDangNhap &&
            !modalDangNhap.classList.contains("hidden")
        ) {
            dongModalDangNhap();
        }
    });
});
