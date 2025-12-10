@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="mb-4">Dashboard</h1>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Project Bermasalah</h5>
            </div>
            <div class="card-body">
                @if($problematicProjects->count() > 0)
                    <div class="list-group">
                        @foreach($problematicProjects as $project)
                            <a href="{{ route('projects.show', $project) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $project->name }}</h6>
                                    <small class="text-danger">Progress: {{ $project->progress }}%</small>
                                </div>
                                <small class="text-muted">Ada task overdue dan progress rendah</small>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">Tidak ada project bermasalah</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-graph-up"></i> Statistik Task Selesai per Bulan</h5>
            </div>
            <div class="card-body">
                @if($tasksByMonth->count() > 0)
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th>Jumlah Task Done</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tasksByMonth as $stat)
                                <tr>
                                    <td>{{ DateTime::createFromFormat('!m', $stat->month)->format('F') }} {{ $stat->year }}</td>
                                    <td><span class="badge bg-success">{{ $stat->count }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">Belum ada task yang selesai</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Ringkasan Semua Project</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nama Project</th>
                        <th>Status</th>
                        <th>Total Task</th>
                        <th>Todo</th>
                        <th>Doing</th>
                        <th>Review</th>
                        <th>Done</th>
                        <th>Progress</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($projects as $project)
                        <tr>
                            <td>
                                <a href="{{ route('projects.show', $project) }}">{{ $project->name }}</a>
                                @if($project->is_problematic)
                                    <span class="badge bg-danger ms-2">Bermasalah</span>
                                @endif
                            </td>
                            <td>
                                @if($project->status == 1)
                                    <span class="badge bg-secondary">Planning</span>
                                @elseif($project->status == 2)
                                    <span class="badge bg-primary">On Progress</span>
                                @else
                                    <span class="badge bg-success">Done</span>
                                @endif
                            </td>
                            <td><strong>{{ $project->task_count }}</strong></td>
                            <td>{{ $project->tasks_by_status['todo'] }}</td>
                            <td>{{ $project->tasks_by_status['doing'] }}</td>
                            <td>{{ $project->tasks_by_status['review'] }}</td>
                            <td>{{ $project->tasks_by_status['done'] }}</td>
                            <td>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $project->progress }}%">
                                        {{ $project->progress }}%
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
