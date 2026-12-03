<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title')</title>
@yield('meta')
  {{-- Description, Open Graph and Twitter Card tags (fed by page sections) --}}
  @include('partials.social-meta')
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="favicon" href="{{asset('images/favicon.png')}}" type="image/x-icon"/>
  {{-- Schema.org structured data: sitewide nodes + whatever the page pushes --}}
  {{ \App\Support\Schema::render(\App\Support\Schema::organization(), \App\Support\Schema::website()) }}
  @stack('schema')
	{{-- Bootstrap --}}
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="{{asset('fontawesome/css/all.css')}}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" type="text/css" href="{{asset('css/main.css')}}">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400&display=swap" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
	@yield('css')

  {{-- Google Analytics: only loaded once the visitor has consented --}}
  @php
    $gaId = config('services.google_analytics.id');
    $gaCookie = Cookie::get('google_analytics');
    // Consent = "Accept all" (accept_cookies) or the GA toggle saved as on; an explicit "off" always wins.
    $gaAllowed = ($gaCookie === 'true' || Cookie::get('accept_cookies')) && $gaCookie !== 'false';
  @endphp
  @if($gaId && $gaAllowed)
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', @json($gaId), { anonymize_ip: true });
    </script>
  @endif
</head>
<body>

<x-header/>

@yield('content')

<x-footer/>

@yield('scripts')

<script type="text/javascript">
      //Cookies
    let accept_cookies = @json(Cookie::get('accept_cookies'));
    let youtube = @json(Cookie::get('youtube'));
    let google_analytics = @json(Cookie::get('google_analytics'));
    let cookie_modal = new bootstrap.Modal(document.getElementById("cookie_modal"), {});

    if(accept_cookies === null && (youtube === null || google_analytics === null)) {
      document.onreadystatechange = function () {
          cookie_modal.show();
      };
    }
    $('#accept_cookies_btn, #accept_all_btn').on('click', function(){
        $.ajax({
            method: "POST",
            url: '{{route('accept-cookies')}}',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        }).done(function(result){
            if(result == 'Cookies accepted') {
                $('#cookie_modal').modal('hide');
                $('#settings_modal').modal('hide');
                location.reload();
            }
        });
    });
    $('#save_settings_btn').on('click', function(){
        let input_states = {};
        $('#settings_modal input').each(function(index, val){
            input_states[val.name] = $(this).prop('checked');
        });
        $.ajax({
            data: {input_states},
            method: "POST",
            url: '{{route('custom-cookies')}}',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        }).done(function(result){
            if(result == "Custom cookies accepted") {
                $('#cookie_modal').modal('hide');
                $('#settings_modal').modal('hide');
                location.reload();       
            }
        });
    });
    $('#cookie_settings_btn').on('click', function(){
        $('#cookie_modal').modal('hide');
        $('#settings_modal').modal('show');
    });
    $('#back_btn').on('click', function() {
        $('#settings_modal').modal('hide');
        $('#cookie_modal').modal('show');
    });
</script>

</body>
</html>