@extends('layouts.portal')
@section('title', 'Hồ sơ cá nhân')

@section('content')
    <div class="welcome-row">
        <div><h1>Thông tin cá nhân</h1></div>
        <a class="back-button" href="{{ route($roleKey === 'admin' ? 'admin.dashboard' : $roleKey . '.dashboard') }}">← Quay lại</a>
    </div>
    @include('shared.ho_so_form')
@endsection