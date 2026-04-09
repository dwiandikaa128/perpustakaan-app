@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas Admin')
@section('page-subtitle', 'Riwayat semua aksi yang dilakukan oleh admin')

@section('content')

{{-- Filter --}}
<div class="card mt-3">
    <div style="padding: 15px;">
        <form method="GET" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end;">
            <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari deskripsi, model, admin..." style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            <select name="action" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px;">
                <option value="">Semua Aksi</option>
                @foreach($actionList as $a)
                    <option value="{{ $a }}" {{ $action === $a ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $a)) }}</option>
                @endforeach
            </select>
            <input type="date" name="tanggal" value="{{ $tanggal }}" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px;">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Filter</button>
            <a href="{{ route('admin.activity-log.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-sync-alt"></i> Reset</a>
        </form>
    </div>
</div>

{{-- Tabel Log --}}
<div class="card mt-2">
    <div class="card-header">
        <h3><i class="fas fa-clipboard-list"></i> Riwayat Aktivitas</h3>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Admin</th>
                    <th>Aksi</th>
                    <th>Tipe Data</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td style="white-space: nowrap;">{{ $log->created_at->setTimezone('Asia/Makassar')->format('d/m/Y H:i') }}</td>
                    <td>{{ $log->user->email ?? 'System' }}</td>
                    <td>
                        @php
                            $badgeColors = [
                                'create' => 'background: linear-gradient(135deg, #10b981, #047857)',
                                'update' => 'background: linear-gradient(135deg, #3b82f6, #1d4ed8)',
                                'delete' => 'background: linear-gradient(135deg, #f59e0b, #d97706)',
                                'force_delete' => 'background: linear-gradient(135deg, #ef4444, #b91c1c)',
                                'restore' => 'background: linear-gradient(135deg, #8b5cf6, #6d28d9)',
                                'approve' => 'background: linear-gradient(135deg, #10b981, #047857)',
                                'reject' => 'background: linear-gradient(135deg, #ef4444, #b91c1c)',
                                'return' => 'background: linear-gradient(135deg, #06b6d4, #0891b2)',
                            ];
                            $style = $badgeColors[$log->action] ?? 'background: #6b7280';
                        @endphp
                        <span class="badge" style="{{ $style }}; color: white; padding: 4px 10px; border-radius: 6px; font-size: 11px;">
                            {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                        </span>
                    </td>
                    <td>{{ $log->model_type }}</td>
                    <td>{{ $log->description }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada log aktivitas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
    <div style="padding: 15px; display: flex; justify-content: center;">
        {{ $logs->links() }}
    </div>
    @endif
</div>

@endsection
