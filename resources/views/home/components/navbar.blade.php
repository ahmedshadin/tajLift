{{-- ================================================================
     COMPONENT: NAVBAR
     Path: resources/views/components/sections/navbar.blade.php
     ================================================================ --}}
<nav id="mainNav" role="navigation" aria-label="Main navigation">

    {{-- Logo --}}
    <a href="#home" class="nav-logo" aria-label="Taj Technology Ltd — Home">
        <svg class="nav-logo-svg" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect width="44" height="44" rx="6" fill="rgba(201,148,10,0.12)"/>
            <polygon points="22,8 37,34 7,34" fill="white" opacity="0.9"/>
            <polygon points="22,18 30,34 14,34" fill="#0A5C4A"/>
            <ellipse cx="22" cy="28" rx="10.5" ry="2.8" stroke="#C9940A" stroke-width="1.5" fill="none"/>
            <line x1="22" y1="34" x2="22" y2="39" stroke="white" stroke-width="1.5"/>
            <line x1="17" y1="39" x2="27" y2="39" stroke="#C9940A" stroke-width="1.5"/>
        </svg>
        <div>
            <div class="nav-brand-name">Taj Technology Ltd</div>
            <span class="nav-brand-sub">Lift &amp; Escalator Specialists</span>
        </div>
    </a>

    {{-- Desktop Nav Links --}}
    <ul class="nav-links" role="list">
        <li><a href="#home"         class="nav-link active">Home</a></li>
        <li><a href="#about"        class="nav-link">About</a></li>
        <li><a href="#services"     class="nav-link">Services</a></li>
        <li><a href="#products"     class="nav-link">Products</a></li>
        <li><a href="#why"          class="nav-link">Why Us</a></li>
        <li><a href="#process"      class="nav-link">Process</a></li>
        <li><a href="#testimonials" class="nav-link">Reviews</a></li>
        <li><a href="#contact"      class="nav-link">Contact</a></li>
    </ul>

    {{-- Desktop CTA --}}
    <a href="#contact" class="nav-cta" aria-label="Get a free quote">Get a Free Quote</a>

    {{-- Hamburger --}}
    <button class="hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
    </button>
</nav>

{{-- Mobile Fullscreen Menu --}}
<div id="mobileMenu" role="dialog" aria-modal="true" aria-label="Mobile navigation">
    <button id="mobileClose" class="mobile-close" aria-label="Close menu">✕</button>

    <a href="#home"         class="nav-link">Home</a>
    <a href="#about"        class="nav-link">About</a>
    <a href="#services"     class="nav-link">Services</a>
    <a href="#products"     class="nav-link">Products</a>
    <a href="#why"          class="nav-link">Why Us</a>
    <a href="#process"      class="nav-link">Process</a>
    <a href="#testimonials" class="nav-link">Reviews</a>
    <a href="#contact"      class="nav-link">Contact</a>
    <a href="#contact"      class="nav-link mobile-cta-btn">Get a Free Quote</a>
</div>