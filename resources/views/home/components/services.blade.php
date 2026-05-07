{{-- ================================================================
     COMPONENT: SERVICES
     Path: resources/views/components/sections/services.blade.php

     📸 IMAGES REQUIRED (place in public/images/services/):
        installation.jpg  — lift installation workers / shaft
        amc.jpg           — technician with clipboard / tools
        modernization.jpg — modern elevator panel / upgrade work
        emergency.jpg     — engineer emergency response
        inspection.jpg    — safety inspection
        parts.jpg         — spare parts / workshop
     ================================================================ --}}

<style>
.services-grid-wrap {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:2px;
    background:rgba(255,255,255,.04);
}
/* Card with image BG */
.service-card-img {
    position:relative;
    min-height:280px;
    overflow:hidden;
    display:flex;
    align-items:flex-end;
    cursor:default;
    transition:transform .4s ease;
}
.service-card-img:hover { transform:scale(1.015); }
.service-card-img .sc-bg {
    position:absolute;inset:0;
    width:100%;height:100%;object-fit:cover;
    transition:transform .5s ease;
}
.service-card-img:hover .sc-bg { transform:scale(1.07); }
.service-card-img .sc-overlay {
    position:absolute;inset:0;
    background:linear-gradient(to top,rgba(13,31,26,.95) 0%,rgba(13,31,26,.4) 55%,rgba(13,31,26,.1) 100%);
    transition:background .4s;
}
.service-card-img:hover .sc-overlay {
    background:linear-gradient(to top,rgba(13,31,26,.97) 0%,rgba(13,31,26,.6) 60%,rgba(13,31,26,.15) 100%);
}
/* bottom-bar progress line */
.service-card-img::after {
    content:'';
    position:absolute;bottom:0;left:0;right:0;height:2px;
    background:linear-gradient(90deg,var(--gold),var(--gold-light));
    transform:scaleX(0);transform-origin:left;
    transition:transform .4s ease;
    z-index:4;
}
.service-card-img:hover::after { transform:scaleX(1); }

.sc-content {
    position:relative;z-index:3;
    padding:28px 26px;width:100%;
}
.sc-icon {
    width:48px;height:48px;
    background:var(--gold-bg);border:1px solid var(--gold-border);
    border-radius:var(--r-lg);
    display:flex;align-items:center;justify-content:center;
    margin-bottom:16px;font-size:1.3rem;
    transition:var(--tr);
}
.service-card-img:hover .sc-icon { background:rgba(201,148,10,.2);border-color:var(--gold); }
.sc-content h3 { color:#fff;font-size:1.1rem;margin-bottom:8px;font-family:var(--font-head); }
.sc-content p  { color:rgba(255,255,255,.5);font-size:.86rem;line-height:1.72; }
.sc-tags       { display:flex;flex-wrap:wrap;gap:5px;margin-top:14px; }
.sc-tag {
    font-size:.63rem;font-weight:700;font-family:var(--font-body);
    background:rgba(201,148,10,.1);color:var(--gold-light);
    padding:3px 8px;border-radius:var(--r-xs);
    border:1px solid rgba(201,148,10,.2);letter-spacing:.04em;
}

@media(max-width:1024px){ .services-grid-wrap{grid-template-columns:repeat(2,1fr);} }
@media(max-width:600px) { .services-grid-wrap{grid-template-columns:1fr;} }
</style>

<section class="section bg-dark" id="services">
    <div class="container">
        <div class="label label-light fade-up">What We Do</div>
        <h2 class="t-h1 fade-up d1" style="color:#fff;margin-bottom:12px;letter-spacing:-.02em;">Our Services</h2>
        <p class="fade-up d2" style="color:rgba(255,255,255,.48);max-width:500px;margin-bottom:56px;font-size:.95rem;line-height:1.75;">
            From concept to commissioning, we handle every phase of your vertical transport project.
        </p>
    </div>

    <div class="services-grid-wrap">

        {{-- 1. New Installation --}}
        <div class="service-card-img fade-in d1">
            <img class="sc-bg"
                 src="{{ asset('images/services/installation.jpg') }}"
                 alt="Lift installation"
                 onerror="this.style.display='none'">
            <div class="sc-overlay"></div>
            <div class="sc-content">
                <div class="sc-icon">🏗</div>
                <h3>New Installation</h3>
                <p>Complete lift &amp; escalator installation for residential, commercial, and industrial projects — from site survey to final handover.</p>
                <div class="sc-tags">
                    <span class="sc-tag">Residential</span>
                    <span class="sc-tag">Commercial</span>
                    <span class="sc-tag">Industrial</span>
                </div>
            </div>
        </div>

        {{-- 2. Annual Maintenance --}}
        <div class="service-card-img fade-in d2">
            <img class="sc-bg"
                 src="{{ asset('images/services/amc.jpg') }}"
                 alt="Elevator maintenance"
                 onerror="this.style.display='none'">
            <div class="sc-overlay"></div>
            <div class="sc-content">
                <div class="sc-icon">🔧</div>
                <h3>Annual Maintenance (AMC)</h3>
                <p>Scheduled visits, predictive servicing &amp; 24/7 emergency callout — keeping your systems running perfectly all year.</p>
                <div class="sc-tags">
                    <span class="sc-tag">24/7 Response</span>
                    <span class="sc-tag">Preventive</span>
                    <span class="sc-tag">AMC</span>
                </div>
            </div>
        </div>

        {{-- 3. Modernization --}}
        <div class="service-card-img fade-in d3">
            <img class="sc-bg"
                 src="{{ asset('images/services/modernization.jpg') }}"
                 alt="Elevator modernization"
                 onerror="this.style.display='none'">
            <div class="sc-overlay"></div>
            <div class="sc-content">
                <div class="sc-icon">♻️</div>
                <h3>Modernization</h3>
                <p>Breathe new life into ageing lifts — modern controls, VVVF drives, redesigned cabins &amp; upgraded safety systems.</p>
                <div class="sc-tags">
                    <span class="sc-tag">Retrofit</span>
                    <span class="sc-tag">VVVF Drive</span>
                    <span class="sc-tag">Smart Control</span>
                </div>
            </div>
        </div>

        {{-- 4. Emergency Repair --}}
        <div class="service-card-img fade-in d4">
            <img class="sc-bg"
                 src="{{ asset('images/services/emergency.jpg') }}"
                 alt="Emergency elevator repair"
                 onerror="this.style.display='none'">
            <div class="sc-overlay"></div>
            <div class="sc-content">
                <div class="sc-icon">🚨</div>
                <h3>Emergency Repair</h3>
                <p>Rapid-response breakdown service round the clock. Our technicians minimise downtime and restore operation swiftly.</p>
                <div class="sc-tags">
                    <span class="sc-tag">24/7</span>
                    <span class="sc-tag">Rapid Response</span>
                    <span class="sc-tag">All Brands</span>
                </div>
            </div>
        </div>

        {{-- 5. Inspection --}}
        <div class="service-card-img fade-in d5">
            <img class="sc-bg"
                 src="{{ asset('images/services/inspection.jpg') }}"
                 alt="Safety inspection"
                 onerror="this.style.display='none'">
            <div class="sc-overlay"></div>
            <div class="sc-content">
                <div class="sc-icon">🔍</div>
                <h3>Inspection &amp; Consulting</h3>
                <p>Independent technical inspection, safety audits &amp; expert consulting for architects, developers &amp; building managers.</p>
                <div class="sc-tags">
                    <span class="sc-tag">Safety Audit</span>
                    <span class="sc-tag">Compliance</span>
                    <span class="sc-tag">Consulting</span>
                </div>
            </div>
        </div>

        {{-- 6. Spare Parts --}}
        <div class="service-card-img fade-in d6">
            <img class="sc-bg"
                 src="{{ asset('images/services/parts.jpg') }}"
                 alt="Elevator spare parts"
                 onerror="this.style.display='none'">
            <div class="sc-overlay"></div>
            <div class="sc-content">
                <div class="sc-icon">🧩</div>
                <h3>Spare Parts Supply</h3>
                <p>Genuine spare parts for all major elevator brands — fast sourcing, competitive pricing &amp; technical support included.</p>
                <div class="sc-tags">
                    <span class="sc-tag">All Brands</span>
                    <span class="sc-tag">Genuine Parts</span>
                    <span class="sc-tag">Fast Delivery</span>
                </div>
            </div>
        </div>

    </div>
</section>