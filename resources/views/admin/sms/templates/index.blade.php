@extends('layouts.admin')
@section('title', 'SMS Templates')
@section('page-title', 'SMS Templates')
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>Event</th><th>Title</th><th>Active</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($templates as $t)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $t->event_key }}</td>
                        <td>{{ $t->title }}</td>
                        <td><span class="badge bg-{{ $t->is_active ? 'success' : 'danger' }}">{{ $t->is_active ? 'Yes' : 'No' }}</span></td>
                        <td><a href="{{ route('admin.sms-templates.edit', $t) }}" class="btn btn-sm btn-warning">Edit</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4">No templates</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
