@extends('layouts.app')

@section('title', 'Projects')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Projects</h1>
    <a href="{{ route('projects.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Project
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Status</th>
                        <th>Total Task</th>
                        <th>Progress</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td>
                                {{ $project->name }}
                                @if($project->is_problematic)
                                    <span class="badge bg-danger ms-2">Bermasalah</span>
                                @endif
                            </td>
                            <td>{{ $project->start_date->format('d/m/Y') }}</td>
                            <td>{{ $project->end_date->format('d/m/Y') }}</td>
                            <td>
                                @if($project->status == 1)
                                    <span class="badge bg-secondary">Planning</span>
                                @elseif($project->status == 2)
                                    <span class="badge bg-primary">On Progress</span>
                                @else
                                    <span class="badge bg-success">Done</span>
                                @endif
                            </td>
                            <td><span class="badge bg-info">{{ $project->task_count }}</span></td>
                            <td>
                                <div class="progress" style="width: 100px;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $project->progress }}%">
                                        {{ $project->progress }}%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline">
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
                            <td colspan="7" class="text-center text-muted">Belum ada project</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
