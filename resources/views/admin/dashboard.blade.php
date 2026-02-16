@extends('layouts.admin')

@section('title', 'لوحة تحكم الادمن')
@section('page-title', 'لوحة تحكم الادمن')

@section('top-actions')
    <a href="{{ route('user.batches.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> رفع ملف جديد
    </a>
@endsection

@section('content')

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: all 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }

    .stat-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .stat-card-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .stat-card-icon.blue {
        background: #e3f2fd;
        color: #2196f3;
    }

    .stat-card-icon.green {
        background: #e8f5e9;
        color: #4caf50;
    }

    .stat-card-icon.orange {
        background: #fff3e0;
        color: #ff9800;
    }

    .stat-card-icon.purple {
        background: #f3e5f5;
        color: #9c27b0;
    }

    .stat-card-value {
        font-size: 32px;
        font-weight: bold;
        color: #333;
        margin-bottom: 5px;
    }

    .stat-card-label {
        font-size: 14px;
        color: #666;
    }

    .progress-bar {
        width: 100%;
        height: 8px;
        background: #f0f0f0;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 10px;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #667eea, #764ba2);
        transition: width 0.5s;
    }

    .recent-section {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }

    .recent-section h3 {
        margin-bottom: 20px;
        color: #333;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table th {
        background: #f8f9fa;
        padding: 12px;
        text-align: right;
        font-size: 13px;
        color: #666;
        font-weight: 600;
    }

    table td {
        padding: 12px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 14px;
    }

    table tr:hover {
        background: #f8f9fa;
    }

    .badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-success {
        background: #d4edda;
        color: #155724;
    }

    .badge-warning {
        background: #fff3cd;
        color: #856404;
    }

    .badge-danger {
        background: #f8d7da;
        color: #721c24;
    }

    .empty-state {
        text-align: center;
        padding: 40px;
        color: #999;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.5;
    }
</style>

<!-- إحصائيات عامة -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-value">{{ $stats['total_batches'] }}</div>
                <div class="stat-card-label">إجمالي المجموعات</div>
            </div>
            <div class="stat-card-icon blue">
                <i class="fas fa-layer-group"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-value">{{ $stats['total_cards'] }}</div>
                <div class="stat-card-label">إجمالي البطاقات</div>
            </div>
            <div class="stat-card-icon green">
                <i class="fas fa-id-card"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-value">{{ $stats['unused_cards'] ?? 0}}</div>
                <div class="stat-card-label">بطاقات غير مستخدمة</div>
            </div>
            <div class="stat-card-icon orange">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-value">{{ $stats['used_cards'] }}</div>
                <div class="stat-card-label">بطاقات مستخدمة</div>
            </div>
            <div class="stat-card-icon purple">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>
</div>

<!-- حد الاستخدام -->
<div class="content-card">
    <h3><i class="fas fa-chart-pie"></i> استخدام الحساب</h3>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
        <div>
            <span style="font-size: 24px; font-weight: bold; color: #667eea;">{{ $stats['cards_used'] ?? 0 }}</span>
            <span style="color: #999;"> / {{ $stats['cards_limit'] ?? 0 }} بطاقة</span>
        </div>
        <div>
            {{-- <span class="badge badge-{{ $stats['usage_percentage'] > 80 ? 'danger' : ($stats['usage_percentage'] > 50 ? 'warning' : 'success') }}">
                {{ $stats['usage_percentage'] }}% مستخدم
            </span> --}}
        </div>
    </div>
    <div class="progress-bar">
        <div class="progress-fill" style="width: {{ $stats['usage_percentage'] }}%"></div>
    </div>
    <p style="margin-top: 10px; font-size: 13px; color: #666;">
        لديك {{ $stats['cards_remaining'] ?? 0 }} بطاقة متبقية في خطتك الحالية
    </p>
</div>

<!-- آخر المجموعات -->
<div class="recent-section">
    <h3><i class="fas fa-history"></i> آخر المجموعات</h3>
    
    @if($recentBatches->count() > 0)
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>اسم المجموعة</th>
                    <th>عدد البطاقات</th>
                    <th>المستخدمة</th>
                    <th>التاريخ</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentBatches as $batch)
                <tr>
                    <td>
                        <strong>{{ $batch->batch_name }}</strong><br>
                        <small style="color: #999;">{{ $batch->file_name }}</small>
                    </td>
                    <td>{{ $batch->cards_count }}</td>
                    <td>
                        <span class="badge badge-success">
                            {{-- {{ $batch->cards->where('status', 'used')->count() }} --}}
                       {{ $batch->used_cards_count }}

                        </span>
                    </td>
                    <td>{{ $batch->created_at->diffForHumans() }}</td>
                    <td>
                        <a href="{{ route('batches.show', $batch->id) }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;">
                            <i class="fas fa-eye"></i> عرض
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="empty-state">
        <i class="fas fa-inbox"></i>
        <p>لا توجد مجموعات بعد</p>
        <a href="{{ route('user.batches.create') }}" class="btn btn-primary" style="margin-top: 15px;">
            <i class="fas fa-plus"></i> رفع أول ملف
        </a>
    </div>
    @endif
</div>

<!-- إحصائيات API -->
<div class="content-card">
    <h3><i class="fas fa-key"></i> إحصائيات API</h3>
    <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr); margin: 0;">
        <div style="text-align: center; padding: 15px;">
            <div style="font-size: 24px; font-weight: bold; color: #667eea;">{{ $apiStats['total_keys'] }}</div>
            <div style="font-size: 13px; color: #666;">مفاتيح API</div>
        </div>
        {{-- <div style="text-align: center; padding: 15px; border-right: 1px solid #f0f0f0; border-left: 1px solid #f0f0f0;">
            <div style="font-size: 24px; font-weight: bold; color: #4caf50;">{{ $apiStats['active_keys'] }}</div>
            <div style="font-size: 13px; color: #666;">مفعّلة</div>
        </div> --}}
        <div style="text-align: center; padding: 15px;">
            <div style="font-size: 24px; font-weight: bold; color: #ff9800;">{{ number_format($apiStats['total_requests']) }}</div>
            <div style="font-size: 13px; color: #666;">إجمالي الطلبات</div>
        </div>
    </div>
</div>

@endsection
