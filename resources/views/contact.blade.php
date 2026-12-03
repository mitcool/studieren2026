@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage('Contact us', 'Contact us', 'ContactPage', ['about' => ['@id' => Schema::id('organization')]]),
	Schema::breadcrumbs(['Contact' => null]),
) }}
@endpush

@php
	$de = Session::get('locale') == 'de';
	// Drop a photo at public/images/contact-cover.jpg to replace the default cover.
	$cover = file_exists(public_path('images/contact-cover.jpg')) ? 'images/contact-cover.jpg' : 'images/programs-bgn.png';
	// Line icons for the three cards, in order: book, lecturer, briefcase.
	$icons = [
		'<path d="M32 17C26 12 16 11 7 13v38c9-2 19-1 25 4 6-5 16-6 25-4V13c-9-2-19-1-25 4Z"/><path d="M32 17v38"/><path d="M13 23c4.5-.8 9-.4 13 1M13 30c4.5-.8 9-.4 13 1M13 37c4.5-.8 9-.4 13 1"/><path d="M40 13.5V30l4-4 4 4V12.5"/>',
		'<circle cx="31" cy="13" r="7"/><path d="M17 33c0-7.5 6.3-13 14-13s14 5.5 14 13"/><path d="M45 29l5-5"/><circle cx="51.5" cy="22.5" r="2.5"/><path d="M8 33h48l-5 9H13z"/><path d="M19 42l2 15M45 42l-2 15"/>',
		'<rect x="8" y="20" width="48" height="34" rx="5"/><path d="M24 20v-5a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v5"/><path d="M8 35h20M36 35h20"/><rect x="28" y="31" width="8" height="8" rx="1.5"/>',
	];
@endphp

@section('title'){{ $meta?->title ?: 'Contact Us | Promotionsberatung.net' }}@endsection

@section('description'){{ $meta?->description }}@endsection

@section('css')
<style type="text/css">
	.contact-cover{
		height: clamp(220px, 32vw, 420px);
		background: #9AA5AE; /* shown until the photo loads */
		overflow: hidden;
	}
	.contact-cover img{
		width: 100%;
		height: 100%;
		object-fit: cover;
		object-position: center;
		display: block;
	}

	/* Grey intro band */
	.contact-intro{
		background: #EFEFEF;
		color: #1F2A44;
		padding: 40px 16px 48px;
		text-align: center;
	}
	.contact-heading{
		font-family: 'Montserrat', sans-serif;
		font-weight: 400;
		font-size: clamp(1.9rem, 3.2vw, 2.6rem);
		margin: 0;
		color: #1F2A44;
	}
	.contact-rule{
		display: block;
		width: 330px;
		max-width: 70%;
		height: 4px;
		background: #E3C68A;
		margin: 14px auto 22px;
	}
	.contact-lead{
		max-width: 1000px;
		margin: 0 auto;
		font-style: italic;
		font-size: 17px;
		line-height: 1.5;
	}

	/* Navy band with the three cards */
	.contact-cards{
		background: #0E3C64;
		padding: 56px 16px 64px;
	}
	.contact-cards-grid{
		max-width: 1012px;
		margin: 0 auto;
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 14px;
	}
	.contact-card{
		background: #fff;
		border-radius: 10px;
		padding: 44px 28px 36px;
		text-align: center;
		color: #1F2A44;
	}
	.contact-card-icon{
		width: 100px;
		height: 100px;
		fill: none;
		stroke: #000;
		stroke-width: 3.2;
		stroke-linecap: round;
		stroke-linejoin: round;
	}
	.contact-card-title{
		font-family: 'Montserrat', sans-serif;
		font-weight: 400;
		font-size: 1.5rem;
		margin: 30px 0 0;
		color: #1F2A44;
	}
	.contact-card-rule{
		display: block;
		width: 88px;
		height: 2px;
		background: #1E7B4C;
		margin: 12px auto 16px;
	}
	.contact-card-text{
		font-size: 15px;
		line-height: 1.6;
		margin: 0 auto;
		max-width: 220px;
	}

	/* Contact form (formerly the modal) */
	.contact-form-section{
		background: #fff;
		padding: 56px 16px 72px;
	}
	.contact-form-wrap{
		max-width: 820px;
		margin: 0 auto;
	}
	.contact-form-heading{
		font-family: 'Montserrat', sans-serif;
		font-weight: 400;
		font-size: clamp(1.6rem, 2.6vw, 2.1rem);
		text-align: center;
		color: #1F2A44;
		margin: 0 0 8px;
	}
	.contact-form-wrap > p{
		text-align: center;
		margin: 0 0 12px;
	}
	.contact-form-wrap label span{
		color: #C0392B;
	}

	@media (max-width: 991.98px){
		.contact-cards-grid{
			grid-template-columns: 1fr;
			max-width: 420px;
		}
	}
	@media (max-width: 575.98px){
		.contact-intro{
			padding: 32px 16px 36px;
		}
		.contact-lead{
			font-size: 15px;
		}
		.contact-cards,
		.contact-form-section{
			padding: 40px 16px 48px;
		}
	}
</style>
@endsection

@section('content')

<div class="contact-cover">
	<img src="{{ asset($cover) }}" alt="" >
</div>

<section class="contact-intro">
	<h1 class="contact-heading">{{ $heading ?: 'Contact us' }}</h1>
	<span class="contact-rule" aria-hidden="true"></span>
	@if($intro)
		<p class="contact-lead">{{ $intro }}</p>
	@endif
</section>

@if($cards->isNotEmpty())
<section class="contact-cards">
	<div class="contact-cards-grid">
		@foreach($cards as $card)
		<div class="contact-card">
			<svg class="contact-card-icon" viewBox="0 0 64 64" aria-hidden="true">{!! $icons[$loop->index % count($icons)] !!}</svg>
			<h2 class="contact-card-title">{{ $card['title'] }}</h2>
			<span class="contact-card-rule" aria-hidden="true"></span>
			<p class="contact-card-text">{{ $card['text'] }}</p>
		</div>
		@endforeach
	</div>
</section>
@endif

<section class="contact-form-section" id="contact-form">
	<div class="contact-form-wrap">
		<h2 class="contact-form-heading">{{ $form_texts[11]->text ?? 'Get in touch' }}</h2>
		<p>{{ $form_texts[12]->text ?? '' }}</p>

		@if(session('contact_sent'))
			<div class="alert alert-success text-center" role="status">
				{{ $de ? 'Vielen Dank! Ihre Nachricht wurde gesendet.' : 'Thank you! Your message has been sent.' }}
			</div>
		@endif

		@if($errors->any())
			<div class="alert alert-danger" role="alert">
				<ul class="m-0">
					@foreach($errors->all() as $error)
						<li>{{ $error }}</li>
					@endforeach
				</ul>
			</div>
		@endif

		<form action="{{ route('send-email') }}" method="POST">
			{{ csrf_field() }}
			<div class="row">
				<div class="col-md-6 my-3">
					<label class="fw-bold" for="first_name">{{ $form_texts[13]->text ?? 'First Name' }} <span>*</span></label>
					<input type="text" name="first_name" id="first_name" class="form-control" maxlength="40" value="{{ old('first_name') }}" required>
				</div>
				<div class="col-md-6 my-3">
					<label class="fw-bold" for="last_name">{{ $form_texts[14]->text ?? 'Last name' }} <span>*</span></label>
					<input type="text" name="last_name" id="last_name" class="form-control" maxlength="40" value="{{ old('last_name') }}" required>
				</div>
				<div class="col-md-6 my-3">
					<label class="fw-bold" for="email">{{ $form_texts[15]->text ?? 'Email Address' }} <span>*</span></label>
					<input type="email" name="email" id="email" class="form-control" maxlength="40" value="{{ old('email') }}" required>
				</div>
				<div class="col-md-6 my-3">
					<label class="fw-bold" for="phone">{{ $form_texts[16]->text ?? 'Phone number (optional)' }}</label>
					<input type="text" name="phone" id="phone" class="form-control" maxlength="40" value="{{ old('phone') }}">
				</div>
				<div class="col-md-12 my-3">
					<label class="fw-bold" for="message">{{ $form_texts[17]->text ?? 'Message' }} <span>*</span></label>
					<textarea id="message" name="message" rows="5" class="form-control" maxlength="2000" required>{{ old('message') }}</textarea>
				</div>
				<div class="col-md-12 my-3 d-flex justify-content-center">
					<div class="g-recaptcha" data-callback="enableContactSubmit" data-sitekey="6LcwQm4dAAAAABhhZ13etC6J3RCsoZnvsvUfiFGr"></div>
				</div>
				<div class="col-md-12 d-flex justify-content-center">
					<button class="contact-us" disabled id="submit-contact" type="submit">{{ $form_texts[18]->text ?? 'Send Message' }}</button>
				</div>
			</div>
		</form>
	</div>
</section>
@endsection

@section('scripts')
	{{-- reCAPTCHA api.js is loaded by layouts.main --}}
	<script type="text/javascript">
		function enableContactSubmit(){
			document.getElementById('submit-contact').removeAttribute('disabled');
		}
	</script>
@endsection
