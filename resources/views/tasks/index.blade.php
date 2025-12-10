@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Tasks</h1>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Task
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Project</th>
                        <th>Priority</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr class="{{ $task->is_overdue ? 'table-danger' : '' }}">
                            <td>
                                {{ $task->title }}
                                @if($task->is_overdue)
                                    <span class="badge bg-danger ms-2">Overdue</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('projects.show', $task->project) }}">
                                    {{ $task->project->name }}
                                </a>
                            </td>
                            <td>
                                @if($task->priority == 1)
                                    <span class="badge bg-secondary">Low</span>
                                @elseif($task->priority == 2)
                                    <span class="badge bg-warning">Medium</span>
                                @else
                                    <span class="badge bg-danger">High</span>
                                @endif
                            </td>
                            <td>{{ $task->deadline->format('d/m/Y') }}</td>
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
                            <td>
                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada task</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
