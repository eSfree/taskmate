@extends('layouts.app')
@section('title', $task->title.' - TaskMate')
@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between"><div><h2 class="h3">{{ $task->title }}</h2><p class="text-secondary">{{ $task->course_name }}</p></div><span class="badge badge-{{ $task->reminder_class }}">{{ $task->reminder }}</span></div>
    <p>{{ $task->description ?: 'Tidak ada deskripsi.' }}</p>
    <dl class="row"><dt class="col-sm-3">Tanggal pemberian</dt><dd class="col-sm-9">{{ $task->assigned_date->translatedFormat('d F Y') }}</dd><dt class="col-sm-3">Deadline</dt><dd class="col-sm-9">{{ $task->deadline->translatedFormat('d F Y') }}</dd><dt class="col-sm-3">Prioritas</dt><dd class="col-sm-9">{{ $task->priority }}</dd><dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ $task->status }}</dd></dl>
    <a class="btn btn-outline-primary" href="{{ route('tasks.edit', $task) }}">Edit</a>
    <a class="btn btn-outline-secondary" href="{{ route('tasks.index') }}">Kembali</a>
</div>
@endsection
