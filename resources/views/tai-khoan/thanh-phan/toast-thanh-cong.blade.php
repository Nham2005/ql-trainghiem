@if ($message)
    <style>
        .auth-success-toast {
            position: fixed;
            top: 20px;
            right: 24px;
            z-index: 20000;
            display: flex;
            align-items: center;
            gap: 10px;
            width: min(420px, calc(100vw - 32px));
            padding: 13px 15px;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            background: #f0fdf4;
            color: #166534;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .12);
            font: inherit;
            font-size: 14px;
            line-height: 1.45;
            transition: opacity .2s ease, transform .2s ease;
        }

        .auth-success-toast svg { flex: 0 0 18px; width: 18px; height: 18px; }
        .auth-success-toast span { flex: 1; }
        .auth-success-toast button {
            padding: 0 2px;
            border: 0;
            background: transparent;
            color: inherit;
            font: inherit;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
        }

        @media (max-width: 520px) {
            .auth-success-toast { top: 12px; right: 12px; }
        }
    </style>

    <div id="auth-success-toast" class="auth-success-toast" role="status" aria-live="polite">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m5 12 4 4L19 6"></path>
        </svg>
        <span>{{ $message }}</span>
        <button type="button" aria-label="Đóng thông báo">×</button>
    </div>

    <script>
        (() => {
            const toast = document.getElementById('auth-success-toast');
            if (!toast) return;

            const close = () => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-8px)';
                window.setTimeout(() => toast.remove(), 200);
            };

            toast.querySelector('button').addEventListener('click', close);
            window.setTimeout(close, 3000);
        })();
    </script>
@endif
