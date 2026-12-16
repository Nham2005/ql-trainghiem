@extends('giao-dien.quan-tri-vien')

@section('title', 'Thông tin cá nhân')

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('admin.dashboard') }}">Admin</a><span>›</span>
                <span class="hien-tai">Thông tin cá nhân</span>
            </div>
            <h1>Thông tin cá nhân</h1>
            <p>Quản lý thông tin hồ sơ và tài khoản đăng nhập của bạn.</p>
        </div>
    </div>

    @include('thanh-phan-chung.bieu-mau-ho-so')
@endsection
