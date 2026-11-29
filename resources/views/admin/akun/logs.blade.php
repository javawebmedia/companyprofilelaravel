<form method="GET" action="{{ url('admin/akun/logs') }}" class="d-flex mb-3">
    <div class="input-group">
        <input type="date" name="tanggal_mulai" class="form-control me-2" value="{{ request('tanggal_mulai', date('Y-m-d')) }}" required>
        <input type="date" name="tanggal_selesai" class="form-control me-2" value="{{ request('tanggal_selesai', date('Y-m-d')) }}" required>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-search me-1" aria-hidden="true"></i>
            Cari
        </button>
    </div>
</form>

<div class="mt-4">
    {{ $logs->links() }}
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">IP Address</th>
            <th scope="col">Aktivitas</th>
            <th scope="col">Tanggal & Waktu</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($logs as $log)
            <tr>
                <th scope="row">{{ $loop->iteration }}</th>
                <td>{{ $log->ip_address }}
                <td>{{ $log->url }}
                    <br><small class="text-muted">{{ $log->user_agent }}</small></td>
                <td>{{ date('d M Y H:i:s', strtotime($log->tanggal_updates)) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">Tidak ada aktivitas ditemukan.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-4">
    {{ $logs->links() }}
</div>