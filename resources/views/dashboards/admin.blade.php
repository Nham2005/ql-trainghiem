@extends('layouts.portal')

@section('title', 'Tổng quan quản trị')

@php
    $menuItems = [
        ['label' => 'Tài khoản & phân quyền', 'icon' => '♙'],
        ['label' => 'Nhật ký hệ thống', 'icon' => '▤'],
        ['label' => 'Cấu hình chung', 'icon' => '⚙'],
    ];
@endphp

@section('content')
    <div class="welcome-row">
        <div>
            <span class="eyebrow">KHU VỰC QUẢN TRỊ</span>
            <h1>Xin chào, {{ $name }}</h1>
            <p>Quản lý tài khoản và theo dõi tình hình hoạt động của hệ thống.</p>
        </div>
        <div class="date-chip">{{ now()->translatedFormat('l, d/m/Y') }}</div>
    </div>

    <section class="stats-grid stats-grid--four" aria-label="Tổng quan tài khoản">
        @foreach ($stats as $index => $stat)
            <article class="stat-card">
                <div class="stat-top"><span class="stat-icon stat-icon--{{ $index }}">{{ ['♙', '♡', '!', '◆'][$index] }}</span><span class="stat-kicker">HỆ THỐNG</span></div>
                <div class="stat-label">{{ $stat['label'] }}</div>
                <div class="stat-value">{{ $stat['value'] }}</div>
                <div class="stat-note">{{ $stat['note'] }}</div>
            </article>
        @endforeach
    </section>

    <section class="panel-card">
        <div class="panel-heading"><div><h2>Tài khoản nội bộ</h2><p>Danh sách mẫu lấy từ cơ sở dữ liệu</p></div><span class="soft-tag">{{ $employees->count() }} tài khoản</span></div>
        <div class="table-scroll"><table class="portal-table">
            <thead><tr><th>Nhân viên</th><th>Vai trò</th><th>Email</th><th>Trạng thái</th></tr></thead>
            <tbody>
                @forelse ($employees as $employee)
                    <tr><td><strong>{{ $employee->HoTen }}</strong></td><td>{{ $employee->vaiTro?->TenVT ?? 'Chưa gán' }}</td><td>{{ $employee->Email }}</td><td><span class="status-pill {{ $employee->TrangThai === 'Hoạt động' ? 'status-pill--good' : 'status-pill--muted' }}">{{ $employee->TrangThai }}</span></td></tr>
                @empty
                    <tr><td colspan="4" class="empty-state">Chưa có dữ liệu tài khoản.</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </section>
@endsection
