(function () {
    'use strict';

    var TEN_THANG = ['Tháng 1','Tháng 2','Tháng 3','Tháng 4','Tháng 5','Tháng 6',
                     'Tháng 7','Tháng 8','Tháng 9','Tháng 10','Tháng 11','Tháng 12'];
    var MAU_BIEU_DO = ['#b3141b','#e88a8e','#d4a017','#2f7a45','#5b8def','#f06a1e','#9b59b6'];

    /* ═══════════════════════════════════
       HELPERS
    ═══════════════════════════════════ */
    function pad(n) { return n < 10 ? '0' + n : String(n); }
    function toYMD(d) { return d.getFullYear() + '-' + pad(d.getMonth()+1) + '-' + pad(d.getDate()); }
    function parseYMD(s) { var p = s.split('-'); return new Date(+p[0], +p[1]-1, +p[2]); }
    function laHom(a, b) {
        return a.getFullYear()===b.getFullYear() && a.getMonth()===b.getMonth() && a.getDate()===b.getDate();
    }

    /* ═══════════════════════════════════
       ĐÓNG TẤT CẢ
    ═══════════════════════════════════ */
    function dongTatCa() {
        document.querySelectorAll('.bc-ngay-picker[data-open]').forEach(function (el) {
            el.removeAttribute('data-open');
            el.querySelector('.bc-date-btn').setAttribute('aria-expanded','false');
        });
        document.querySelectorAll('.cus-select[data-open]').forEach(function (el) {
            el.removeAttribute('data-open');
            el.querySelector('.cus-select__btn').setAttribute('aria-expanded','false');
        });
    }
    document.addEventListener('click', dongTatCa);

    /* ═══════════════════════════════════
       DATE PICKER
    ═══════════════════════════════════ */
    document.querySelectorAll('.bc-ngay-picker').forEach(function (wrap) {
        var btn   = wrap.querySelector('.bc-date-btn');
        var label = wrap.querySelector('.bc-date-label-val');
        var input = wrap.querySelector('input[type="hidden"]');
        var popup = wrap.querySelector('.bc-date-popup');
        var now   = new Date();
        var hT    = { nam: now.getFullYear(), thang: now.getMonth() };
        var daChon = input.value ? parseYMD(input.value) : null;
        if (daChon) { hT.nam = daChon.getFullYear(); hT.thang = daChon.getMonth(); }

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var isOpen = wrap.hasAttribute('data-open');
            dongTatCa();
            if (!isOpen) { render(); wrap.setAttribute('data-open',''); btn.setAttribute('aria-expanded','true'); }
        });
        popup.addEventListener('click', function (e) { e.stopPropagation(); });

        function render() {
            var nam=hT.nam, thang=hT.thang;
            var ngayDau=new Date(nam,thang,1), ngayCuoi=new Date(nam,thang+1,0);
            var batDau=(ngayDau.getDay()+6)%7;
            var html='<div class="ndp-header"><button type="button" class="ndp-title">'+TEN_THANG[thang]+' '+nam+'</button>';
            html+='<div class="ndp-nav"><button type="button" data-prev><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg></button>';
            html+='<button type="button" data-next><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg></button></div></div>';
            html+='<div class="ndp-grid">';
            ['T2','T3','T4','T5','T6','T7','CN'].forEach(function(t){html+='<div class="ndp-dow">'+t+'</div>';});
            for (var i=0;i<batDau;i++) html+='<div class="ndp-day other-month"></div>';
            for (var d=1;d<=ngayCuoi.getDate();d++) {
                var ng=new Date(nam,thang,d), cls='ndp-day';
                if (laHom(ng,now)) cls+=' today';
                if (daChon && laHom(ng,daChon)) cls+=' selected';
                html+='<div class="'+cls+'" data-ngay="'+toYMD(ng)+'">'+d+'</div>';
            }
            html+='</div><div class="ndp-footer"><button type="button" class="ndp-xoa">Xóa</button><button type="button" class="ndp-homnay">Hôm nay</button></div>';
            popup.innerHTML=html;
            popup.querySelectorAll('.ndp-day:not(.other-month)').forEach(function(el){
                el.addEventListener('click', function(){chon(el.dataset.ngay);});
            });
            var prev=popup.querySelector('[data-prev]'), next=popup.querySelector('[data-next]');
            if (prev) prev.addEventListener('click', function(){diChuyen(-1);});
            if (next) next.addEventListener('click', function(){diChuyen(1);});
            var xoa=popup.querySelector('.ndp-xoa'), hn=popup.querySelector('.ndp-homnay');
            if (xoa) xoa.addEventListener('click', function(){chon('');});
            if (hn)  hn.addEventListener('click', function(){chon(toYMD(now));});
        }
        function chon(ymd) {
            input.value=ymd; daChon=ymd?parseYMD(ymd):null;
            if (daChon) {
                label.textContent=pad(daChon.getDate())+'/'+pad(daChon.getMonth()+1)+'/'+daChon.getFullYear();
                btn.classList.add('has-value');
            } else {
                label.textContent=wrap.dataset.name==='tu_ngay'?'Từ ngày':'Đến ngày';
                btn.classList.remove('has-value');
            }
            dongTatCa();
        }
        function diChuyen(delta) {
            hT.thang+=delta;
            if (hT.thang<0){hT.thang=11;hT.nam--;}
            if (hT.thang>11){hT.thang=0;hT.nam++;}
            render();
        }
    });

    /* ═══════════════════════════════════
       DROPDOWN lọc bảng đơn — dùng <select> native, không cần JS custom
    ═══════════════════════════════════ */

    /* ═══════════════════════════════════
       CHART.JS
    ═══════════════════════════════════ */
    if (typeof Chart === 'undefined' || !window.BC_DATA) return;

    var data = window.BC_DATA;

    // Màu chung
    Chart.defaults.font.family = "'Be Vietnam Pro','Inter',sans-serif";
    Chart.defaults.color = '#7a6a64';

    // 1. Biểu đồ đường — theo thời gian
    var ctxLine = document.getElementById('chart-thoi-gian');
    if (ctxLine) {
        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: data.thoiGian.nhan,
                datasets: [
                    {
                        label: 'Doanh thu (đ)',
                        data: data.thoiGian.tien,
                        borderColor: '#b3141b',
                        backgroundColor: 'rgba(179,20,27,.1)',
                        fill: true,
                        tension: .4,
                        pointRadius: 3,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Số đơn',
                        data: data.thoiGian.so,
                        borderColor: '#d4a017',
                        backgroundColor: 'rgba(212,160,23,.08)',
                        fill: false,
                        tension: .4,
                        pointRadius: 3,
                        yAxisID: 'y1',
                    },
                ],
            },
            options: {
                responsive: true,
                interaction: { mode: 'index', intersect: false },
                scales: {
                    y:  { position: 'left',  ticks: { callback: function(v){ return (v/1e6).toFixed(1)+'M'; } } },
                    y1: { position: 'right', grid: { drawOnChartArea: false } },
                },
                plugins: { legend: { position: 'top' } },
            },
        });
    }

    // 2. Biểu đồ donut — theo danh mục
    var ctxDonut = document.getElementById('chart-danh-muc');
    if (ctxDonut && data.danhMuc.length) {
        var tongDM = data.danhMuc.reduce(function(s,d){return s+(+d.so);}, 0);
        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: data.danhMuc.map(function(d){return d.TenDM;}),
                datasets: [{
                    data: data.danhMuc.map(function(d){return +d.so;}),
                    backgroundColor: MAU_BIEU_DO,
                    borderWidth: 2,
                    borderColor: '#fff',
                }],
            },
            options: {
                responsive: true,
                cutout: '65%',
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: function(c){ return c.label+': '+c.parsed+' đơn'; } } },
                },
            },
        });

        // Render legend thủ công
        var leg = document.getElementById('legend-danh-muc');
        if (leg) {
            data.danhMuc.forEach(function(d, i) {
                var pct = tongDM > 0 ? Math.round(d.so*100/tongDM*10)/10 : 0;
                var li = document.createElement('li');
                li.innerHTML = '<span class="dot" style="background:'+MAU_BIEU_DO[i%MAU_BIEU_DO.length]+'"></span>'
                             + '<span>'+d.TenDM+'</span><span class="pct">'+pct+'%</span>';
                leg.appendChild(li);
            });
        }
    }

    // 3. Biểu đồ cột — theo địa điểm
    var ctxBar = document.getElementById('chart-dia-diem');
    if (ctxBar && data.diaDiem.length) {
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: data.diaDiem.map(function(d){return d.TenTinh;}),
                datasets: [{
                    label: 'Số đơn',
                    data: data.diaDiem.map(function(d){return +d.so;}),
                    backgroundColor: MAU_BIEU_DO[0],
                    borderRadius: 6,
                }],
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
            },
        });
    }

})();
