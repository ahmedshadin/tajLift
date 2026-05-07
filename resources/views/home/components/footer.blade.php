{{-- ================================================================
     COMPONENT: FOOTER
     Path: resources/views/components/sections/footer.blade.php
     ================================================================ --}}
<style>
footer { background:#06100D; border-top:1px solid rgba(201,148,10,.1); }
.footer-top {
    display:grid;
    grid-template-columns:2fr 1fr 1fr 1.4fr;
    gap:48px;
    padding:64px var(--px,5%) 48px;
}
.footer-logo-row { display:flex;align-items:center;gap:11px;margin-bottom:16px; }
.footer-brand-name { font-family:var(--font-head);font-size:1rem;font-weight:800;color:var(--gold-light); }
.footer-desc { font-size:.86rem;color:rgba(255,255,255,.32);line-height:1.82;margin-bottom:20px; }
.footer-social { display:flex;gap:10px; }
.footer-col h4 {
    font-size:.68rem;color:rgba(255,255,255,.36);
    text-transform:uppercase;letter-spacing:.2em;
    margin-bottom:18px;font-weight:600;font-family:var(--font-body);
}
.footer-col ul li { margin-bottom:9px; }
.footer-col ul li a {
    color:rgba(255,255,255,.42);font-size:.87rem;
    transition:color .3s;
}
.footer-col ul li a:hover { color:var(--gold-light); }
.footer-bottom {
    display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;
    padding:24px var(--px,5%);
    border-top:1px solid rgba(255,255,255,.06);
}
.footer-bottom p { font-size:.78rem;color:rgba(255,255,255,.22); }
.footer-certs { display:flex;gap:8px;flex-wrap:wrap; }

@media(max-width:1024px){ .footer-top{grid-template-columns:1fr 1fr;} }
@media(max-width:600px)  { .footer-top{grid-template-columns:1fr;gap:32px;} }
@media(max-width:480px)  { .footer-bottom{flex-direction:column;text-align:center;} }
</style>

<footer role="contentinfo">
    <div class="footer-top">
        {{-- Brand --}}
        <div>
            <div class="footer-logo-row">
                <svg width="38" height="38" viewBox="0 0 44 44" fill="none" aria-hidden="true">
                    <rect width="44" height="44" rx="6" fill="rgba(201,148,10,0.12)"/>
                    <polygon points="22,8 37,34 7,34" fill="white" opacity="0.85"/>
                    <polygon points="22,18 30,34 14,34" fill="#0A5C4A"/>
                    <ellipse cx="22" cy="28" rx="10.5" ry="2.8" stroke="#C9940A" stroke-width="1.5" fill="none"/>
                </svg>
                <div class="footer-brand-name">Taj Technology Ltd</div>
            </div>
            <p class="footer-desc">
                Bangladesh's trusted partner in premium elevator, escalator &amp; vertical transport solutions.
                Elevating lives, one floor at a time.
            </p>
            <div class="footer-social">
                <a href="#" class="soc-btn" aria-label="Facebook">f</a>
                <a href="#" class="soc-btn" aria-label="LinkedIn">in</a>
                <a href="#" class="soc-btn" aria-label="YouTube">yt</a>
                <a href="https://wa.me/8801310340173" class="soc-btn" target="_blank" rel="noopener" aria-label="WhatsApp">wa</a>
            </div>
        </div>

        {{-- Services --}}
        <div class="footer-col">
            <h4>Services</h4>
            <ul>
                <li><a href="#services">New Installation</a></li>
                <li><a href="#services">Annual Maintenance</a></li>
                <li><a href="#services">Modernization</a></li>
                <li><a href="#services">Emergency Repair</a></li>
                <li><a href="#services">Inspection</a></li>
                <li><a href="#services">Spare Parts</a></li>
            </ul>
        </div>

        {{-- Products --}}
        <div class="footer-col">
            <h4>Products</h4>
            <ul>
                <li><a href="#products">Passenger Elevator</a></li>
                <li><a href="#products">Escalator</a></li>
                <li><a href="#products">Dumbwaiter</a></li>
                <li><a href="#products">Goods Elevator</a></li>
                <li><a href="#products">Hospital Lift</a></li>
                <li><a href="#products">Moving Walkway</a></li>
            </ul>
        </div>

        {{-- Contact --}}
        <div class="footer-col">
            <h4>Contact</h4>
            <ul>
                <li><a href="tel:+8801310340173">+880 1310-340173</a></li>
                <li><a href="tel:+8801918218639">+880 1918-218639</a></li>
                <li><a href="tel:+8801332547591">+880 1332-547591-99</a></li>
                <li><a href="mailto:md@tajtechnologyltd.com">md@tajtechnologyltd.com</a></li>
                <li><a href="https://www.tajtechnologyltd.com" target="_blank" rel="noopener">www.tajtechnologyltd.com</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© {{ date('Y') }} Taj Technology Ltd. All rights reserved.</p>
        <div class="footer-certs">
            <span class="cert">ISO Certified</span>
            <span class="cert">EN81 Compliant</span>
            <span class="cert">BNBC Standard</span>
        </div>
    </div>
</footer>