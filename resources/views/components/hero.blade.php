{{--
    Hero section: blue panel with a diagonal edge over a photo on the right.

    Usage:
    <x-hero title="..." text="..." button-text="Contact us" image="images/hero.jpg" />

    The button links to the contact page unless button-href is given.
--}}
@props([
    'title',
    'text' => null,
    'buttonText' => null,
    'buttonHref' => null,
    'image' => 'images/hero.jpg',
    'imageAlt' => '',
])

<section class="hero">
    <div class="hero-media">
        <img src="{{ asset($image) }}" alt="{{ $imageAlt }}" class="hero-img">
    </div>
    <div class="hero-panel" aria-hidden="true"></div>

    <div class="hero-inner">
        <h1 class="hero-title">{!! $title !!}</h1>
        <span class="hero-rule" aria-hidden="true"></span>

        @if($text)
            <p class="hero-text">{!! $text !!}</p>
        @endif

        @if($buttonText)
            <a href="{{ $buttonHref ?: route('contact') }}" class="hero-btn">{{ $buttonText }}</a>
        @endif
    </div>
</section>

@once
<style>
    .hero{
        --hero-blue: #0072CE;
        --hero-gold: #E3C68A;
        --hero-gold-hover: #D6B670;
        position: relative;
        min-height: 530px;
        overflow: hidden;
        background: var(--hero-blue);
        color: #fff;
        display: flex;
        align-items: center;
    }
    .hero-media{
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        width: 50%;
        background: #9AA5AE; /* shown until the photo loads / if it is missing */
    }
    .hero-img{
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
    }
    /* Blue panel with the slanted right edge, laid over the photo */
    .hero-panel{
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        width: 63%;
        background: var(--hero-blue);
        clip-path: polygon(0 0, 100% 0, 81% 100%, 0 100%);
    }
    .hero-inner{
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 580px;
        margin-left: 7.2%;
        padding: 60px 0;
    }
    .hero-title{
        font-family: 'Montserrat', sans-serif;
        font-weight: bold;
        font-size: clamp(2.2rem, 4.5vw, 3.5rem);
        line-height: 1.1;
        margin: 0;
        color: #fff;
    }
    .hero-rule{
        display: block;
        width: 245px;
        max-width: 60%;
        height: 3px;
        background: #fff;
        margin: 22px 0 18px;
    }
    .hero-text{
        font-size: 15px;
        line-height: 1.6;
        margin: 0 0 60px;
        max-width: 480px;
    }
    .hero-btn{
        display: inline-block;
        background: var(--hero-gold);
        color: #1C1C1C;
        border: none;
        border-radius: 6px;
        padding: 12px 18px;
        font-size: 17px;
        text-decoration: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
        transition: background 0.2s;
    }
    .hero-btn:hover,
    .hero-btn:focus{
        background: var(--hero-gold-hover);
        color: #1C1C1C;
    }
    .hero-btn:focus-visible{
        outline: 3px solid #fff;
        outline-offset: 2px;
    }

    /* Tablet / mobile: photo on top, blue block underneath */
    @media (max-width: 991.98px){
        .hero{
            flex-direction: column;
            align-items: stretch;
            min-height: 0;
        }
        .hero-media{
            position: relative;
            width: 100%;
            height: 280px;
        }
        .hero-panel{
            display: none;
        }
        .hero-inner{
            max-width: none;
            margin: 0;
            padding: 36px 16px 44px;
        }
        .hero-text{
            margin-bottom: 32px;
        }
    }
</style>
@endonce
