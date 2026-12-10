@extends('layouts.app')
@section('title', 'Audit Log - KursusKu')
@section('content')
<h2 class="fw-bold text-white mb-3">Audit Log Aktivitas</h2>
<form class="row g-2 mb-3">
    @foreach (['action' => ['CREATE','UPDATE','DELETE','LOGIN','LOGOUT'], 'module' => ['Course','Participant','Enrollment','Auth']] as $name => $opts)
        <div class="col-md-2"><select name="{{ $name }}" class="form-select">
            <option value="">Semua {{ $name }}</option>
            @foreach ($opts as $o)<option @selected(request($name) === $o)>{{ $o }}</option>@endforeach
        </select></div>
    @endforeach
    <div class="col-md-3"><input name="user" value="{{ request('user') }}" class="form-control" placeholder="Nama user"></div>
    <div class="col-md-3"><input type="date" name="date" value="{{ request('date') }}" class="form-control"></div>
    <div class="col-md-2"><button class="btn btn-primary">Filter</button> <a href="{{ route('audit.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</form>
<div class="card border-0"><div class="table-responsive"><table class="table table-hover mb-0">
    <thead><tr><th>Waktu</th><th>User</th><th>Role</th><th>Action</th><th>Module</th><th>Record ID</th><th>Description</th><th>IP</th></tr></thead>
    <tbody>
    @forelse ($logs as $l)
        <tr><td>{{ $l->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td><td>{{ $l->user_name }}</td><td>{{ $l->user_role }}</td><td>{{ $l->action }}</td><td>{{ $l->module }}</td><td>{{ $l->record_id ?? '-' }}</td><td>{{ $l->description }}</td><td>{{ $l->ip_address }}</td></tr>
    @empty
        <tr><td colspan="8" class="text-center">Belum ada log.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $logs->links() }}</div>
@endsection
