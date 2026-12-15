const NV_RATING_LABELS = {
    1: "Chưa hài lòng",
    2: "Tạm được",
    3: "Bình thường",
    4: "Rất tốt",
    5: "Tuyệt vời",
};

function moModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.remove("hidden");
}

function dongModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.add("hidden");
}

function moModalDanhGia(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    modal.classList.add("is-open");
    document.body.style.overflow = "hidden";
}

function dongModalDanhGia(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    modal.classList.remove("is-open");
    if (!document.querySelector(".nv-modal-backdrop.is-open")) {
        document.body.style.overflow = "";
    }
}

function dongModalNeuClickNen(event, modalId) {
    if (event.target && event.target.id === modalId) {
        dongModalDanhGia(modalId);
    }
}

function chonSoSao(starBtn, soSao) {
    const modal = starBtn.closest("[data-review-modal]");
    if (!modal) return;

    const input = modal.querySelector("[data-star-input]");
    const labelEl = modal.querySelector("[data-rating-label]");
    const starBtns = modal.querySelectorAll("[data-star-value]");

    if (input) {
        input.value = soSao;
    }

    starBtns.forEach((btn) => {
        const val = Number(btn.getAttribute("data-star-value"));
        btn.classList.toggle("is-active", val <= soSao);
    });

    if (labelEl) {
        labelEl.textContent = NV_RATING_LABELS[soSao] || "";
    }
}

function capNhatBoDemDanhGia(textarea) {
    const maxLen = Number(textarea.getAttribute("maxlength")) || 1000;
    const currentLen = textarea.value.length;
    const counter = textarea.parentElement?.querySelector(
        "[data-char-counter]",
    );
    if (counter) {
        counter.textContent = `${currentLen}/${maxLen}`;
    }
}

document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
        const openModal = document.querySelector(".nv-modal-backdrop.is-open");
        if (openModal && openModal.id) {
            dongModalDanhGia(openModal.id);
        }
    }
});
