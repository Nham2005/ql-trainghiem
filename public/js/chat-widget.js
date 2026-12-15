(function () {
    const chatBox = document.getElementById("chat-box");
    const chatMessages = document.getElementById("chat-messages");
    const chatForm = document.getElementById("chat-form");

    function cuonXuongCuoiChat() {
        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    }

    window.moKhungChat = function (event) {
        if (typeof window.yeuCauDangNhap === "function") {
            if (
                !window.yeuCauDangNhap(
                    event,
                    "nhắn tin trực tiếp với nhân viên tư vấn",
                )
            ) {
                return;
            }
        }
        if (!chatBox) return;
        chatBox.classList.toggle("hidden");
        if (!chatBox.classList.contains("hidden")) {
            cuonXuongCuoiChat();
            const input = chatForm
                ? chatForm.querySelector('input[name="NoiDung"]')
                : null;
            if (input) input.focus();
        }
    };

    window.dongKhungChat = function () {
        if (chatBox) {
            chatBox.classList.add("hidden");
        }
    };

    window.toggleChat = window.moKhungChat;
    window.cuonXuongCuoiChat = cuonXuongCuoiChat;

    window.addEventListener("load", cuonXuongCuoiChat);

    if (!chatBox || !chatForm || !chatMessages) return;

    const sendUrl = chatBox.dataset.sendUrl || chatForm.action;
    const pollUrl = chatBox.dataset.pollUrl || "";
    const csrfToken =
        chatBox.dataset.csrfToken ||
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content") ||
        "";

    function escapeHtml(text) {
        const div = document.createElement("div");
        div.textContent = text ?? "";
        return div.innerHTML;
    }

    function getLastMessageId() {
        const items = chatMessages.querySelectorAll(".chat-item[data-id]");
        if (!items.length) return 0;
        return Math.max(
            ...Array.from(items).map((el) => parseInt(el.dataset.id, 10) || 0),
        );
    }

    function appendMessage(tn) {
        if (!tn || !tn.id) return;
        if (chatMessages.querySelector(`.chat-item[data-id="${tn.id}"]`))
            return;

        const isCustomer = ["khách hàng", "khachhang"].includes(
            (tn.nguoi_gui || "").toString().trim().toLowerCase(),
        );

        const wrapper = document.createElement("div");
        wrapper.dataset.id = tn.id;

        if (isCustomer) {
            wrapper.className = "chat-item flex flex-col items-end";
            wrapper.innerHTML = `
                <div class="nv-chat-bubble-user bg-nv-red text-white rounded-2xl rounded-tr-none px-3.5 py-2.5 max-w-[82%] shadow-xs">
                    ${escapeHtml(tn.noi_dung)}
                </div>
                <span class="text-[10px] text-gray-400 mt-1">${escapeHtml(tn.thoi_gian)}</span>
            `;
        } else {
            wrapper.className = "chat-item flex flex-col items-start";
            wrapper.innerHTML = `
                <div class="nv-chat-bubble-staff bg-white border border-gray-100 text-gray-800 rounded-2xl rounded-tl-none px-3.5 py-2.5 max-w-[82%] shadow-xs">
                    <span class="block text-[10px] font-bold text-nv-red mb-0.5">Nhân viên hỗ trợ</span>
                    ${escapeHtml(tn.noi_dung)}
                </div>
                <span class="text-[10px] text-gray-400 mt-1">${escapeHtml(tn.thoi_gian)}</span>
            `;
        }

        chatMessages.appendChild(wrapper);
        cuonXuongCuoiChat();
    }

    const chatInput = chatForm.querySelector('input[name="NoiDung"]');
    const submitBtn = chatForm.querySelector('button[type="submit"]');
    let dangGui = false;

    chatForm.addEventListener("submit", async function (e) {
        e.preventDefault();
        if (dangGui || !chatInput) return;

        const noiDung = chatInput.value.trim();
        if (!noiDung) return;

        dangGui = true;
        if (submitBtn) submitBtn.disabled = true;

        try {
            const res = await fetch(sendUrl, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: JSON.stringify({ NoiDung: noiDung }),
            });

            if (res.ok) {
                const data = await res.json();
                if (data.ok && data.tin_nhan) {
                    appendMessage(data.tin_nhan);
                }
                chatInput.value = "";
                chatInput.focus();
            }
        } catch (err) {
            console.error("Lỗi gửi tin nhắn:", err);
        } finally {
            dangGui = false;
            if (submitBtn) submitBtn.disabled = false;
        }
    });

    async function layTinNhanMoi() {
        if (!pollUrl || chatBox.classList.contains("hidden")) return;

        try {
            const lastId = getLastMessageId();
            const separator = pollUrl.includes("?") ? "&" : "?";
            const res = await fetch(
                `${pollUrl}${separator}after_id=${lastId}`,
                {
                    headers: {
                        Accept: "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                    },
                },
            );
            if (!res.ok) return;

            const data = await res.json();
            if (Array.isArray(data.tin_nhan)) {
                data.tin_nhan.forEach(appendMessage);
            }
        } catch (err) {
            console.error("Lỗi tải tin nhắn mới:", err);
        }
    }

    setInterval(layTinNhanMoi, 2500);
})();
