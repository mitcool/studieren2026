@php($route = request()->route()?->getName())
<header id="header" class="site-header">
  <div class="site-header-bar">
    <a class="site-brand" href="{{route('welcome')}}">
      <img src="{{asset('images/logo.webp')}}" alt="" class="site-brand-icon" width="374" height="280" style="width:50px">
      <span class="site-brand-name"> STUDIEREN.COM</span>
    </a>

    <button class="menu-toggle collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#site-menu" aria-controls="site-menu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="menu-toggle-bar"></span>
      <span class="menu-toggle-bar"></span>
      <span class="menu-toggle-bar"></span>
    </button>
  </div>

  <nav class="collapse site-menu" id="site-menu" aria-label="Main">
    <ul class="site-menu-list">
      
      <li><a class="nav-link {{ in_array($route, ['news-explorer','single-news']) ? 'active' : '' }}" href="{{route('news-explorer')}}">{{$texts[1]->text}}</a></li>
      <li><a class="nav-link {{ in_array($route, ['facts-hub','single-fact']) ? 'active' : '' }}" href="{{route('facts-hub')}}">{{$texts->firstWhere('name_en', 'FACTS HUB LINK HEADER(EN)')->text ?? 'FACTS HUB'}}</a></li>
      <li><a class="nav-link {{ in_array($route, ['press-releases','single-press-release']) ? 'active' : '' }}" href="{{route('press-releases')}}">{{$texts->firstWhere('name_en', 'PRESS RELEASES LINK HEADER(EN)')->text ?? 'PRESS RELEASES'}}</a></li>
      <li><a class="nav-link {{ in_array($route, ['faq','faq-de']) ? 'active' : '' }}" href="{{route('faq')}}">{{$texts[0]->text}}</a></li>
      <li><a class="nav-link {{ $route=='contact' ? 'active' : '' }}" href="{{route('contact')}}">{{$texts->firstWhere('name_en', 'CONTACT LINK HEADER(EN)')->text ?? 'CONTACT'}}</a></li>
      @auth
      <li><a class="nav-link" href="{{route('dashboard')}}">ADMIN DASHBOARD</a></li>
      @endauth
    </ul>

    <div class="site-menu-actions">
      @guest
        <a class="contact-us" href="{{route('contact')}}" @if($route=='contact') aria-current="page" @endif>{{$texts[6]->text}}</a>
      @endguest
      @auth
        <form method="POST" action="{{route('logout')}}">
          {{csrf_field()}}
          <button type="submit" class="site-menu-logout"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
      @endauth
    </div>
  </nav>
</header>

@once
<style>
  .site-header{
    position: relative;
    z-index: 1030;
    background: #fff;
    padding: 0 !important;
    border-bottom: 1px solid #ECECEC;
  }
  .site-header-bar{
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 24px;
  }
  .site-brand{
    display: flex;
    align-items: center;
    gap: 14px;
    text-decoration: none;
  }
  .site-brand-icon{
    height: 48px;
    width: auto;
  }
  .site-brand-name{
    color: #139BFD;
    font-weight: 700;
    font-size: 18px;
    letter-spacing: 0.2px;
  }
  .site-brand:hover .site-brand-name{
    color: #0072CE;
  }

  /* Hamburger (turns into an X while the menu is open) */
  .menu-toggle{
    position: relative;
    width: 44px;
    height: 44px;
    padding: 0;
    border: none;
    background: none;
    cursor: pointer;
  }
  .menu-toggle-bar{
    position: absolute;
    left: 4px;
    width: 36px;
    height: 5px;
    border-radius: 3px;
    background: #0072CE;
    transition: transform 0.25s, opacity 0.2s, top 0.25s;
  }
  .menu-toggle-bar:nth-child(1){ top: 9px; }
  .menu-toggle-bar:nth-child(2){ top: 20px; }
  .menu-toggle-bar:nth-child(3){ top: 31px; }
  .menu-toggle:not(.collapsed) .menu-toggle-bar:nth-child(1){ top: 20px; transform: rotate(45deg); }
  .menu-toggle:not(.collapsed) .menu-toggle-bar:nth-child(2){ opacity: 0; }
  .menu-toggle:not(.collapsed) .menu-toggle-bar:nth-child(3){ top: 20px; transform: rotate(-45deg); }
  .menu-toggle:focus-visible{
    outline: 3px solid #139BFD;
    outline-offset: 2px;
    border-radius: 6px;
  }

  /* Drop-down panel, laid over the page content */
  .site-menu{
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #fff;
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
    border-top: 1px solid #ECECEC;
  }
  .site-menu-list{
    list-style: none;
    margin: 0 auto;
    padding: 16px 24px 8px;
    max-width: 1240px;
  }
  .site-menu-list .nav-link{
    display: block;
    padding: 14px 4px;
    color: #1F2A44;
    font-size: 16px !important;
    font-family: 'Montserrat', sans-serif;
    border-bottom: 1px solid #F0F0F0;
  }
  .site-menu-list .nav-link:hover{
    color: #0072CE;
  }
  .site-menu-actions{
    max-width: 1240px;
    margin: 0 auto;
    padding: 16px 24px 24px;
  }
  .site-menu-logout{
    background: none;
    border: none;
    color: #1F2A44;
    padding: 0;
  }

  @media (max-width: 575.98px){
    .site-header-bar{
      padding: 10px 16px;
    }
    .site-brand{
      gap: 10px;
    }
    .site-brand-icon{
      height: 36px;
    }
    .site-brand-name{
      font-size: 14px;
    }
    .site-menu-list,
    .site-menu-actions{
      padding-left: 16px;
      padding-right: 16px;
    }
    .site-menu-actions .contact-us{
      display: block;
      width: 100%;
      text-align: center;
    }
  }
</style>

<script>
  // Close the menu with Escape or a click outside the header.
  document.addEventListener('DOMContentLoaded', function () {
    var menu = document.getElementById('site-menu');
    var header = document.getElementById('header');
    if (!menu || !window.bootstrap) return;
    var collapse = bootstrap.Collapse.getInstance(menu) || new bootstrap.Collapse(menu, { toggle: false });
    menu.querySelectorAll('[data-bs-toggle="modal"]').forEach(function (btn) {
      btn.addEventListener('click', function () { collapse.hide(); });
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && menu.classList.contains('show')) {
        collapse.hide();
        header.querySelector('.menu-toggle').focus();
      }
    });
    document.addEventListener('click', function (e) {
      if (menu.classList.contains('show') && !header.contains(e.target)) collapse.hide();
    });
  });
</script>
@endonce
