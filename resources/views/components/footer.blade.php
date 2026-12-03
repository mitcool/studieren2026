<footer id="footer" class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-light footer-navbar">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{route('welcome')}}"><img src="{{asset('images/logo.webp')}}" style="width:50px"> STUDIEREN.COM</a>
    <div class="d-flex align-items center justify-content-between w-100" id="navbarSupportedContent">
      <ul class="navbar-nav ">
        {{-- <li class="nav-item">
          <a class="nav-link @if(request()->route()->getName()=='welcome') active @endif" aria-current="page" href="{{route('welcome')}}">{{$texts[0]->text}}</a>
        </li>
        <li class="nav-item">
          <a class="nav-link @if(request()->route()->getName()=='calculator') active @endif" href="{{route('calculator')}}">{{$texts[1]->text}}</a>
        </li>
         <li class="nav-item">
          <a class="nav-link @if(request()->route()->getName()=='professorship') active @endif" href="{{route('professorship')}}">{{$texts[2]->text}}</a>
        </li>
         <li class="nav-item">
          <a class="nav-link @if(request()->route()->getName()=='legal') active @endif" href="{{route('legal')}}">{{$texts[3]->text}}</a>
        </li> --}}
         <li class="nav-item">
          <a class="nav-link @if(request()->route()->getName()=='news-explorer') active @endif" href="{{route('news-explorer')}}">{{$texts[4]->text}}</a>
        </li>
         <li class="nav-item">
          <a class="nav-link @if(in_array(request()->route()->getName(), ['facts-hub','single-fact'])) active @endif" href="{{route('facts-hub')}}">{{$texts->firstWhere('name_en', 'FACTS HUB LINK FOOTER(EN)')->text ?? 'FACTS HUB'}}</a>
        </li>
         <li class="nav-item">
          <a class="nav-link @if(in_array(request()->route()->getName(), ['press-releases','single-press-release'])) active @endif" href="{{route('press-releases')}}">{{$texts->firstWhere('name_en', 'PRESS RELEASES LINK FOOTER(EN)')->text ?? 'PRESS RELEASES'}}</a>
        </li>
        <li class="nav-item">
          <a class="nav-link @if(request()->route()->getName()=='faq') active @endif" href="{{route('faq')}}">{{$texts[5]->text}}</a>
        </li>
        <li class="nav-item">
          <a class="nav-link @if(request()->route()->getName()=='contact') active @endif" href="{{route('contact')}}">{{$texts->firstWhere('name_en', 'CONTACT LINK FOOTER(EN)')->text ?? 'CONTACT'}}</a>
        </li>
      </ul>
      <div class="d-flex">
          <a href="" target="_blank" class="mx-2 footer-social-icons">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="" target="_blank" class="mx-2 footer-social-icons">
            <i class="fab fa-linkedin-in"></i>
          </a>
          <a href="" target="_blank" class="mx-2 footer-social-icons">
            <i class="fab fa-twitter"></i>
          </a>
      </div>
    </div>
  </div>
</nav>
</footer>
<div class="row" id="copyright">
  <div class="col-md-8 d-flex align-items-center">
    <span class="nav-link">{{$texts[6]->text}}</span>
  </div>
  <div class="col-md-4">
  <ul class="nav justify-content-end">
  <li class="nav-item">
    <a class="nav-link" href="{{route('terms-of-use')}}">{{$texts[7]->text}}</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{route('privacy-policy')}}">{{$texts[8]->text}}</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{route('imprint')}}">{{$texts[9]->text}}</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{route('accessibility')}}">{{$texts->firstWhere('name_en', 'ACCESSIBILITY LINK FOOTER(EN)')->text ?? 'Accessibility'}}</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" data-bs-toggle="modal" data-bs-target="#cookie_modal">{{$texts[10]->text}}</a>
  </li>
</ul>
  </div>
</div>

<div class="row" id="copyright-mobile">
<ul class="nav flex-column">
  <li class="nav-item">
   <a class="nav-link text-white" href="{{route('terms-of-use')}}">{{$texts[7]->text}}</a>
  </li>
  <li class="nav-item">
  <a class="nav-link text-white" href="{{route('privacy-policy')}}">{{$texts[8]->text}}</a>
  </li>
  <li class="nav-item">
     <a class="nav-link text-white" href="{{route('imprint')}}">{{$texts[9]->text}}</a>
  </li>
  <li class="nav-item">
     <a class="nav-link text-white" href="{{route('accessibility')}}">{{$texts->firstWhere('name_en', 'ACCESSIBILITY LINK FOOTER(EN)')->text ?? 'Accessibility'}}</a>
  </li>
  <li class="nav-item">
     <a class="nav-link text-white" data-bs-toggle="modal" data-bs-target="#cookie_modal">{{$texts[10]->text}}</a>
  </li>
  <li class="nav-item">
     <a class="nav-link text-white disabled" href="#" tabindex="-1" aria-disabled="true" style="font-size:13px !important;">{{$texts[6]->text}}</a>
  </li>
</ul>
</div>

{{-- Cookies modal --}}
<div class="modal fade" id="cookie_modal" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-body">
          <div>By clicking on the button, you agree to the use of cookies described here by the platform universitaet.com. At this point you can also object to the use of cookies or revoke your consent. Cookies are used to analyze your use of our websites and to personalize our services. Web cookies from third-party providers also give you personalized advertising, even if you no longer access our website.</div>
        </div>
        <div class="modal-footer">
            <button id="accept_cookies_btn" class="mr-5 py-2" type="button">Accept and Continue</button>  
            <button id="cookie_settings_btn" class="ml-5 py-2" type="button">Cookie Settings</button> 
        </div>
      </div>
    </div>
</div>

{{-- Custom Cookies modal --}}
@php
    // Reflect saved preferences; a toggle is on unless the user explicitly turned it off.
    $cookieEnabled = fn ($name) => !in_array(Cookie::get($name), ['false', '0'], true);
@endphp
<div class="modal fade" id="settings_modal" role="dialog" aria-labelledby="settings_modal_intro">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-body">
            <p id="settings_modal_intro" class="cs-intro">In order to provide various features on our website, better evaluate activities on our website, and always present to you suitable offers, we use cookies. Decide for yourself which cookies you would like to allow. By moving the respective cookie bar to green and clicking on “Save settings“, you activate the corresponding cookie and agree that the cookie in question may be placed. You can reverse this at any time.</p>

            <section class="cs-group">
                <h5 class="cs-group-title">Functional Cookies</h5>
                <label class="cs-row" for="cs_youtube">
                    <span class="cs-name">YouTube</span>
                    <span class="switch">
                        <input id="cs_youtube" name="youtube" type="checkbox" @checked($cookieEnabled('youtube'))>
                        <span class="slider round"></span>
                    </span>
                </label>
                <p class="cs-descr">In order to show you videos on our portal, we use YouTube.</p>
            </section>
            
            <section class="cs-group">
                <h5 class="cs-group-title">Tracking and Marketing Cookies</h5>
                <label class="cs-row" for="cs_google_analytics">
                    <span class="cs-name">Google Analytics</span>
                    <span class="switch">
                        <input id="cs_google_analytics" name="google_analytics" type="checkbox" @checked($cookieEnabled('google_analytics'))>
                        <span class="slider round"></span>
                    </span>
                </label>
                <p class="cs-descr">Anonymized data relating to the use of the website is analysed in order to further improve the offer on the website.</p>
            </section>
        </div>
        <div class="modal-footer">
            <button class="btn" id="back_btn" type="button">Back To Description</button>
            <button class="btn" id="save_settings_btn" type="button">Save Custom Setting</button>
            <button class="btn" id="accept_all_btn" type="button">Accept All Cookies</button>
        </div>
      </div>
    </div>
</div>
