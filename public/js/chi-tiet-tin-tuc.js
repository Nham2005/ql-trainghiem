document.addEventListener("DOMContentLoaded", function () {
    // Sao chép liên kết bài viết ở trang chi tiết
    document.querySelectorAll("[data-nv-copy-link]").forEach(function (btn) {
        btn.addEventListener("click", function () {
            const url = window.location.href;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).catch(function () {});
            }
            const oldTitle = btn.getAttribute("title") || "Chia sẻ";
            btn.setAttribute("title", "Đã sao chép liên kết");
            btn.classList.add("is-copied");
            setTimeout(function () {
                btn.setAttribute("title", oldTitle);
                btn.classList.remove("is-copied");
            }, 1800);
        });
    });
});
