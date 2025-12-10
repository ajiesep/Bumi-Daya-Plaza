@extends('layouts.app')

@section('title', 'Detail Project')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>{{ $project->name }}</h1>
    <div>
        <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Informasi Project</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Tanggal Mulai</th>
                        <td>{{ $project->start_date->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Selesai</th>
                        <td>{{ $project->end_date->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($project->status == 1)
                                <span class="badge bg-secondary">Planning</span>
                            @elseif($project->status == 2)
                                <span class="badge bg-primary">On Progress</span>
                            @else
                                <span class="badge bg-success">Done</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Total Task</th>
                        <td><span class="badge bg-info">{{ $project->task_count }}</span></td>
                    </tr>
                    <tr>
                        <th>Progress</th>
                        <td>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" style="width: {{ $project->progress }}%">
                                    {{ $project->progress }}%
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th>Status Project</th>
                        <td>
                            @if($project->is_problematic)
                                <span class="badge bg-danger">Bermasalah</span>
                            @else
                                <span class="badge bg-success">Normal</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Rekap Task per Status</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="border rounded p-3">
                            <h3 class="text-secondary">{{ $project->tasks_by_status['todo'] }}</h3>
                            <small class="text-muted">Todo</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="border rounded p-3">
                            <h3 class="text-primary">{{ $project->tasks_by_status['doing'] }}</h3>
                            <small class="text-muted">Doing</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3">
                            <h3 class="text-warning">{{ $project->tasks_by_status['review'] }}</h3>
                            <small class="text-muted">Review</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3">
                            <h3 class="text-success">{{ $project->tasks_by_status['done'] }}</h3>
                            <small class="text-muted">Done</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Task</h5>
        <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Task
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Priority</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($project->tasks as $task)
                        <tr class="{{ $task->is_overdue ? 'table-danger' : '' }}">
                            <td>
                                {{ $task->title }}
                                @if($task->is_overdue)
                                    <span class="badge bg-danger ms-2">Overdue</span>
                                @endif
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
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada task</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
