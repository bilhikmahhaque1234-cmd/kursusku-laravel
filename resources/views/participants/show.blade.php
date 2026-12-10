@extends('layouts.app')
@section('title', 'Detail Participant - KursusKu')
@section('content')
<a href="{{ route('participants.index') }}" class="btn btn-outline-light mb-3">← Kembali</a>
<div class="card border-0 mb-3"><div class="card-body d-flex gap-3 align-items-center">
    <img src="{{ $participant->photo_url }}" width="96" height="96" class="rounded-circle" style="object-fit:cover" alt="">
    <div>
        <h3 class="fw-bold mb-1">{{ $participant->name }}</h3>
        <div>{{ $participant->email }}</div>
        <div>{{ $participant->phone ?: '-' }}</div>
    </div>
</div></div>
<div class="card border-0"><div class="card-body">
    <h5>Course yang Diikuti ({{ $participant->enrollments->count() }})</h5>
    <table class="table mb-0">
        @forelse ($participant->enrollments as $e)
            <tr><td><a href="{{ route('courses.show', $e->course) }}">{{ $e->course->name }}</a></td><td>{{ ucfirst($e->status) }}</td><td>{{ $e->created_at?->format('d M Y') }}</td></tr>
        @empty
            <tr><td>Belum mengikuti course.</td></tr>
        @endforelse
    </table>
</div></div>
@endsection
