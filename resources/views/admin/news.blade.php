@extends('admin.dashboard')

@section('admin-css')
<style>
.ne-admin-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin: 10px 0 24px; }
.ne-admin-head h2 { margin: 0; padding: 0; font-weight: bold; }
.ne-admin-table img { width: 96px; height: 56px; object-fit: cover; border-radius: 4px; }
.ne-admin-table td { vertical-align: middle; }
.ne-status { font-size: 12px; font-weight: bold; padding: 3px 10px; border-radius: 20px; white-space: nowrap; }
.ne-status.published { background: #e3f6d8; color: #2f7a10; }
.ne-status.scheduled { background: #fff1cc; color: #8a6300; }
.ne-status.draft { background: #eee; color: #555; }
</style>
@endsection

@section('admin-content')
<div class="container-fluid p-3">
    <div class="ne-admin-head">
        <h2>News Explorer</h2>
        <a href="{{ route('admin-news-create') }}" class="btn btn-primary">+ Add news</a>
    </div>

    @if($news->isEmpty())
        <p class="text-muted">No news yet. Click <strong>Add news</strong> to create the first article.</p>
    @else
    <div class="table-responsive">
        <table class="table table-hover ne-admin-table">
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
            @foreach($news as $n)
                @php
                    $status = !$n->is_published ? 'draft' : ($n->publishedDate()->isFuture() ? 'scheduled' : 'published');
                @endphp
                <tr>
                    <td><img src="{{ asset('news/'.$n->picture) }}" alt=""></td>
                    <td>
                        <a href="{{ route('edit-single-news', $n->id) }}" class="fw-bold text-dark text-decoration-none">{{ $n->title_en }}</a>
                    </td>
                    <td>{{ optional($n->category)->name_en ?? '—' }}</td>
                    <td>{{ $n->sections()->count() ?: ($n->content_en ? 'legacy' : 0) }}</td>
                    <td class="text-nowrap">{{ $n->publishedDate()->format('d M Y H:i') }}</td>
                    <td><span class="ne-status {{ $status }}">{{ ucfirst($status) }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('single-news', $n->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary">View</a>
                        <a href="{{ route('edit-single-news', $n->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
