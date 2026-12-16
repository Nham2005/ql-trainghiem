{{-- Tài liệu hướng dẫn quản trị: mở từ nút "Cần hỗ trợ?" cuối sidebar --}}
@extends('giao-dien.quan-ly')

@section('title', 'Tài liệu hướng dẫn quản trị')

@php
    // Mỗi chức năng của Quản lý: tên, route mở trang, các bước thao tác, lưu ý (quy tắc nghiệp vụ)
    $chucNangs = [
        [
            'id' => 'bao-cao', 'icon' => 'tong-quan', 'ten' => 'Theo dõi báo cáo và thống kê', 'route' => 'manager.dashboard',
            'buoc' => [
                'Mở "Báo cáo thống kê › Tổng quan" để xem nhanh doanh thu, số đơn, số khách và tỷ lệ hủy.',
                'Chọn khoảng thời gian (Hôm nay, 7 ngày, Tháng này, 30 ngày); mỗi chỉ số được so với kỳ liền trước cùng số ngày.',
                'Theo dõi mục "Cần xử lý" để biết ca do HDV đã ngừng phụ trách, ca hết chỗ, khuyến mãi sắp hết hạn.',
                'Vào "Báo cáo chi tiết" để xem báo cáo theo từng hoạt động, danh mục và xuất file.',
            ],
            'luu_y' => 'Doanh thu chỉ tính các đơn "Đã thanh toán".',
        ],
        [
            'id' => 'danh-muc-tn', 'icon' => 'danh-muc', 'ten' => 'Danh mục trải nghiệm', 'route' => 'quanly.danh-muc-trai-nghiem.index',
            'buoc' => [
                'Nhập tên và mô tả ở khung bên phải rồi bấm "Thêm danh mục".',
                'Bấm biểu tượng bút để sửa; bấm vào tên danh mục để xem các hoạt động bên trong.',
                'Muốn xóa danh mục đang có hoạt động: mở danh mục, tích chọn hoạt động (hoặc "Chuyển tất cả"), chọn danh mục mới, bấm "Chuyển hoạt động", rồi xóa.',
            ],
            'luu_y' => 'Tên danh mục không được trùng. Danh mục còn hoạt động thì không xóa được.',
        ],
        [
            'id' => 'hoat-dong', 'icon' => 'hoat-dong', 'ten' => 'Hoạt động trải nghiệm', 'route' => 'quanly.hoat-dong.index',
            'buoc' => [
                'Xem danh sách hoạt động, lọc theo danh mục và địa điểm.',
                'Bấm vào một hoạt động để xem chi tiết: giá, thời lượng, các ca sắp tới, đánh giá của khách.',
                'Thêm hoặc sửa hoạt động: chọn danh mục, địa điểm, giá người lớn / trẻ em, thời lượng, ảnh.',
            ],
            'luu_y' => 'Hoạt động đang có ca sắp diễn ra thì chỉ nên tạm ngừng mở bán, không xóa.',
        ],
        [
            'id' => 'lich', 'icon' => 'lich', 'ten' => 'Quản lý lịch tổ chức', 'route' => 'quanly.lich-to-chuc.index',
            'buoc' => [
                'Tạo ca mới: chọn hoạt động, ngày, giờ, số chỗ tối đa và phân công hướng dẫn viên.',
                'Đổi hướng dẫn viên cho ca khi HDV cũ bận hoặc đã ngừng hoạt động.',
                'Hủy ca khi cần: hệ thống chuyển các đơn của ca sang chờ hoàn tiền.',
            ],
            'luu_y' => 'Một HDV không thể phụ trách hai ca trùng giờ.',
        ],
        [
            'id' => 'nhan-vien', 'icon' => 'nhan-vien', 'ten' => 'Xem nhân viên', 'route' => 'quanly.nhan-vien.index',
            'buoc' => [
                'Tìm nhân viên theo tên, email, SĐT; lọc theo vai trò và trạng thái tài khoản.',
                'Bấm vào tên để xem thông tin và các ca nhân viên phụ trách check-in sắp tới.',
                'Cần đổi nhân viên phụ trách một ca: vào mục Lịch tổ chức.',
            ],
            'luu_y' => 'Quản lý chỉ có quyền xem. Thêm, sửa, khóa tài khoản hoặc cấp lại mật khẩu nhân viên do Quản trị viên (Admin) thực hiện.',
        ],
        [
            'id' => 'hdv', 'icon' => 'hdv', 'ten' => 'Quản lý hướng dẫn viên', 'route' => 'quanly.huong-dan-vien.index',
            'buoc' => [
                'Bấm "Thêm hướng dẫn viên", nhập họ tên, SĐT, email, chuyên môn, ảnh; HDV mới có trạng thái "Đang hoạt động".',
                'Bấm vào tên HDV để xem thông tin và các ca sắp tới được phân công.',
                'Ngừng hoạt động: nếu HDV còn ca sắp diễn ra, hãy đổi HDV khác cho các ca đó trong Lịch tổ chức trước.',
            ],
            'luu_y' => 'SĐT và email không được trùng với HDV khác. HDV không bị xóa để giữ lịch sử các ca đã dẫn.',
        ],
        [
            'id' => 'khuyen-mai', 'icon' => 'khuyen-mai', 'ten' => 'Quản lý khuyến mãi', 'route' => 'quanly.khuyen-mai.index',
            'buoc' => [
                'Bấm "Tạo khuyến mãi", nhập mã code, loại giảm (phần trăm hoặc số tiền), đơn tối thiểu, thời gian áp dụng.',
                'Bấm vào mã để xem số lượt dùng, tổng tiền đã giảm và danh sách đơn đã dùng mã.',
                'Bấm "Kết thúc" để dừng mã ngay; mã quá ngày kết thúc tự chuyển "Hết hạn".',
            ],
            'luu_y' => 'Mã đã có đơn sử dụng thì không xóa được (cần giữ để đối soát), chỉ có thể kết thúc.',
        ],
        [
            'id' => 'tin-tuc', 'icon' => 'tin-tuc', 'ten' => 'Danh mục tin tức và bài viết', 'route' => 'quanly.tin-tuc.index',
            'buoc' => [
                'Tạo danh mục tin ở "Tin tức › Danh mục tin" hoặc ô "Thêm danh mục" bên phải trang Bài viết.',
                'Bấm "Viết bài mới", nhập tiêu đề, nội dung, chọn danh mục, ngày đăng và ảnh bìa; bấm "Xem trước" để xem bài như khách thấy.',
                'Lọc bài theo danh mục hoặc người đăng; bấm vào bài để xem, sửa hoặc xóa.',
            ],
            'luu_y' => 'Danh mục còn bài viết thì phải chuyển bài sang danh mục khác trước khi xóa.',
        ],
        [
            'id' => 'ca-nhan', 'icon' => 'nhan-vien', 'ten' => 'Quản lý thông tin cá nhân', 'route' => 'quanly.ca-nhan.index',
            'buoc' => [
                'Bấm vào tên của bạn ở góc trên bên phải hoặc mục "Thông tin cá nhân".',
                'Cập nhật họ tên, số điện thoại.',
                'Đổi mật khẩu: nhập mật khẩu hiện tại và mật khẩu mới hai lần.',
            ],
            'luu_y' => 'Email đăng nhập do Quản trị viên cấp, muốn đổi hãy liên hệ Quản trị viên.',
        ],
    ];
    $hoiDap = [
        ['Vì sao một mục trên menu hiện chữ "Sắp có"?', 'Chức năng đó đang được nhóm phát triển. Khi xong, mục sẽ tự thành đường dẫn bấm được.'],
        ['Tôi lỡ bấm xóa thì sao?', 'Mọi thao tác xóa, ngừng hoạt động, kết thúc đều hiện hộp thoại hỏi lại. Bấm "Không" để hủy.'],
        ['Vì sao không xóa được danh mục / mã khuyến mãi?', 'Để không làm mất dữ liệu đang dùng: danh mục còn bài viết hoặc hoạt động, mã đã có đơn đặt. Thông báo lỗi sẽ chỉ cách xử lý.'],
        ['Quên mật khẩu đăng nhập khu quản trị?', 'Ở trang đăng nhập, bấm "Quên mật khẩu?" rồi nhập mã xác thực được gửi qua email để đặt mật khẩu mới.'],
    ];
@endphp

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span><span class="hien-tai">Hướng dẫn quản trị</span>
            </div>
            <h1>Tài liệu hướng dẫn quản trị</h1>
            <p>Cách dùng các chức năng dành cho Quản lý và các quy tắc nghiệp vụ cần nhớ.</p>
        </div>
    </div>

    <div class="chia-cot">
        <div style="display: grid; gap: 20px;">
            @foreach ($chucNangs as $cn)
                @php $link = Route::has($cn['route']) ? route($cn['route']) : null; @endphp
                <section class="card huong-dan-muc" id="{{ $cn['id'] }}">
                    <div class="card-body">
                        <div class="the-dau" style="padding: 0 0 12px;">
                            <div class="nguoi">
                                <span class="stat-icon do">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => $cn['icon']])</span>
                                <h2 style="margin: 0;">{{ $loop->iteration }}. {{ $cn['ten'] }}</h2>
                            </div>
                            @if ($link)
                                <a class="btn btn-outline btn-sm" href="{{ $link }}">Mở chức năng @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tiep'])</a>
                            @else
                                <span class="pill xam">Sắp có</span>
                            @endif
                        </div>
                        <ol class="cac-buoc">
                            @foreach ($cn['buoc'] as $buoc)
                                <li>{{ $buoc }}</li>
                            @endforeach
                        </ol>
                        <div class="alert info" style="margin: 14px 0 0;">
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'thong-tin'])
                            <p><b>Lưu ý:</b> {{ $cn['luu_y'] }}</p>
                        </div>
                    </div>
                </section>
            @endforeach

            <section class="card" id="hoi-dap">
                <div class="card-body">
                    <h2 class="card-title">Câu hỏi thường gặp</h2>
                    @foreach ($hoiDap as [$hoi, $dap])
                        <details class="hoi-dap">
                            <summary>{{ $hoi }}</summary>
                            <p>{{ $dap }}</p>
                        </details>
                    @endforeach
                </div>
            </section>
        </div>

        <div style="display: grid; gap: 20px; position: sticky; top: 88px;">
            <section class="card">
                <div class="card-body">
                    <h2 class="card-title">Mục lục</h2>
                    <nav class="muc-luc">
                        @foreach ($chucNangs as $cn)
                            <a href="#{{ $cn['id'] }}">{{ $loop->iteration }}. {{ $cn['ten'] }}</a>
                        @endforeach
                        <a href="#hoi-dap">Câu hỏi thường gặp</a>
                    </nav>
                </div>
            </section>
            <section class="card">
                <div class="card-body">
                    <h2 class="card-title">Vẫn cần hỗ trợ?</h2>
                    <p class="nho" style="margin: 0 0 14px;">Gặp lỗi hệ thống hoặc cần cấp quyền, hãy gửi email cho Quản trị viên kèm ảnh chụp màn hình.</p>
                    <a class="btn btn-primary btn-block" href="mailto:{{ config('mail.from.address') }}?subject=H%E1%BB%97%20tr%E1%BB%A3%20khu%20qu%E1%BA%A3n%20l%C3%BD">
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'email']) Gửi email hỗ trợ
                    </a>
                </div>
            </section>
        </div>
    </div>
@endsection
