@extends('layouts.admin')

@section('title', 'Detail Activity Log')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1"><i class="bi bi-activity me-2"></i>Detail Activity Log</h4>
            <p class="text-muted mb-0">{{ $activityLog->created_at->format('d M Y H:i:s') }}</p>
        </div>
        <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Informasi Log</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th style="width: 150px;">User</th>
                            <td>{{ $activityLog->user?->name ?? 'System' }}</td>
                        </tr>
                        <tr>
                            <th>Action</th>
                            <td>
                                <span class="badge bg-{{ $activityLog->action_color }}">
                                    {{ $activityLog->action_label }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $activityLog->description }}</td>
                        </tr>
                        <tr>
                            <th>Model</th>
                            <td>
                                @if($activityLog->model_type)
                                    {{ class_basename($activityLog->model_type) }} #{{ $activityLog->model_id }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>IP Address</th>
                            <td>{{ $activityLog->ip_address ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>User Agent</th>
                            <td><small class="text-muted">{{ $activityLog->user_agent ?? '-' }}</small></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            @if($activityLog->old_values)
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">Data Sebelum</h6>
                    </div>
                    <div class="card-body">
                        <pre class="mb-0" style="max-height: 300px; overflow: auto;"><code>{{ json_encode($activityLog->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                    </div>
                </div>
            @endif

            @if($activityLog->new_values)
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">Data Sesudah</h6>
                    </div>
                    <div class="card-body">
                        <pre class="mb-0" style="max-height: 300px; overflow: auto;"><code>{{ json_encode($activityLog->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
