@extends('layouts.app')
@section('title', 'Dashboard - TaskMate')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h2 class="h3 mb-1">Dashboard</h2><p class="text-secondary mb-0">Pantau tugas dan deadline dalam satu tempat.</p></div>
    <a class="btn btn-primary" href="{{ route('tasks.create') }}">Tambah tugas</a>
</div>
<div class="row g-3 mb-4">
    @foreach ([['Total tugas', $total, 'blue'], ['Belum selesai', $pending, 'orange'], ['Selesai', $completed, 'green'], ['Mendekati deadline', $urgent, 'red']] as [$label, $value, $color])
        <div class="col-md-6 col-xl-3"><div class="card p-4"><div class="text-secondary small">{{ $label }}</div><div class="display-6 fw-bold">{{ $value }}</div></div></div>
    @endforeach
</div>
<div class="row g-4">
    <div class="col-lg-7"><div class="card p-4"><h3 class="h5">Tugas dengan deadline terdekat</h3><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Tugas</th><th>Deadline</th><th>Pengingat</th></tr></thead><tbody>@forelse ($upcoming as $task)<tr><td>{{ $task->title }}<div class="small text-secondary">{{ $task->course_name }}</div></td><td>{{ $task->deadline->translatedFormat('d M Y') }}</td><td><span class="badge badge-{{ $task->reminder_class }}">{{ $task->reminder }}</span></td></tr>@empty<tr><td colspan="3">Belum ada tugas.</td></tr>@endforelse</tbody></table></div></div></div>
    <div class="col-lg-5"><div class="card p-4"><h3 class="h5">Ringkasan status</h3><canvas id="statusChart"></canvas></div></div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
<script>new Chart(document.getElementById('statusChart'), { type: 'doughnut', data: { labels: ['Belum selesai', 'Selesai'], datasets: [{ data: [{{ $pending }}, {{ $completed }}], backgroundColor: ['#f97316', '#16a34a'] }] } });</script>
@endpush
