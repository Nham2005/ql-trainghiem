(function () {
    var TEN_THANG = ['Tháng 1','Tháng 2','Tháng 3','Tháng 4','Tháng 5','Tháng 6',
                     'Tháng 7','Tháng 8','Tháng 9','Tháng 10','Tháng 11','Tháng 12'];
    var TEN_THU   = ['CN','T2','T3','T4','T5','T6','T7'];

    /* ── Custom date picker ── */
    document.querySelectorAll('.ngay-picker').forEach(function (wrap) {
        var btn    = wrap.querySelector('.ngay-picker__btn');
        var label  = wrap.querySelector('.ngay-picker__label');
        var input  = wrap.querySelector('input[type="hidden"]');
        var popup  = wrap.querySelector('.ngay-picker__popup');
        var now    = new Date();
        var hienThi = { nam: now.getFullYear(), thang: now.getMonth() };
        var daChon  = input.value ? parseYMD(input.value) : null;

        // Mở / đóng
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var isOpen = wrap.hasAttribute('data-open');
            dongTatCa();
            if (!isOpen) {
                if (daChon) { hienThi.nam = daChon.getFullYear(); hienThi.thang = daChon.getMonth(); }
                render();
                wrap.setAttribute('data-open', '');
                btn.setAttribute('aria-expanded', 'true');
                popup.setAttribute('aria-hidden', 'false');
            }
        });

        function render() {
            var nam = hienThi.nam, thang = hienThi.thang;
            var ngayDau = new Date(nam, thang, 1);
            var ngayCuoi = new Date(nam, thang + 1, 0);
            // Thứ 2 là đầu tuần (0=CN → index 6, 1=T2 → index 0)
            var batDau = (ngayDau.getDay() + 6) % 7;

            var html = '<div class="ndp-header">';
            html += '<button type="button" class="ndp-title" data-chon-thang>';
            html += TEN_THANG[thang] + ' ' + nam;
            html += '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>';
            html += '</button>';
            html += '<div class="ndp-nav">';
            html += '<button type="button" data-prev title="Tháng trước"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg></button>';
            html += '<button type="button" data-next title="Tháng sau"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg></button>';
            html += '</div></div>';

            html += '<div class="ndp-grid">';
            ['T2','T3','T4','T5','T6','T7','CN'].forEach(function(t){ html += '<div class="ndp-dow">'+t+'</div>'; });

            // Ô trống đầu
            for (var i = 0; i < batDau; i++) html += '<div class="ndp-day other-month"></div>';

            for (var d = 1; d <= ngayCuoi.getDate(); d++) {
                var ngay = new Date(nam, thang, d);
                var cls  = 'ndp-day';
                if (laHom(ngay, new Date())) cls += ' today';
                if (daChon && laHom(ngay, daChon)) cls += ' selected';
                html += '<div class="' + cls + '" data-ngay="' + toYMD(ngay) + '">' + d + '</div>';
            }

            // Ô trống cuối
            var cuoi = (batDau + ngayCuoi.getDate()) % 7;
            if (cuoi > 0) for (var j = cuoi; j < 7; j++) html += '<div class="ndp-day other-month"></div>';

            html += '</div>';
            html += '<div class="ndp-footer">';
            html += '<button type="button" class="ndp-xoa">Xóa</button>';
            html += '<button type="button" class="ndp-homnay">Hôm nay</button>';
            html += '</div>';

            popup.innerHTML = html;

            // Sự kiện
            popup.querySelectorAll('[data-ngay]').forEach(function (el) {
                el.addEventListener('click', function () {
                    chon(el.dataset.ngay);
                });
            });
            var prevBtn = popup.querySelector('[data-prev]');
            var nextBtn = popup.querySelector('[data-next]');
            if (prevBtn) prevBtn.addEventListener('click', function () { diChuyen(-1); });
            if (nextBtn) nextBtn.addEventListener('click', function () { diChuyen(1); });
            var xoaBtn = popup.querySelector('.ndp-xoa');
            var homNayBtn = popup.querySelector('.ndp-homnay');
            if (xoaBtn) xoaBtn.addEventListener('click', function () { chon(''); });
            if (homNayBtn) homNayBtn.addEventListener('click', function () { chon(toYMD(new Date())); });
        }

        function chon(ymd) {
            input.value = ymd;
            daChon = ymd ? parseYMD(ymd) : null;
            if (daChon) {
                var d = daChon;
                label.textContent = pad(d.getDate())+'/'+pad(d.getMonth()+1)+'/'+d.getFullYear();
                btn.classList.add('has-value');
            } else {
                label.textContent = wrap.dataset.name === 'tu_ngay' ? 'Từ ngày' : 'Đến ngày';
                btn.classList.remove('has-value');
            }
            dongTatCa();
            // Tự submit form sau khi chọn ngày
            var formLoc = document.getElementById('form-loc');
            if (formLoc) formLoc.submit();
        }

        function diChuyen(delta) {
            hienThi.thang += delta;
            if (hienThi.thang < 0)  { hienThi.thang = 11; hienThi.nam--; }
            if (hienThi.thang > 11) { hienThi.thang = 0;  hienThi.nam++; }
            render();
        }
    });

    /* ── Custom dropdown ── */
    document.querySelectorAll('.cus-select').forEach(function (wrap) {
        var btn   = wrap.querySelector('.cus-select__btn');
        var list  = wrap.querySelector('.cus-select__list');
        var label = wrap.querySelector('.cus-select__label');
        var input = wrap.querySelector('input[type="hidden"]');

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var isOpen = wrap.hasAttribute('data-open');
            dongTatCa();
            if (!isOpen) { wrap.setAttribute('data-open',''); btn.setAttribute('aria-expanded','true'); }
        });
        list.querySelectorAll('.cus-select__item').forEach(function (item) {
            item.addEventListener('click', function () {
                list.querySelectorAll('.cus-select__item').forEach(function(el){ el.classList.remove('is-selected'); });
                item.classList.add('is-selected');
                label.textContent = item.textContent.trim();
                input.value = item.dataset.value;
                dongTatCa();
                var formLoc = document.getElementById('form-loc');
                if (formLoc) formLoc.submit();
            });
        });
    });

    /* Validate khoảng ngày */
    function kiemTraNgay() {
        var tu  = document.querySelector('.ngay-picker[data-name="tu_ngay"] input[type="hidden"]');
        var den = document.querySelector('.ngay-picker[data-name="den_ngay"] input[type="hidden"]');
        var loi = document.getElementById('ngay-loi');
        if (!loi) return true;
        if (tu && tu.value && den && den.value && tu.value > den.value) {
            loi.classList.add('hien'); return false;
        }
        loi.classList.remove('hien'); return true;
    }
    var formLoc = document.getElementById('form-loc');
    if (formLoc) {
        formLoc.addEventListener('submit', function (e) {
            if (!kiemTraNgay()) e.preventDefault();
        });
    }
    // Validate mỗi khi chọn ngày
    document.querySelectorAll('.ngay-picker').forEach(function (w) {
        w.querySelector('input[type="hidden"]').addEventListener('change', kiemTraNgay);
    });
    document.addEventListener('click', dongTatCa);

    function dongTatCa() {
        document.querySelectorAll('.cus-select[data-open]').forEach(function (el) {
            el.removeAttribute('data-open');
            el.querySelector('.cus-select__btn').setAttribute('aria-expanded','false');
        });
        document.querySelectorAll('.ngay-picker[data-open]').forEach(function (el) {
            el.removeAttribute('data-open');
            el.querySelector('.ngay-picker__btn').setAttribute('aria-expanded','false');
            el.querySelector('.ngay-picker__popup').setAttribute('aria-hidden','true');
        });
    }

    // Giữ popup mở khi click bên trong
    document.querySelectorAll('.ngay-picker__popup').forEach(function (p) {
        p.addEventListener('click', function (e) { e.stopPropagation(); });
    });

    /* ── Helpers ── */
    function laHom(a, b) {
        return a.getFullYear()===b.getFullYear() && a.getMonth()===b.getMonth() && a.getDate()===b.getDate();
    }
    function toYMD(d) { return d.getFullYear()+'-'+pad(d.getMonth()+1)+'-'+pad(d.getDate()); }
    function parseYMD(s) { var p=s.split('-'); return new Date(+p[0],+p[1]-1,+p[2]); }
    function pad(n) { return n<10?'0'+n:String(n); }

    /* ── Modal xác nhận xóa ── */
    var _formDangXoa = null;

    window.moModalXoa = function (btn) {
        var form  = btn.closest('.form-xoa-lich');
        var ma    = form ? form.dataset.ma : '';
        var coDon = form && form.dataset.coDon === '1';

        var overlay = document.getElementById('modal-xoa');
        var lblMa   = document.getElementById('modal-xoa-ma');
        var btnXN   = document.getElementById('modal-xoa-btn-xac-nhan');
        var tieuDe  = document.getElementById('modal-xoa-title');
        var prompt  = document.getElementById('modal-xoa-prompt');
        var canhBao = document.getElementById('modal-xoa-canh-bao');
        var noiDung = document.getElementById('modal-xoa-canh-bao-text');
        var btnHuy  = document.getElementById('modal-xoa-cancel');

        if (!overlay) return;
        _formDangXoa = coDon ? null : form;
        if (lblMa) lblMa.textContent = '#' + ma;
        if (tieuDe) tieuDe.textContent = coDon ? 'Không thể xóa lịch' : 'Xóa lịch tổ chức';
        if (prompt) prompt.style.display = coDon ? 'none' : '';
        if (canhBao) canhBao.classList.toggle('modal-xoa-canh-bao--block', coDon);
        if (noiDung) {
            noiDung.textContent = coDon
                ? 'Không thể xóa lịch này vì đã có khách đặt lịch.'
                : 'Thao tác này không thể hoàn tác.';
        }
        if (btnXN) btnXN.style.display = coDon ? 'none' : '';
        if (btnHuy) btnHuy.textContent = coDon ? 'Đóng' : 'Hủy bỏ';
        overlay.classList.add('hien');
        overlay.setAttribute('aria-hidden', 'false');
        if (btnXN) {
            btnXN.onclick = function () {
                if (_formDangXoa) _formDangXoa.submit();
            };
        }
        // Phím Escape đóng modal
        document.addEventListener('keydown', _escDongModal);
    };

    window.dongModalXoa = function (e) {
        // Chỉ đóng khi click overlay (không phải box bên trong)
        if (e && e.target !== document.getElementById('modal-xoa')) return;
        _dongModal();
    };

    function _dongModal() {
        var overlay = document.getElementById('modal-xoa');
        if (overlay) {
            overlay.classList.remove('hien');
            overlay.setAttribute('aria-hidden', 'true');
        }
        _formDangXoa = null;
        document.removeEventListener('keydown', _escDongModal);
    }

    function _escDongModal(e) {
        if (e.key === 'Escape') _dongModal();
    }

    // Nút đóng "×" trong modal
    var btnDong = document.querySelector('.modal-xoa-dong');
    if (btnDong) {
        btnDong.addEventListener('click', function () { _dongModal(); });
    }
})();