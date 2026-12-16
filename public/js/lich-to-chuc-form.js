(function () {
    'use strict';

    var TEN_THANG = ['Tháng 1','Tháng 2','Tháng 3','Tháng 4','Tháng 5','Tháng 6',
                     'Tháng 7','Tháng 8','Tháng 9','Tháng 10','Tháng 11','Tháng 12'];

    /* ═══════════════════════════════════════
       HELPERS — khai báo trước, dùng sau
    ═══════════════════════════════════════ */
    function laHom(a, b) {
        return a.getFullYear() === b.getFullYear()
            && a.getMonth()    === b.getMonth()
            && a.getDate()     === b.getDate();
    }
    function toYMD(d) {
        return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
    }
    function parseYMD(s) {
        var p = s.split('-');
        return new Date(+p[0], +p[1] - 1, +p[2]);
    }
    function pad(n) { return n < 10 ? '0' + n : String(n); }

    /* ═══════════════════════════════════════
       ĐÓNG TẤT CẢ — khai báo sớm để các
       block bên dưới gọi được
    ═══════════════════════════════════════ */
    function dongTatCa() {
        document.querySelectorAll('.frm-select[data-open]').forEach(function (el) {
            el.removeAttribute('data-open');
            el.querySelector('.frm-select__btn').setAttribute('aria-expanded', 'false');
        });
        document.querySelectorAll('.frm-date[data-open]').forEach(function (el) {
            el.removeAttribute('data-open');
            el.querySelector('.frm-date__btn').setAttribute('aria-expanded', 'false');
            el.querySelector('.frm-date__popup').setAttribute('aria-hidden', 'true');
        });
        document.querySelectorAll('.frm-time[data-open]').forEach(function (el) {
            el.removeAttribute('data-open');
            el.querySelector('.frm-time__btn').setAttribute('aria-expanded', 'false');
            el.querySelector('.frm-time__popup').setAttribute('aria-hidden', 'true');
        });
    }

    document.addEventListener('click', dongTatCa);

    /* ═══════════════════════════════════════
       CUSTOM SELECT (frm-select)
    ═══════════════════════════════════════ */
    document.querySelectorAll('.frm-select').forEach(function (wrap) {
        var btn   = wrap.querySelector('.frm-select__btn');
        var list  = wrap.querySelector('.frm-select__list');
        var label = wrap.querySelector('.frm-select__label');
        var input = wrap.querySelector('input[type="hidden"]');

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var isOpen = wrap.hasAttribute('data-open');
            dongTatCa();
            if (!isOpen) {
                wrap.setAttribute('data-open', '');
                btn.setAttribute('aria-expanded', 'true');
                var sel = list.querySelector('.is-selected');
                if (sel) sel.scrollIntoView({ block: 'nearest' });
            }
        });

        list.querySelectorAll('.frm-select__item').forEach(function (item) {
            item.addEventListener('click', function () {
                list.querySelectorAll('.frm-select__item').forEach(function (el) {
                    el.classList.remove('is-selected');
                });
                item.classList.add('is-selected');
                label.textContent = item.textContent.trim();
                input.value = item.dataset.value;
                btn.style.borderColor = '';
                dongTatCa();
            });
        });
    });

    /* ═══════════════════════════════════════
       CUSTOM DATE PICKER (frm-date)
    ═══════════════════════════════════════ */
    document.querySelectorAll('.frm-date').forEach(function (wrap) {
        var btn    = wrap.querySelector('.frm-date__btn');
        var label  = wrap.querySelector('.frm-date__label');
        var input  = wrap.querySelector('input[type="hidden"]');
        var popup  = wrap.querySelector('.frm-date__popup');
        var minVal = input.dataset.min || '';
        var maxVal = input.dataset.max || '';

        var now     = new Date();
        var hienThi = { nam: now.getFullYear(), thang: now.getMonth() };
        var daChon  = input.value ? parseYMD(input.value) : null;

        if (daChon) {
            hienThi.nam   = daChon.getFullYear();
            hienThi.thang = daChon.getMonth();
        }

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var isOpen = wrap.hasAttribute('data-open');
            dongTatCa();
            if (!isOpen) {
                render();
                wrap.setAttribute('data-open', '');
                btn.setAttribute('aria-expanded', 'true');
                popup.setAttribute('aria-hidden', 'false');
            }
        });

        popup.addEventListener('click', function (e) { e.stopPropagation(); });

        function render() {
            var nam      = hienThi.nam;
            var thang    = hienThi.thang;
            var ngayDau  = new Date(nam, thang, 1);
            var ngayCuoi = new Date(nam, thang + 1, 0);
            var batDau   = (ngayDau.getDay() + 6) % 7;

            var html = '<div class="ndp-header">';
            html += '<button type="button" class="ndp-title">' + TEN_THANG[thang] + ' ' + nam + '</button>';
            html += '<div class="ndp-nav">';
            html += '<button type="button" data-prev><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg></button>';
            html += '<button type="button" data-next><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg></button>';
            html += '</div></div>';

            html += '<div class="ndp-grid">';
            ['T2','T3','T4','T5','T6','T7','CN'].forEach(function (t) {
                html += '<div class="ndp-dow">' + t + '</div>';
            });
            for (var i = 0; i < batDau; i++) {
                html += '<div class="ndp-day other-month"></div>';
            }
            for (var d = 1; d <= ngayCuoi.getDate(); d++) {
                var ngay = new Date(nam, thang, d);
                var ymd  = toYMD(ngay);
                var cls  = 'ndp-day';
                // Cập nhật logic kiểm tra min và max
                maxVal = input.dataset.max || ''; // Đọc lại maxVal mỗi lần render
                if (minVal && ymd < minVal) cls += ' disabled';
                if (maxVal && ymd > maxVal) cls += ' disabled';
                if (laHom(ngay, now))       cls += ' today';
                if (daChon && laHom(ngay, daChon)) cls += ' selected';
                html += '<div class="' + cls + '" data-ngay="' + ymd + '">' + d + '</div>';
            }
            html += '</div>';
            html += '<div class="ndp-footer">';
            html += '<button type="button" class="ndp-xoa">Xóa</button>';
            html += '<button type="button" class="ndp-homnay">Hôm nay</button>';
            html += '</div>';

            popup.innerHTML = html;

            popup.querySelectorAll('.ndp-day:not(.disabled):not(.other-month)').forEach(function (el) {
                el.addEventListener('click', function () { chon(el.dataset.ngay); });
            });
            var prevBtn = popup.querySelector('[data-prev]');
            var nextBtn = popup.querySelector('[data-next]');
            if (prevBtn) prevBtn.addEventListener('click', function () { diChuyen(-1); });
            if (nextBtn) nextBtn.addEventListener('click', function () { diChuyen(1); });
            var xoaBtn    = popup.querySelector('.ndp-xoa');
            var homNayBtn = popup.querySelector('.ndp-homnay');
            if (xoaBtn)    xoaBtn.addEventListener('click', function () { chon(''); });
            if (homNayBtn) homNayBtn.addEventListener('click', function () { chon(toYMD(now)); });
        }

        function chon(ymd) {
            if (ymd && minVal && ymd < minVal) return;
            maxVal = input.dataset.max || ''; // Đọc lại maxVal
            if (ymd && maxVal && ymd > maxVal) return;
            input.value = ymd;
            daChon = ymd ? parseYMD(ymd) : null;
            if (daChon) {
                var d = daChon;
                label.textContent = pad(d.getDate()) + '/' + pad(d.getMonth() + 1) + '/' + d.getFullYear();
                label.classList.remove('placeholder');
                btn.style.borderColor = '';
            } else {
                label.textContent = 'Chọn ngày';
                label.classList.add('placeholder');
            }
            dongTatCa();
        }

        function diChuyen(delta) {
            hienThi.thang += delta;
            if (hienThi.thang < 0)  { hienThi.thang = 11; hienThi.nam--; }
            if (hienThi.thang > 11) { hienThi.thang = 0;  hienThi.nam++; }
            render();
        }
    });

    /* ═══════════════════════════════════════
       TIME PICKER (frm-time)
    ═══════════════════════════════════════ */
    document.querySelectorAll('.frm-time').forEach(function (wrap) {
        var btn   = wrap.querySelector('.frm-time__btn');
        var label = wrap.querySelector('.frm-time__label');
        var input = wrap.querySelector('input[type="hidden"]');
        var popup = wrap.querySelector('.frm-time__popup');

        var selGio  = '';
        var selPhut = '';

        if (input.value && input.value.indexOf(':') !== -1) {
            var parts = input.value.split(':');
            selGio  = parts[0];
            selPhut = parts[1];
        }

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var isOpen = wrap.hasAttribute('data-open');
            dongTatCa();
            if (!isOpen) {
                wrap.setAttribute('data-open', '');
                btn.setAttribute('aria-expanded', 'true');
                popup.setAttribute('aria-hidden', 'false');
                khoiTao();
            }
        });

        popup.addEventListener('click', function (e) { e.stopPropagation(); });

        function khoiTao() {
            popup.querySelectorAll('#tp-gio .tp-item').forEach(function (el) {
                el.classList.toggle('is-selected', el.dataset.val === selGio);
                el.onclick = null;
                el.addEventListener('click', function () {
                    popup.querySelectorAll('#tp-gio .tp-item').forEach(function (x) { x.classList.remove('is-selected'); });
                    el.classList.add('is-selected');
                    selGio = el.dataset.val;
                    capNhatLabel();
                });
            });

            popup.querySelectorAll('#tp-phut .tp-item').forEach(function (el) {
                el.classList.toggle('is-selected', el.dataset.val === selPhut);
                el.onclick = null;
                el.addEventListener('click', function () {
                    popup.querySelectorAll('#tp-phut .tp-item').forEach(function (x) { x.classList.remove('is-selected'); });
                    el.classList.add('is-selected');
                    selPhut = el.dataset.val;
                    capNhatLabel();
                });
            });

            // Cuộn tới item đang chọn
            var gioSel  = popup.querySelector('#tp-gio .is-selected');
            var phutSel = popup.querySelector('#tp-phut .is-selected');
            if (gioSel)  gioSel.scrollIntoView({ block: 'center' });
            if (phutSel) phutSel.scrollIntoView({ block: 'center' });

            // Nút Chọn
            var okBtn = popup.querySelector('.tp-ok');
            if (okBtn) {
                okBtn.onclick = function () {
                    if (selGio && selPhut) {
                        input.value = selGio + ':' + selPhut;
                        label.textContent = selGio + ':' + selPhut;
                        label.classList.remove('placeholder');
                        btn.style.borderColor = '';
                    }
                    dongTatCa();
                };
            }

            // Nút Xóa
            var xoaBtn = popup.querySelector('.tp-xoa');
            if (xoaBtn) {
                xoaBtn.onclick = function () {
                    selGio = ''; selPhut = '';
                    input.value = '';
                    label.textContent = 'Chọn giờ';
                    label.classList.add('placeholder');
                    dongTatCa();
                };
            }
        }

        function capNhatLabel() {
            if (selGio && selPhut) {
                label.textContent = selGio + ':' + selPhut;
                label.classList.remove('placeholder');
            }
        }
    });

    /* ═══════════════════════════════════════
       NÚT HỦY
    ═══════════════════════════════════════ */
    var btnHuy = document.getElementById('btn-huy');
    if (btnHuy) {
        btnHuy.addEventListener('click', function () {
            var form = document.getElementById('form-them-lich');
            if (!form) return;

            var urlSua = btnHuy.dataset.urlSua;

            // Nếu đang sửa → về trang chi tiết
            if (urlSua) {
                window.location.href = urlSua;
                return;
            }

            // Đang thêm mới → reset toàn bộ
            // 1. Reset hidden input
            form.querySelectorAll('input[type="hidden"]:not([name="_token"]):not([name="_method"])').forEach(function (el) {
                el.value = '';
            });

            // 2. Reset label dropdown về placeholder
            form.querySelectorAll('.frm-select').forEach(function (wrap) {
                var label = wrap.querySelector('.frm-select__label');
                var placeholder = wrap.dataset.placeholder || '— Chọn —';
                label.textContent = placeholder;
                wrap.querySelectorAll('.frm-select__item').forEach(function (el) {
                    el.classList.remove('is-selected');
                });
                wrap.querySelector('.frm-select__btn').style.borderColor = '';
            });

            // 3. Reset date picker
            form.querySelectorAll('.frm-date').forEach(function (wrap) {
                var label = wrap.querySelector('.frm-date__label');
                label.textContent = 'Chọn ngày';
                label.classList.add('placeholder');
                wrap.querySelector('.frm-date__btn').style.borderColor = '';
            });

            // 4. Reset time picker
            form.querySelectorAll('.frm-time').forEach(function (wrap) {
                var label = wrap.querySelector('.frm-time__label');
                label.textContent = 'Chọn giờ';
                label.classList.add('placeholder');
                wrap.querySelector('.frm-time__btn').style.borderColor = '';
            });

            // 5. Reset input thường
            form.querySelectorAll('input[type="number"], input[type="text"]').forEach(function (el) {
                el.value = '';
            });
        });
    }


    /* ═══════════════════════════════════════
       HIỂN THỊ THỜI GIAN HOẠT ĐỘNG & HẠN CHẾ DATEPICKER
    ═══════════════════════════════════════ */
    var hoatDongSelect = document.querySelector('.frm-select[data-required="true"]'); // Dropdown hoạt động
    var datePickerWrap = document.querySelector('.frm-date'); // Date picker ngày diễn ra
    var dateInput = datePickerWrap ? datePickerWrap.querySelector('input[type="hidden"]') : null;
    var infoBox = document.getElementById('hoat-dong-info');
    var infoTime = document.getElementById('hoat-dong-time');

    if (hoatDongSelect && dateInput && infoBox && infoTime) {
        // Hàm cập nhật thông tin và hạn chế date
        function capNhatThongTinHoatDong() {
            var selectedItem = hoatDongSelect.querySelector('.frm-select__item.is-selected');
            
            if (selectedItem) {
                var ngayBD = selectedItem.dataset.ngayBd;
                var ngayKT = selectedItem.dataset.ngayKt;
                
                if (ngayBD && ngayKT) {
                    // Hiển thị thông báo
                    var bdDate = parseYMD(ngayBD);
                    var ktDate = parseYMD(ngayKT);
                    infoTime.textContent = pad(bdDate.getDate()) + '/' + pad(bdDate.getMonth() + 1) + '/' + bdDate.getFullYear() +
                                          ' - ' + pad(ktDate.getDate()) + '/' + pad(ktDate.getMonth() + 1) + '/' + ktDate.getFullYear();
                    infoBox.style.display = 'block';
                    
                    // Cập nhật min/max cho datepicker
                    var today = toYMD(new Date());
                    dateInput.dataset.min = ngayBD > today ? ngayBD : today; // Lấy max giữa today và ngayBD
                    dateInput.dataset.max = ngayKT;
                    
                    // Reset ngày đã chọn nếu nằm ngoài khoảng
                    if (dateInput.value) {
                        if (dateInput.value < dateInput.dataset.min || dateInput.value > dateInput.dataset.max) {
                            dateInput.value = '';
                            var label = datePickerWrap.querySelector('.frm-date__label');
                            label.textContent = 'Chọn ngày';
                            label.classList.add('placeholder');
                        }
                    }
                } else {
                    infoBox.style.display = 'none';
                    dateInput.dataset.min = toYMD(new Date());
                    delete dateInput.dataset.max;
                }
            } else {
                infoBox.style.display = 'none';
                dateInput.dataset.min = toYMD(new Date());
                delete dateInput.dataset.max;
            }
        }

        // Gọi ngay khi load trang (nếu đã có hoạt động được chọn)
        capNhatThongTinHoatDong();

        // Lắng nghe sự kiện click trên các item
        hoatDongSelect.querySelectorAll('.frm-select__item').forEach(function (item) {
            item.addEventListener('click', function () {
                setTimeout(capNhatThongTinHoatDong, 10);
            });
        });
    }

        // Submit thẳng lên server, Laravel validate phía server

})();
