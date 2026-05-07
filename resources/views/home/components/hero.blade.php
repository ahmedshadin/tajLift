{{-- ================================================================
     COMPONENT: HERO — Full-screen Image Slider
     Path: resources/views/components/sections/hero.blade.php

     📸 IMAGES REQUIRED (place in public/images/hero/):
        slide1.jpg — Modern passenger elevator interior or shaft
        slide2.jpg — Escalator in a shopping mall / airport
        slide3.jpg — Technician servicing / AMC work
     ================================================================ --}}
<section id="home" aria-label="Hero">
    <div class="hero-slider" id="heroSlider">

        {{-- ── SLIDE 1 : Passenger Elevator ── --}}
        <div class="hero-slide active">
            {{-- Real image. Fallback gradient shown if image missing --}}
            <img
                class="slide-img"
                src="{{ asset('images/hero/slide1.jpg') }}"
                alt="Modern passenger elevator interior"
                onerror="this.style.display='none';this.nextElementSibling.style.display='block';"
            >
            <div class="slide-img-fallback s1" style="display:none"></div>
            <div class="slide-overlay"></div>

            <div class="slide-content">
                <div class="slide-tag ha-1">Premium Passenger Elevators</div>
                <h1 class="slide-title ha-2">
                    Elevating Lives,<br>
                    <span>One Floor</span> at a Time
                </h1>
                <p class="slide-desc ha-3">
                    World-class elevator solutions engineered for safety, built for longevity —
                    delivered across Bangladesh with precision.
                </p>
                <div class="slide-cta ha-4">
                    <a href="#products" class="btn btn-primary">Explore Products →</a>
                    <a href="#contact"  class="btn btn-ghost">Request a Survey</a>
                </div>
            </div>
        </div>

        {{-- ── SLIDE 2 : Escalator ── --}}
        <div class="hero-slide">
            <img
                class="slide-img"
                src="{{ asset('images/hero/slide2.jpg') }}"
                alt="Commercial escalator in a shopping mall"
                onerror="this.style.display='none';this.nextElementSibling.style.display='block';"
            >
            <div class="slide-img-fallback s2" style="display:none"></div>
            <div class="slide-overlay"></div>

            <div class="slide-content">
                <div class="slide-tag">Escalators &amp; Moving Walks</div>
                <h1 class="slide-title">
                    Smooth &amp; Silent<br>
                    <span>Escalators</span> for<br>High-Traffic Spaces
                </h1>
                <p class="slide-desc">
                    Malls, hospitals, airports — our escalators move thousands daily
                    with zero compromise on safety or comfort.
                </p>
                <div class="slide-cta">
                    <a href="#products" class="btn btn-primary">View Escalators →</a>
                    <a href="#contact"  class="btn btn-ghost">Get a Quote</a>
                </div>
            </div>
        </div>

        {{-- ── SLIDE 3 : AMC / Maintenance ── --}}
        <div class="hero-slide">
            <img
                class="slide-img"
                src="{{ asset('images/hero/slide3.jpg') }}"
                alt="Engineer servicing an elevator"
                onerror="this.style.display='none';this.nextElementSibling.style.display='block';"
            >
            <div class="slide-img-fallback s3" style="display:none"></div>
            <div class="slide-overlay"></div>

            <div class="slide-content">
                <div class="slide-tag">Annual Maintenance Contracts</div>
                <h1 class="slide-title">
                    <span>24/7 Emergency</span><br>
                    Response.<br>Always Ready.
                </h1>
                <p class="slide-desc">
                    Predictive maintenance, rapid-response breakdown service &amp;
                    full AMC — keeping your systems running perfectly, year-round.
                </p>
                <div class="slide-cta">
                    <a href="#services" class="btn btn-primary">Our Services →</a>
                    <a href="#contact"  class="btn btn-ghost">Book AMC</a>
                </div>
            </div>
        </div>

        {{-- Vertical dot controls --}}
        <div class="hero-slider-controls" aria-label="Slide navigation">
            <div class="hero-dot-track" id="heroDotTrack"></div>
        </div>
    </div>

    {{-- Stats Bar --}}
    <div class="hero-stats-bar ha-5" role="region" aria-label="Company highlights">
        <div class="hero-stat-item">
            <div class="stat-num" data-count="500" data-suffix="+">500+</div>
            <div class="stat-label">Installations</div>
        </div>
        <div class="hero-stat-item">
            <div class="stat-num" data-count="15" data-suffix="+">15+</div>
            <div class="stat-label">Years Experience</div>
        </div>
        <div class="hero-stat-item">
            <div class="stat-num" data-count="24" data-suffix="/7">24/7</div>
            <div class="stat-label">Support</div>
        </div>
        <div class="hero-stat-item">
            <div class="stat-num" data-count="100" data-suffix="%">100%</div>
            <div class="stat-label">Safety Record</div>
        </div>
    </div>
</section>