@extends('admin.dashboard')

@section('admin-css')
<style type="text/css">
	.llms-form{
		padding:20px;
		background: #f3f3f3;
	}
	.llms-form textarea{
		font-family: Consolas, Menlo, monospace;
		font-size: 14px;
		line-height: 1.5;
	}
	.llms-help{
		color:#555;
		margin-bottom:15px;
	}
</style>
@endsection
@section('admin-content')
<div class="container p-3">
	<h2 class="main-heading">llms.txt</h2>
	<p class="llms-help">
		This text is served at <a href="{{ route('llms-txt') }}" target="_blank" rel="noopener">{{ url('/llms.txt') }}</a>.
		It tells AI assistants and language models what the site is about and which pages to read.
		Write it in Markdown: a <code># Title</code>, a short <code>&gt; summary</code>, then <code>## Sections</code> with lists of links such as
		<code>- [Page name](https://...): description</code>.
		@if($updatedAt)
			<br>Last saved: {{ \Illuminate\Support\Carbon::parse($updatedAt)->format('d.m.Y H:i') }}
		@endif
	</p>
	<form class="llms-form" action="{{ route('save-llms-txt') }}" method="POST">
		{{ csrf_field() }}
		<textarea class="w-100" rows="30" name="content" spellcheck="false">{{ old('content', $content) }}</textarea>
		<br>
		<button class="btn-green submit-btn">Save Changes</button>
	</form>
	<form class="mt-3" action="{{ route('reset-llms-txt') }}" method="POST"
		onsubmit="return confirm('Replace the current llms.txt with the default content? Your changes will be lost.');">
		{{ csrf_field() }}
		<button class="btn btn-outline-secondary btn-sm">Restore default content</button>
	</form>
</div>
@endsection
