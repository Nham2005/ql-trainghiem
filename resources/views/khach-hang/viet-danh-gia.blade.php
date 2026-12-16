<link rel="stylesheet" href="{{ asset('css/viet-danh-gia.css') }}">

<div id="nvK16ReviewModal"
     class="nv-k16-modal-backdrop"
     aria-hidden="true"
     role="dialog"
     aria-modal="true"
     aria-labelledby="k16ReviewTitle">
    <div class="nv-k16-modal-dialog">
        <div class="nv-k16-modal-head">
            <h2 id="k16ReviewTitle" class="nv-k16-modal-title">Đánh giá trải nghiệm</h2>
            <button type="button" id="k16CloseReviewModal" class="nv-k16-close-btn" aria-label="Đóng cửa sổ">
                <svg class="nv-k16-ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <form id="k16ReviewForm" action="{{ route('danhgia.store') }}" method="POST" class="nv-k16-modal-body">
            @csrf
            <input type="hidden" id="k16ReviewMaDon" name="MaDon" value="">
            <input type="hidden" id="k16ReviewSoSao" name="SoSao" value="4">

            {{-- Thông tin trải nghiệm của đơn đã hoàn thành --}}
            <div class="nv-k16-exp-card">
                <img id="k16ReviewImg" src="" alt="" class="nv-k16-exp-thumb" style="display:none;" onerror="this.style.display='none'">
                <div id="k16ReviewImgFallback" class="nv-k16-exp-thumb nv-k16-thumb-fallback">
                    <svg class="nv-k16-ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>
                    </svg>
                </div>
                <div class="nv-k16-exp-meta">
                    <h3 id="k16ReviewExpName" class="nv-k16-exp-name">Trải nghiệm làng nghề</h3>
                    <p id="k16ReviewExpSub" class="nv-k16-exp-sub">Đã tham gia • HDV</p>
                </div>
            </div>

            {{-- Chọn sao --}}
            <div class="nv-k16-rating-block">
                <p class="nv-k16-rating-prompt">Bạn cảm thấy trải nghiệm thế nào?</p>
                <div id="k16StarGroup" class="nv-k16-stars" role="radiogroup" aria-label="Chấm điểm sao">
                    @for($s = 1; $s <= 5; $s++)
                        <button type="button"
                                class="nv-k16-star-btn"
                                data-star="{{ $s }}"
                                aria-label="{{ $s }} sao">
                            <svg class="nv-k16-star-ico" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                            </svg>
                        </button>
                    @endfor
                </div>
                <div id="k16StarLabel" class="nv-k16-star-label">Rất tốt</div>
            </div>

            {{-- Nội dung nhận xét --}}
            <div class="nv-k16-field">
                <label for="k16ReviewContent" class="nv-k16-label">Nội dung đánh giá</label>
                <textarea id="k16ReviewContent"
                          name="NoiDung"
                          rows="4"
                          maxlength="1000"
                          required
                          class="nv-k16-textarea"
                          placeholder="Chia sẻ cảm nhận của bạn về nghệ nhân, không gian và hoạt động trải nghiệm..."></textarea>
                <div id="k16ReviewCharCount" class="nv-k16-char-count">0/1000</div>
            </div>

            {{-- Lưu ý kiểm duyệt --}}
            <div class="nv-k16-notice">
                <svg class="nv-k16-ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><circle cx="12" cy="16" r="0.8" fill="currentColor"/>
                </svg>
                <span>Đánh giá sẽ hiển thị công khai sau khi được Nét Việt kiểm duyệt</span>
            </div>

            {{-- Hành động --}}
            <div class="nv-k16-actions">
                <button type="button" id="k16LaterBtn" class="nv-k16-btn-secondary">Để sau</button>
                <button type="submit" class="nv-k16-btn-primary">
                    <svg class="nv-k16-ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
                    </svg>
                    <span>Gửi đánh giá</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('js/viet-danh-gia.js') }}"></script>