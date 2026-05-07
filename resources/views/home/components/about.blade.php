{{-- ================================================================
     COMPONENT: ABOUT
     Path: resources/views/components/sections/about.blade.php
     ================================================================ --}}

{{-- local styles --}}
<style>
.about-card {
    background: var(--teal);
    border-radius: var(--r-xl);
    padding: 48px 40px;
    color: #fff;
    position: relative;
    overflow: hidden;
}
.about-card::before {
    content:'';position:absolute;top:-60px;right:-60px;
    width:190px;height:190px;
    border:1px solid rgba(201,148,10,.18);border-radius:50%;pointer-events:none;
}
.about-card::after {
    content:'';position:absolute;bottom:-40px;left:-40px;
    width:120px;height:120px;
    border:1px solid rgba(201,148,10,.12);border-radius:50%;pointer-events:none;
}
.about-card h3 {
    font-family:var(--font-head);font-size:1.75rem;font-weight:700;
    margin-bottom:16px;color:var(--gold-light);position:relative;z-index:1;
}
.about-card > p { opacity:.8;line-height:1.82;font-size:.95rem;position:relative;z-index:1; }
.about-accent {
    background:var(--gold);border-radius:var(--r-md);
    padding:18px 22px;margin-top:24px;position:relative;z-index:1;
}
.about-accent p { color:var(--dark);font-weight:600;font-size:.88rem;line-height:1.6;margin:0; }
.about-feat-grid { display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:32px; }
.about-text h2 {
    font-family:var(--font-head);
    font-size:clamp(1.9rem,3.3vw,2.7rem);font-weight:800;
    color:var(--dark);line-height:1.16;margin-bottom:22px;letter-spacing:-.022em;
}
.about-text h2 em { font-style:normal;color:var(--teal-mid); }
.about-text p { color:var(--text-muted);line-height:1.85;margin-bottom:16px;font-size:.95rem; }

@media(max-width:600px){
    .about-feat-grid{grid-template-columns:1fr;}
    .about-card{padding:30px 22px;}
}
</style>

<section class="section bg-off" id="about">
    <div class="container">
        <div class="grid-2">

            {{-- Visual Card --}}
            <div class="fade-left">
                <div class="about-card">
                    <h3>Taj Technology Ltd</h3>
                    <p>
                        Founded with a mission to bring world-class vertical transport solutions to
                        Bangladesh, we combine cutting-edge engineering with deep local expertise —
                        delivering elevators and escalators that stand the test of time.
                    </p>
                    <div class="about-accent">
                        <p>📍 Lily Pond Center, 3 R.K Mission Road, Suite D-21, Motijheel C/A, Dhaka-1000</p>
                    </div>
                </div>
            </div>

            {{-- Text --}}
            <div class="about-text">
                <div class="label fade-up">Our Story</div>
                <h2 class="fade-up d1">Engineering <em>Trust</em>,<br>Installing Confidence</h2>
                <p class="fade-up d2">
                    Taj Technology Ltd is Bangladesh's leading elevator and escalator company,
                    delivering premium vertical transportation solutions under the leadership of
                    <strong>Engr. Khairul Islam</strong> — whose team brings decades of combined engineering expertise.
                </p>
                <p class="fade-up d3">
                    We partner with globally certified manufacturers and back every installation
                    with locally available, round-the-clock support — tailored to Bangladesh's
                    unique architectural landscape.
                </p>

                <div class="about-feat-grid">
                    <div class="about-feat fade-up d1">
                        <div class="about-feat-icon">🛡</div>
                        <div><strong>Safety First</strong><span>EN81 &amp; BDS certified</span></div>
                    </div>
                    <div class="about-feat fade-up d2">
                        <div class="about-feat-icon">⚡</div>
                        <div><strong>Energy Efficient</strong><span>VVVF Drive Technology</span></div>
                    </div>
                    <div class="about-feat fade-up d3">
                        <div class="about-feat-icon">🔧</div>
                        <div><strong>Expert Engineers</strong><span>Certified &amp; experienced</span></div>
                    </div>
                    <div class="about-feat fade-up d4">
                        <div class="about-feat-icon">🕐</div>
                        <div><strong>On-Time Delivery</strong><span>Every project, every time</span></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>