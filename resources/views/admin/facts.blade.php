@extends('admin.dashboard')

@section('admin-css')
<style>
.fh-admin-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin: 10px 0 24px; }
.fh-admin-head h2 { margin: 0; padding: 0; font-weight: bold; }
.fh-admin-table img { width: 96px; height: 56px; object-fit: cover; border-radius: 4px; }
.fh-admin-table td { vertical-align: middle; }
.fh-status { font-size: 12px; font-weight: bold; padding: 3px 10px; border-radius: 20px; white-space: nowrap; }
.fh-status.published { background: #e3f6d8; color: #2f7a10; }
.fh-status.scheduled { background: #fff1cc; color: #8a6300; }
.fh-status.draft { background: #eee; color: #555; }
</style>
@endsection

@section('admin-content')
<div class="container-fluid p-3">
    <div class="fh-admin-head">
        <h2>Facts Hub</h2>
        <a href="{{ route('admin-facts-create') }}" class="btn btn-primary">+ Add fact</a>
    </div>

    @if($facts->isEmpty())
        <p class="text-muted">No facts yet. Click <strong>Add fact</strong> to create the first article.</p>
    @else
    <div class="table-responsive">
        <table class="table table-hover fh-admin-table">
            <thead>
                <tr>
                    <th></th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Sections</th>
                    <th>Publish date</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($facts as $n)
                @php
                    $status = !$n->is_published ? 'draft' : ($n->publishedDate()->isFuture() ? 'scheduled' : 'published');
                @endphp
                <tr>
                    <td><img src="{{ asset('facts/'.$n->picture) }}" alt=""></td>
                    <td>
                        <a href="{{ route('edit-single-fact', $n->id) }}" class="fw-bold text-dark text-decoration-none">{{ $n->title_en }}</a>
                    </td>
                    <td>{{ optional($n->category)->name_en ?? '—' }}</td>
                    <td>{{ $n->sections()->count() }}</td>
                    <td class="text-nowrap">{{ $n->publishedDate()->format('d M Y H:i') }}</td>
                    <td><span class="fh-status {{ $status }}">{{ ucfirst($status) }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('single-fact', $n->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary">View</a>
                        <a href="{{ route('edit-single-fact', $n->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
