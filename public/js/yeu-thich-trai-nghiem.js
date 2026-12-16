(function () {
    function getGrid() {
        return document.getElementById('featuredGrid');
    }

    function getStorageKey(grid) {
        return 'nv_yeu_thich_' + (grid?.dataset.userKey || 'guest');
    }

    function getLikedIds(grid) {
        if (!grid || grid.dataset.loggedIn !== '1') return [];
        try {
            return JSON.parse(localStorage.getItem(getStorageKey(grid)) || '[]').map(String);
        } catch (e) {
            return [];
        }
    }

    function saveLikedIds(grid, ids) {
        if (!grid || grid.dataset.loggedIn !== '1') return;
        localStorage.setItem(getStorageKey(grid), JSON.stringify(ids));
    }

    function sapXepVaCapNhatTim() {
        const grid = getGrid();
        if (!grid) return;

        const likedIds = getLikedIds(grid);
        const cards = Array.from(grid.querySelectorAll('.featured-exp-card'));

        cards.forEach(card => {
            const id = String(card.dataset.expId);
            const btn = card.querySelector('.btn-fav-heart');
            const icon = btn ? btn.querySelector('i') : null;
            const daThich = likedIds.includes(id);

            if (btn && icon) {
                btn.classList.toggle('text-nv-red', daThich);
                btn.classList.toggle('text-gray-500', !daThich);
                icon.classList.toggle('fa-solid', daThich);
                icon.classList.toggle('fa-regular', !daThich);
            }
        });

        cards.sort((a, b) => {
            const idA = String(a.dataset.expId);
            const idB = String(b.dataset.expId);
            const idxA = likedIds.indexOf(idA);
            const idxB = likedIds.indexOf(idB);

            const likedA = idxA !== -1;
            const likedB = idxB !== -1;

            if (likedA && !likedB) return -1;
            if (!likedA && likedB) return 1;
            if (likedA && likedB) return idxB - idxA;

            return Number(a.dataset.originalOrder) - Number(b.dataset.originalOrder);
        });

        cards.forEach(card => grid.appendChild(card));
    }

    window.xuLyYeuThich = function (event, maTN) {
        if (typeof yeuCauDangNhap === 'function' && !yeuCauDangNhap(event, 'lưu trải nghiệm yêu thích')) {
            return false;
        }

        event.preventDefault();
        const grid = getGrid();
        if (!grid || grid.dataset.loggedIn !== '1') return false;

        const id = String(maTN);
        let likedIds = getLikedIds(grid);

        if (likedIds.includes(id)) {
            likedIds = likedIds.filter(item => item !== id);
        } else {
            likedIds.push(id);
        }

        saveLikedIds(grid, likedIds);
        sapXepVaCapNhatTim();
        return false;
    };

    document.addEventListener('DOMContentLoaded', sapXepVaCapNhatTim);
    window.addEventListener('pageshow', sapXepVaCapNhatTim);
})();