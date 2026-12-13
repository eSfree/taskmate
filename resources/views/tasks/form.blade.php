@extends('layouts.app')
@section('title', $heading.' - TaskMate')
@section('content')
<h2 class="h3 mb-4">{{ $heading }}</h2>
<form class="card p-4" method="POST" action="{{ $task->exists ? route('tasks.update', $task) : route('tasks.store') }}">
    @csrf
    @if ($task->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nama tugas</label><input class="form-control" name="title" value="{{ old('title', $task->title) }}" required>@error('title')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label class="form-label">Mata kuliah</label><input class="form-control" name="course_name" value="{{ old('course_name', $task->course_name) }}" required>@error('course_name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        <div class="col-12"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description" rows="4">{{ old('description', $task->description) }}</textarea></div>
        <div class="col-md-6"><label class="form-label">Tanggal pemberian</label><input class="form-control" type="date" name="assigned_date" value="{{ old('assigned_date', optional($task->assigned_date)->toDateString()) }}" required></div>
        <div class="col-md-6"><label class="form-label">Deadline</label><input class="form-control" type="date" name="deadline" value="{{ old('deadline', optional($task->deadline)->toDateString()) }}" required>@error('deadline')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label class="form-label">Prioritas</label><select class="form-select" name="priority">@foreach (['Rendah','Sedang','Tinggi'] as $priority)<option @selected(old('priority', $task->priority ?? 'Sedang') === $priority)>{{ $priority }}</option>@endforeach</select></div>
        <div class="col-md-6"><label class="form-label">Status</label><select class="form-select" name="status">@foreach (['Belum Dikerjakan','Sedang Dikerjakan','Selesai'] as $status)<option @selected(old('status', $task->status ?? 'Belum Dikerjakan') === $status)>{{ $status }}</option>@endforeach</select></div>
    </div>
    <div class="mt-4 d-flex gap-2"><button class="btn btn-primary" type="submit">Simpan</button><a class="btn btn-outline-secondary" href="{{ route('tasks.index') }}">Batal</a></div>
</form>
@endsection
