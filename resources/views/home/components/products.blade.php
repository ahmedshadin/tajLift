{{-- ================================================================
     COMPONENT: PRODUCTS
     Path: resources/views/components/sections/products.blade.php

     📸 IMAGES REQUIRED (place in public/images/products/):
        passenger.jpg    — elegant elevator cabin interior
        escalator.jpg    — mall escalator
        dumbwaiter.jpg   — restaurant service lift
        goods.jpg        — goods/freight elevator
        hospital.jpg     — wide hospital elevator
        walkway.jpg      — airport moving walkway
     ================================================================ --}}

<style>
.products-grid {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:24px;
}
.product-card {
    background:var(--white);
    border-radius:var(--r-lg);
    border:1px solid var(--gray-200);
    overflow:hidden;
    transition:var(--tr);
}
.product-card:hover {
    transform:translateY(-7px);
    box-shadow:var(--shadow-lg);
    border-color:rgba(201,148,10,.3);
}
.product-visual {
    height:210px;
    position:relative;
    overflow:hidden;
    display:flex;align-items:center;justify-content:center;
}
.product-visual img {
    width:100%;height:100%;object-fit:cover;
    transition:transform .55s ease;
}
.product-card:hover .product-visual img { transform:scale(1.07); }
/* fallback gradient when no image */
.pv-fallback {
    position:absolute;inset:0;
    display:flex;align-items:center;justify-content:center;
    font-size:3rem;z-index:1;
}
.pv-1 { background:linear-gradient(135deg,#0A5C4A,#0E7A62); }
.pv-2 { background:linear-gradient(135deg,#1A3A0A,#0D2708); }
.pv-3 { background:linear-gradient(135deg,#2E1A0A,#1A0D05); }
.pv-4 { background:linear-gradient(135deg,#0A1A3A,#050D26); }
.pv-5 { background:linear-gradient(135deg,#1A0A3A,#0D0520); }
.pv-6 { background:linear-gradient(135deg,#3A1A0A,#261005); }

.pv-overlay {
    position:absolute;inset:0;
    background:linear-gradient(to top,rgba(13,31,26,.6) 0%,transparent 50%);
    z-index:2;
}
.pv-badge {
    position:absolute;top:12px;left:12px;
    font-size:.62rem;font-weight:700;font-family:var(--font-head);
    padding:4px 10px;border-radius:var(--r-xs);
    letter-spacing:.08em;text-transform:uppercase;z-index:3;
}
.badge-sold  { background:var(--gold);color:var(--dark); }
.badge-pop   { background:var(--teal);color:#fff; }
.badge-new   { background:#7C3AED;color:#fff; }

.product-body       { padding:22px; }
.product-body h3    { font-size:1.1rem;margin-bottom:8px;font-family:var(--font-head);font-weight:700;color:var(--dark); }
.product-body > p   { font-size:.86rem;color:var(--text-muted);line-height:1.72;margin-bottom:14px; }

@media(max-width:1024px){ .products-grid{grid-template-columns:1fr 1fr;} }
@media(max-width:600px) { .products-grid{grid-template-columns:1fr;} }
</style>

<section class="section bg-off" id="products">
    <div class="container">
        <div class="label fade-up">Products</div>
        <h2 class="t-h1 fade-up d1" style="margin-bottom:12px;letter-spacing:-.02em;">Our Product Range</h2>
        <p class="fade-up d2" style="color:var(--text-muted);max-width:500px;margin-bottom:56px;font-size:.95rem;line-height:1.75;">
            Best-in-class vertical transport equipment matched to every building type,
            budget, and capacity requirement.
        </p>

        <div class="products-grid">

            {{-- 1. Passenger Elevator --}}
            <div class="product-card fade-up d1">
                <div class="product-visual">
                    <img src="{{ asset('images/products/passenger.jpg') }}"
                         alt="Passenger elevator cabin"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div class="pv-fallback pv-1" style="display:none">🛗</div>
                    <div class="pv-overlay"></div>
                    <span class="pv-badge badge-sold">Best Seller</span>
                </div>
                <div class="product-body">
                    <h3>Passenger Elevator</h3>
                    <p>Smooth, quiet &amp; energy-efficient lifts for residential apartments and commercial towers.</p>
                    <div class="spec-row"><span class="spec-key">Capacity</span><span class="spec-val">450 – 2,000 kg</span></div>
                    <div class="spec-row"><span class="spec-key">Speed</span><span class="spec-val">Up to 2.5 m/s</span></div>
                    <div class="spec-row"><span class="spec-key">Drive</span><span class="spec-val">VVVF Gearless</span></div>
                    <div class="spec-row"><span class="spec-key">Floors</span><span class="spec-val">Up to 40 stops</span></div>
                    <a href="#contact" class="product-action">Request Quotation →</a>
                </div>
            </div>

            {{-- 2. Escalator --}}
            <div class="product-card fade-up d2">
                <div class="product-visual">
                    <img src="{{ asset('images/products/escalator.jpg') }}"
                         alt="Commercial escalator"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div class="pv-fallback pv-2" style="display:none">🏪</div>
                    <div class="pv-overlay"></div>
                    <span class="pv-badge badge-pop">Popular</span>
                </div>
                <div class="product-body">
                    <h3>Escalator</h3>
                    <p>Heavy-duty escalators for shopping malls, hospitals, metro stations &amp; airports.</p>
                    <div class="spec-row"><span class="spec-key">Width</span><span class="spec-val">600 – 1,000 mm</span></div>
                    <div class="spec-row"><span class="spec-key">Angle</span><span class="spec-val">27.3° / 30° / 35°</span></div>
                    <div class="spec-row"><span class="spec-key">Speed</span><span class="spec-val">0.5 m/s standard</span></div>
                    <div class="spec-row"><span class="spec-key">Rise</span><span class="spec-val">Up to 10 m</span></div>
                    <a href="#contact" class="product-action">Request Quotation →</a>
                </div>
            </div>

            {{-- 3. Dumbwaiter --}}
            <div class="product-card fade-up d3">
                <div class="product-visual">
                    <img src="{{ asset('images/products/dumbwaiter.jpg') }}"
                         alt="Service / dumbwaiter lift"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div class="pv-fallback pv-3" style="display:none">🍽️</div>
                    <div class="pv-overlay"></div>
                </div>
                <div class="product-body">
                    <h3>Dumbwaiter / Service Lift</h3>
                    <p>Compact service lifts for restaurants, hotels &amp; hospitals — optimised for food and freight.</p>
                    <div class="spec-row"><span class="spec-key">Capacity</span><span class="spec-val">50 – 300 kg</span></div>
                    <div class="spec-row"><span class="spec-key">Speed</span><span class="spec-val">0.2 – 0.5 m/s</span></div>
                    <div class="spec-row"><span class="spec-key">Use</span><span class="spec-val">Food / Freight</span></div>
                    <div class="spec-row"><span class="spec-key">Floors</span><span class="spec-val">Up to 20 stops</span></div>
                    <a href="#contact" class="product-action">Request Quotation →</a>
                </div>
            </div>

            {{-- 4. Goods / Freight --}}
            <div class="product-card fade-up d4">
                <div class="product-visual">
                    <img src="{{ asset('images/products/goods.jpg') }}"
                         alt="Goods elevator"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div class="pv-fallback pv-4" style="display:none">📦</div>
                    <div class="pv-overlay"></div>
                </div>
                <div class="product-body">
                    <h3>Goods / Freight Elevator</h3>
                    <p>Heavy-load elevators for warehouses, factories &amp; multi-storey commercial spaces.</p>
                    <div class="spec-row"><span class="spec-key">Capacity</span><span class="spec-val">1,000 – 5,000 kg</span></div>
                    <div class="spec-row"><span class="spec-key">Speed</span><span class="spec-val">Up to 1.0 m/s</span></div>
                    <div class="spec-row"><span class="spec-key">Drive</span><span class="spec-val">Geared / Hydraulic</span></div>
                    <div class="spec-row"><span class="spec-key">Door</span><span class="spec-val">Auto / Semi-Auto</span></div>
                    <a href="#contact" class="product-action">Request Quotation →</a>
                </div>
            </div>

            {{-- 5. Hospital --}}
            <div class="product-card fade-up d5">
                <div class="product-visual">
                    <img src="{{ asset('images/products/hospital.jpg') }}"
                         alt="Hospital stretcher elevator"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div class="pv-fallback pv-5" style="display:none">🏥</div>
                    <div class="pv-overlay"></div>
                    <span class="pv-badge badge-new">Specialised</span>
                </div>
                <div class="product-body">
                    <h3>Hospital / Stretcher Lift</h3>
                    <p>Extra-wide elevators for stretchers, medical equipment &amp; wheelchairs in healthcare settings.</p>
                    <div class="spec-row"><span class="spec-key">Capacity</span><span class="spec-val">1,000 – 1,600 kg</span></div>
                    <div class="spec-row"><span class="spec-key">Cabin Width</span><span class="spec-val">1,100 – 1,400 mm+</span></div>
                    <div class="spec-row"><span class="spec-key">Speed</span><span class="spec-val">1.0 m/s</span></div>
                    <div class="spec-row"><span class="spec-key">Feature</span><span class="spec-val">Stretcher-ready</span></div>
                    <a href="#contact" class="product-action">Request Quotation →</a>
                </div>
            </div>

            {{-- 6. Moving Walkway --}}
            <div class="product-card fade-up d6">
                <div class="product-visual">
                    <img src="{{ asset('images/products/walkway.jpg') }}"
                         alt="Airport moving walkway"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div class="pv-fallback pv-6" style="display:none">🚶</div>
                    <div class="pv-overlay"></div>
                </div>
                <div class="product-body">
                    <h3>Moving Walkway</h3>
                    <p>Horizontal escalators for airports, shopping centres &amp; transit hubs — moving people effortlessly.</p>
                    <div class="spec-row"><span class="spec-key">Width</span><span class="spec-val">800 – 1,000 mm</span></div>
                    <div class="spec-row"><span class="spec-key">Incline</span><span class="spec-val">0° – 12°</span></div>
                    <div class="spec-row"><span class="spec-key">Speed</span><span class="spec-val">0.5 m/s</span></div>
                    <div class="spec-row"><span class="spec-key">Length</span><span class="spec-val">Custom</span></div>
                    <a href="#contact" class="product-action">Request Quotation →</a>
                </div>
            </div>

        </div>
    </div>
</section>