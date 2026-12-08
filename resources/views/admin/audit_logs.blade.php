@extends('layouts.dashboard')

@section('title', 'Audit & Error Log Monitoring')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="font-size: 1.75rem; margin-bottom: 0.25rem;">Audit & Error Log Monitoring</h1>
        <p style="color: var(--color-text-secondary); margin: 0; font-size: 0.875rem;">
            Pusat audit trail komprehensif: aktivitas otentikasi & mutasi data, pelaporan error otomatis server, dan database trigger MySQL.
        </p>
    </div>
    <div style="display: flex; gap: 0.75rem; align-items: center;">
        @if(app()->environment(['local', 'testing']))
            <form action="{{ route('admin.audit_logs.simulate_error') }}" method="POST" onsubmit="return confirm('Picu simulasi error server untuk pengujian pelaporan otomatis?');">
                @csrf
                <button type="submit" class="btn-paroki btn-danger btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;" title="Uji coba penanganan dan pelaporan error server untuk demo UAS">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Simulasi Error (Demo UAS)</span>
                </button>
            </form>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="alert-paroki alert-success">
        <i class="fa-solid fa-circle-check" style="font-size: 1.25rem;"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

<!-- Tab Navigation Header -->
<div style="display: flex; gap: 0.5rem; border-bottom: 2px solid var(--color-border); margin-bottom: 1.5rem; overflow-x: auto;">
    <a href="{{ route('admin.audit_logs', ['tab' => 'activity']) }}"
       style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.25rem; font-weight: 600; font-size: 0.925rem; text-decoration: none; border-bottom: 3px solid {{ $tab === 'activity' ? 'var(--color-primary)' : 'transparent' }}; color: {{ $tab === 'activity' ? 'var(--color-primary)' : 'var(--color-text-secondary)' }}; margin-bottom: -2px; transition: all 0.2s ease;">
        <i class="fa-solid fa-user-clock"></i>
        <span>1. Log Aktivitas & Login</span>
        <span class="badge-paroki badge-stasi" style="font-size: 0.7rem; padding: 0.15rem 0.5rem;">{{ $activityLogs->total() }}</span>
    </a>

    <a href="{{ route('admin.audit_logs', ['tab' => 'errors']) }}"
       style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.25rem; font-weight: 600; font-size: 0.925rem; text-decoration: none; border-bottom: 3px solid {{ $tab === 'errors' ? 'var(--color-primary)' : 'transparent' }}; color: {{ $tab === 'errors' ? 'var(--color-primary)' : 'var(--color-text-secondary)' }}; margin-bottom: -2px; transition: all 0.2s ease;">
        <i class="fa-solid fa-bug"></i>
        <span>2. Error Reporting Server</span>
        @if($unresolvedCount > 0)
            <span class="badge-paroki badge-draft" style="font-size: 0.7rem; padding: 0.15rem 0.5rem; background-color: #FDF0ED; color: #A8382B; border-color: #F8D7DA;">
                {{ $unresolvedCount }} Baru
            </span>
        @else
            <span class="badge-paroki badge-published" style="font-size: 0.7rem; padding: 0.15rem 0.5rem;">{{ $errorLogs->total() }}</span>
        @endif
    </a>

    <a href="{{ route('admin.audit_logs', ['tab' => 'triggers']) }}"
       style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.25rem; font-weight: 600; font-size: 0.925rem; text-decoration: none; border-bottom: 3px solid {{ $tab === 'triggers' ? 'var(--color-primary)' : 'transparent' }}; color: {{ $tab === 'triggers' ? 'var(--color-primary)' : 'var(--color-text-secondary)' }}; margin-bottom: -2px; transition: all 0.2s ease;">
        <i class="fa-solid fa-database"></i>
        <span>3. Database Trigger Log</span>
        <span class="badge-paroki badge-utama" style="font-size: 0.7rem; padding: 0.15rem 0.5rem;">{{ $dbLogs->total() }}</span>
    </a>
</div>

{{-- ========================================================================= --}}
{{-- TAB 1: LOG AKTIVITAS & LOGIN --}}
{{-- ========================================================================= --}}
@if($tab === 'activity')
<div class="card-paroki" style="padding: 0; overflow: hidden;">
    <div style="padding: 1rem 1.25rem; background-color: var(--color-surface); border-bottom: 1px solid var(--color-border); font-size: 0.85rem; color: var(--color-text-secondary);">
        <i class="fa-solid fa-circle-info" style="color: var(--color-accent); margin-right: 0.35rem;"></i>
        Merekam otomatis setiap aktivitas otentikasi (login berhasil, gagal login, logout) serta mutasi data (CREATE, UPDATE, DELETE) pada modul Berita, Renungan, Jadwal Misa, Agenda, Galeri, dan Pengguna.
    </div>
    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th style="width: 155px;">Waktu</th>
                    <th style="width: 120px;">Event</th>
                    <th style="width: 110px;">Modul</th>
                    <th style="width: 160px;">Pengguna</th>
                    <th>Deskripsi Aktivitas</th>
                    <th style="width: 140px;">IP / Perangkat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activityLogs as $act)
                    <tr>
                        <td style="font-size: 0.825rem; white-space: nowrap;">
                            {{ $act->created_at ? $act->created_at->format('d/m/Y H:i:s') : '-' }}
                        </td>
                        <td>
                            @php
                                $badgeClass = match($act->event) {
                                    'LOGIN' => 'badge-published',
                                    'LOGIN_FAILED' => 'badge-draft',
                                    'LOGOUT' => 'badge-stasi',
                                    'CREATE' => 'badge-published',
                                    'UPDATE' => 'badge-utama',
                                    'DELETE' => 'badge-danger',
                                    default => 'badge-stasi'
                                };
                            @endphp
                            <span class="badge-paroki {{ $badgeClass }}" style="font-size: 0.725rem;">
                                {{ $act->event }}
                            </span>
                        </td>
                        <td>
                            <strong>{{ $act->module }}</strong>
                        </td>
                        <td>
                            <strong style="font-size: 0.85rem;">{{ $act->user_name ?? ($act->user?->name ?? 'Tamu') }}</strong>
                            <div style="font-size: 0.725rem; color: var(--color-text-secondary);">
                                Role: {{ $act->user_role ?? ($act->user?->role?->name ?? 'guest') }}
                            </div>
                        </td>
                        <td style="font-size: 0.875rem;">
                            {{ $act->description }}
                        </td>
                        <td style="font-size: 0.775rem;">
                            <code style="font-family: monospace; background: var(--color-surface); padding: 0.15rem 0.35rem; border-radius: var(--radius-sm);">
                                {{ $act->ip_address ?? '-' }}
                            </code>
                            @if($act->user_agent)
                                <details style="cursor: pointer; margin-top: 0.25rem;">
                                    <summary style="font-size: 0.7rem; color: var(--color-secondary);">Info Perangkat</summary>
                                    <div style="font-size: 0.675rem; color: var(--color-text-secondary); max-width: 180px; word-break: break-all; margin-top: 0.2rem;">
                                        {{ $act->user_agent }}
                                    </div>
                                </details>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2.5rem; color: var(--color-text-secondary);">
                            Belum ada catatan aktivitas sistem yang terekam.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 1.5rem;">
    {{ $activityLogs->appends(['tab' => 'activity'])->links('vendor.pagination.paroki') }}
</div>
@endif

{{-- ========================================================================= --}}
{{-- TAB 2: ERROR REPORTING SERVER --}}
{{-- ========================================================================= --}}
@if($tab === 'errors')
<div class="card-paroki" style="padding: 0; overflow: hidden;">
    <div style="padding: 1rem 1.25rem; background-color: var(--color-surface); border-bottom: 1px solid var(--color-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
        <div style="font-size: 0.85rem; color: var(--color-text-secondary);">
            <i class="fa-solid fa-server" style="color: var(--color-accent); margin-right: 0.35rem;"></i>
            Setiap exception dan kegagalan aplikasi otomatis dicatat ke tabel <code>error_logs</code>, berkas <code>storage/logs/laravel.log</code>, serta Webhook notifikasi developer (Discord/Slack).
        </div>
        <div>
            @if(config('services.error_report.webhook_url'))
                <span class="badge-paroki badge-published" style="font-size: 0.75rem;">
                    <i class="fa-solid fa-link" style="margin-right: 0.25rem;"></i> Webhook Aktif
                </span>
            @else
                <span class="badge-paroki badge-stasi" style="font-size: 0.75rem;">
                    <i class="fa-solid fa-link-slash" style="margin-right: 0.25rem;"></i> Webhook Opsional (Belum diisi di .env)
                </span>
            @endif
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th style="width: 155px;">Waktu</th>
                    <th style="width: 90px;">Level</th>
                    <th>Pesan Kesalahan & Exception</th>
                    <th>Lokasi File & Baris</th>
                    <th>Endpoint / URL</th>
                    <th style="width: 110px;">Status</th>
                    <th style="width: 120px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($errorLogs as $err)
                    <tr style="{{ !$err->is_resolved ? 'background-color: #FFFDFB;' : '' }}">
                        <td style="font-size: 0.825rem; white-space: nowrap;">
                            {{ $err->created_at ? $err->created_at->format('d/m/Y H:i:s') : '-' }}
                        </td>
                        <td>
                            <span class="badge-paroki {{ $err->level === 'CRITICAL' || $err->level === 'ERROR' ? 'badge-danger' : 'badge-draft' }}" style="font-size: 0.725rem;">
                                {{ $err->level }}
                            </span>
                        </td>
                        <td>
                            <strong style="color: #A8382B; font-size: 0.9rem;">{{ $err->message }}</strong>
                            <div style="font-size: 0.75rem; color: var(--color-text-secondary); margin-top: 0.2rem;">
                                <code>{{ $err->exception_class }}</code>
                            </div>
                            @if($err->stack_trace)
                                <details style="cursor: pointer; margin-top: 0.4rem;">
                                    <summary style="font-size: 0.75rem; color: var(--color-primary); font-weight: 600;">Lihat Stack Trace Lengkap</summary>
                                    <pre style="background: #231710; color: #FAF7F2; padding: 0.75rem; border-radius: var(--radius-sm); font-size: 0.725rem; line-height: 1.4; max-height: 250px; overflow-y: auto; margin-top: 0.35rem; font-family: monospace;">{{ $err->stack_trace }}</pre>
                                </details>
                            @endif
                        </td>
                        <td style="font-size: 0.8rem; word-break: break-all;">
                            {{ basename($err->file) }}:<strong>{{ $err->line }}</strong>
                            <div style="font-size: 0.7rem; color: var(--color-text-secondary);" title="{{ $err->file }}">
                                {{ Str::limit($err->file, 35) }}
                            </div>
                        </td>
                        <td style="font-size: 0.8rem;">
                            <span class="badge-paroki badge-stasi" style="font-size: 0.675rem; padding: 0.1rem 0.35rem;">{{ $err->method ?? 'GET' }}</span>
                            <div style="font-size: 0.75rem; color: var(--color-text-primary); margin-top: 0.2rem; word-break: break-all;">
                                {{ $err->url ?? '-' }}
                            </div>
                        </td>
                        <td>
                            @if($err->is_resolved)
                                <span class="badge-paroki badge-published" style="font-size: 0.725rem;">
                                    <i class="fa-solid fa-check" style="margin-right: 0.25rem;"></i> Selesai
                                </span>
                            @else
                                <span class="badge-paroki badge-draft" style="font-size: 0.725rem; background-color: #FDF0ED; color: #A8382B; border: 1px solid #ECCACA;">
                                    <i class="fa-solid fa-circle-exclamation" style="margin-right: 0.25rem;"></i> Terbuka
                                </span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @if(!$err->is_resolved)
                                <form action="{{ route('admin.audit_logs.resolve_error', $err->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-paroki btn-secondary btn-sm" style="font-size: 0.75rem; padding: 0.35rem 0.65rem;" title="Tandai issue error ini sudah diselesaikan">
                                        <i class="fa-solid fa-check-double"></i> Tandai Selesai
                                    </button>
                                </form>
                            @else
                                <span style="font-size: 0.75rem; color: var(--color-text-secondary);">&mdash;</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2.5rem; color: var(--color-text-secondary);">
                            <i class="fa-solid fa-shield-cat" style="font-size: 2rem; opacity: 0.3; margin-bottom: 0.5rem; display: block;"></i>
                            Tidak ada catatan error server. Sistem beroperasi dengan normal dan stabil.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 1.5rem;">
    {{ $errorLogs->appends(['tab' => 'errors'])->links('vendor.pagination.paroki') }}
</div>
@endif

{{-- ========================================================================= --}}
{{-- TAB 3: DATABASE TRIGGER LOG --}}
{{-- ========================================================================= --}}
@if($tab === 'triggers')
<div class="card-paroki" style="padding: 0; overflow: hidden;">
    <div style="padding: 1rem 1.25rem; background-color: var(--color-surface); border-bottom: 1px solid var(--color-border); font-size: 0.85rem; color: var(--color-text-secondary);">
        <i class="fa-solid fa-database" style="color: var(--color-accent); margin-right: 0.35rem;"></i>
        Dicatat otomatis langsung oleh <strong>MySQL Triggers (Engine-level)</strong> pada 4 tabel utama: <code>users</code>, <code>beritas</code>, <code>renungans</code>, dan <code>jadwal_ekaristis</code>. Seluruh manipulasi langsung dari phpMyAdmin / HeidiSQL tetap terlacak otomatis.
    </div>
    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th style="width: 155px;">Waktu Perubahan</th>
                    <th style="width: 120px;">Tabel Target</th>
                    <th style="width: 80px;">ID Record</th>
                    <th style="width: 90px;">Aksi</th>
                    <th style="width: 150px;">Database User</th>
                    <th>Snapshot Perubahan Data (OLD & NEW JSON)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dbLogs as $dbLog)
                    <tr>
                        <td style="font-size: 0.825rem; white-space: nowrap;">
                            {{ $dbLog->changed_at ? $dbLog->changed_at->format('d/m/Y H:i:s') : '-' }}
                        </td>
                        <td>
                            <code>{{ $dbLog->table_name }}</code>
                        </td>
                        <td>
                            <strong>#{{ $dbLog->record_id }}</strong>
                        </td>
                        <td>
                            @php
                                $actBadge = match($dbLog->action) {
                                    'INSERT' => 'badge-published',
                                    'UPDATE' => 'badge-utama',
                                    'DELETE' => 'badge-danger',
                                    default => 'badge-stasi'
                                };
                            @endphp
                            <span class="badge-paroki {{ $actBadge }}" style="font-size: 0.725rem;">
                                {{ $dbLog->action }}
                            </span>
                        </td>
                        <td style="font-size: 0.825rem; font-family: monospace;">
                            {{ $dbLog->db_user }}
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                                @if($dbLog->old_data)
                                    <details style="cursor: pointer; font-size: 0.75rem; flex: 1; min-width: 200px;">
                                        <summary style="color: #A8382B; font-weight: 600;">Data Sebelum (OLD)</summary>
                                        <pre style="background: var(--color-bg); padding: 0.5rem; border-radius: var(--radius-sm); border: 1px solid var(--color-border); margin-top: 0.25rem; overflow-x: auto; font-size: 0.725rem;">{{ json_encode($dbLog->old_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </details>
                                @endif

                                @if($dbLog->new_data)
                                    <details style="cursor: pointer; font-size: 0.75rem; flex: 1; min-width: 200px;" open>
                                        <summary style="color: #2E5E35; font-weight: 600;">Data Sesudah (NEW)</summary>
                                        <pre style="background: var(--color-bg); padding: 0.5rem; border-radius: var(--radius-sm); border: 1px solid var(--color-border); margin-top: 0.25rem; overflow-x: auto; font-size: 0.725rem;">{{ json_encode($dbLog->new_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </details>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2.5rem; color: var(--color-text-secondary);">
                            Belum ada riwayat audit log MySQL Trigger yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 1.5rem;">
    {{ $dbLogs->appends(['tab' => 'triggers'])->links('vendor.pagination.paroki') }}
</div>
@endif

@endsection
