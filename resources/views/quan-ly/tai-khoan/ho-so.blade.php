@extends('giao-dien.quan-ly')

@section('title', 'Thông tin cá nhân')

@php
    $nguoiDung = $nguoiDung ?? Auth::guard('staff')->user();
@endphp

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <span class="hien-tai">Thông tin cá nhân</span>
            </div>
            <h1>Thông tin cá nhân</h1>
            <p>Quản lý thông tin hồ sơ và tài khoản đăng nhập của Quản lý.</p>
        </div>
    </div>
    @include('thanh-phan-chung.bieu-mau-ho-so')
@endsection