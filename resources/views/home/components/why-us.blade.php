{{-- ================================================================
     COMPONENT: WHY US
     Path: resources/views/components/sections/why.blade.php
     ================================================================ --}}
<style>
.why-grid { display:grid; grid-template-columns:repeat(3,1fr); }
@media(max-width:768px){ .why-grid{grid-template-columns:repeat(2,1fr);} }
@media(max-width:480px){ .why-grid{grid-template-columns:1fr 1fr;} }
</style>

<section class="section bg-dark" id="why">
    <div class="container">
        <div class="label label-light fade-up">Why Choose Us</div>
        <h2 class="t-h1 fade-up d1" style="color:#fff;margin-bottom:56px;letter-spacing:-.02em;">The Taj Advantage</h2>
    </div>
    <div class="why-grid">
        <div class="why-item fade-up d1"><div class="why-num">01</div><h3>Certified Engineers</h3><p>Every project led by qualified mechanical &amp; electrical engineers with hands-on vertical transport expertise.</p></div>
        <div class="why-item fade-up d2"><div class="why-num">02</div><h3>Global Brands, Local Care</h3><p>Internationally certified manufacturers backed by locally available, round-the-clock support teams.</p></div>
        <div class="why-item fade-up d3"><div class="why-num">03</div><h3>End-to-End Service</h3><p>Survey, design, supply, installation, commissioning, and lifetime maintenance — one partner for everything.</p></div>
        <div class="why-item fade-up d4"><div class="why-num">04</div><h3>Safety Compliance</h3><p>All installations follow international EN81 standards and Bangladesh National Building Code requirements.</p></div>
        <div class="why-item fade-up d5"><div class="why-num">05</div><h3>Energy Efficiency</h3><p>VVVF drive systems reduce energy consumption by up to 40% compared to conventional systems.</p></div>
        <div class="why-item fade-up d6"><div class="why-num">06</div><h3>Transparent Pricing</h3><p>No hidden costs — clear quotations, milestone-based payments and full documentation every time.</p></div>
    </div>
</section>