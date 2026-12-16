@extends('giao-dien.cong-thong-tin')
@section('title', 'Hồ sơ cá nhân')

@section('content')
    <div class="welcome-row">
        <div><h1>Thông tin cá nhân</h1></div>
        <a class="back-button" href="{{ route($roleKey === 'admin' ? 'admin.dashboard' : $roleKey . '.dashboard') }}">← Quay lại</a>
    </div>
    @include('thanh-phan-chung.bieu-mau-ho-so')
@endsection