document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("nvK16ReviewModal");
    if (!modal) return;

    const closeBtn = document.getElementById("k16CloseReviewModal");
    const laterBtn = document.getElementById("k16LaterBtn");
    const form = document.getElementById("k16ReviewForm");
    const inputMaDon = document.getElementById("k16ReviewMaDon");
    const inputSoSao = document.getElementById("k16ReviewSoSao");
    const imgEl = document.getElementById("k16ReviewImg");
    const imgFallback = document.getElementById("k16ReviewImgFallback");
    const expNameEl = document.getElementById("k16ReviewExpName");
    const expSubEl = document.getElementById("k16ReviewExpSub");
    const textareaEl = document.getElementById("k16ReviewContent");
    const charCountEl = document.getElementById("k16ReviewCharCount");
    const starLabelEl = document.getElementById("k16StarLabel");
    const starButtons = Array.from(modal.querySelectorAll(".nv-k16-star-btn"));

    const starTexts = {
        1: "Không hài lòng",
        2: "Tạm được",
        3: "Hài lòng",
        4: "Rất tốt",
        5: "Tuyệt vời",
    };

    let currentStar = parseInt(inputSoSao ? inputSoSao.value : "4", 10) || 4;

    function renderStars(activeCount) {
        starButtons.forEach(function (btn) {
            const val = parseInt(btn.dataset.star || "0", 10);
            btn.classList.toggle("is-active", val <= activeCount);
        });
        if (starLabelEl) {
            starLabelEl.textContent = starTexts[activeCount] || "";
        }
    }

    function updateCharCount() {
        if (!textareaEl || !charCountEl) return;
        const len = textareaEl.value.length;
        const max =
            parseInt(textareaEl.getAttribute("maxlength") || "1000", 10) ||
            1000;
        charCountEl.textContent = `${len}/${max}`;
    }

    function openModal(triggerBtn) {
        const status = (triggerBtn.dataset.orderStatus || "")
            .toLowerCase()
            .trim();
        const allowedStatuses = [
            "hoàn thành",
            "đã hoàn thành",
            "đã tham gia",
            "completed",
            "done",
        ];
        if (status && !allowedStatuses.includes(status)) {
            return;
        }

        if (inputMaDon) inputMaDon.value = triggerBtn.dataset.maDon || "";
        if (expNameEl)
            expNameEl.textContent =
                triggerBtn.dataset.expName || "Trải nghiệm làng nghề";
        if (expSubEl) {
            const dateStr = triggerBtn.dataset.expDate || "";
            const hdvStr = triggerBtn.dataset.hdvName || "";
            const parts = [];
            if (dateStr) parts.push(`Tham gia ngày ${dateStr}`);
            if (hdvStr) parts.push(`HDV ${hdvStr}`);
            expSubEl.textContent =
                parts.join(" • ") || "Đơn trải nghiệm đã hoàn thành";
        }

        const thumbSrc = triggerBtn.dataset.expThumb || "";
        if (imgEl && imgFallback) {
            if (thumbSrc) {
                imgEl.src = thumbSrc;
                imgEl.style.display = "block";
                imgFallback.style.display = "none";
            } else {
                imgEl.src = "";
                imgEl.style.display = "none";
                imgFallback.style.display = "inline-flex";
            }
        }

        currentStar = parseInt(triggerBtn.dataset.star || "4", 10) || 4;
        if (inputSoSao) inputSoSao.value = String(currentStar);
        renderStars(currentStar);

        if (textareaEl) {
            textareaEl.value = triggerBtn.dataset.reviewContent || "";
            updateCharCount();
        }

        modal.classList.add("is-open");
        modal.setAttribute("aria-hidden", "false");
        document.body.style.overflow = "hidden";

        if (textareaEl) {
            setTimeout(() => textareaEl.focus(), 80);
        }
    }

    function closeModal() {
        modal.classList.remove("is-open");
        modal.setAttribute("aria-hidden", "true");
        document.body.style.overflow = "";
    }

    starButtons.forEach(function (btn) {
        const val = parseInt(btn.dataset.star || "0", 10);

        btn.addEventListener("mouseenter", function () {
            renderStars(val);
        });

        btn.addEventListener("click", function () {
            currentStar = val;
            if (inputSoSao) inputSoSao.value = String(currentStar);
            renderStars(currentStar);
        });
    });

    const starGroup = document.getElementById("k16StarGroup");
    if (starGroup) {
        starGroup.addEventListener("mouseleave", function () {
            renderStars(currentStar);
        });
    }

    if (textareaEl) {
        textareaEl.addEventListener("input", updateCharCount);
    }

    if (form) {
        form.addEventListener("submit", function (e) {
            if (!inputMaDon || !inputMaDon.value.trim()) {
                e.preventDefault();
                return;
            }
            if (!textareaEl || !textareaEl.value.trim()) {
                e.preventDefault();
                textareaEl.focus();
            }
        });
    }

    document.addEventListener("click", function (e) {
        const openTrigger = e.target.closest("[data-k16-open-review]");
        if (openTrigger) {
            e.preventDefault();
            openModal(openTrigger);
            return;
        }
        if (e.target === modal) {
            closeModal();
        }
    });

    if (closeBtn) closeBtn.addEventListener("click", closeModal);
    if (laterBtn) laterBtn.addEventListener("click", closeModal);

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && modal.classList.contains("is-open")) {
            closeModal();
        }
    });

    renderStars(currentStar);
    updateCharCount();
});
