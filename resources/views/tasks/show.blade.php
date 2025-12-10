@extends('layouts.app')

@section('title', 'Detail Task')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>{{ $task->title }}</h1>
    <div>
        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Informasi Task</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">Project</th>
                        <td>
                            <a href="{{ route('projects.show', $task->project) }}">
                                {{ $task->project->name }}
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <th>Priority</th>
                        <td>
                            @if($task->priority == 1)
                                <span class="badge bg-secondary">Low</span>
                            @elseif($task->priority == 2)
                                <span class="badge bg-warning">Medium</span>
                            @else
                                <span class="badge bg-danger">High</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Deadline</th>
                        <td>
                            {{ $task->deadline->format('d/m/Y') }}
                            @if($task->is_overdue)
                                <span class="badge bg-danger ms-2">Overdue</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($task->status == 1)
                                <span class="badge bg-secondary">Todo</span>
                            @elseif($task->status == 2)
                                <span class="badge bg-primary">Doing</span>
                            @elseif($task->status == 3)
                                <span class="badge bg-warning">Review</span>
                            @else
                                <span class="badge bg-success">Done</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $task->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Terakhir Update</th>
                        <td>{{ $task->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Deskripsi</h5>
            </div>
            <div class="card-body">
                <p>{{ $task->description ?: 'Tidak ada deskripsi' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-warning">
                <h5 class="mb-0">Aksi</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit Task
                    </a>
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Yakin ingin menghapus?')">
                            <i class="bi bi-trash"></i> Hapus Task
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
