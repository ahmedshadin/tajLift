{{-- ================================================================
     COMPONENT: CONTACT
     Path: resources/views/components/sections/contact.blade.php
     ================================================================ --}}
<style>
.contact-form-box {
    background:rgba(255,255,255,.04);
    border:1px solid rgba(255,255,255,.08);
    border-radius:var(--r-xl);
    padding:36px;
}
.contact-info-list { display:flex;flex-direction:column;gap:26px; }

.btn-submit-wrap .btn-submit {
    width:100%;
    background:var(--gold);
    color:var(--dark);
    border:none;
    padding:14px;
    border-radius:var(--r-sm);
    font-family:var(--font-head);
    font-size:.9rem;
    font-weight:700;
    cursor:pointer;
    transition:var(--tr);
    letter-spacing:.03em;
}
.btn-submit-wrap .btn-submit:hover {
    background:var(--gold-light);
    transform:translateY(-1px);
    box-shadow:var(--shadow-gold);
}
.btn-submit-wrap .btn-submit.success {
    background:var(--teal-mid);
    color:#fff;
    cursor:default;
    transform:none;
}

.map-embed {
    margin-top:24px;
    height:180px;
    border-radius:var(--r-lg);
    overflow:hidden;
    border:1px solid rgba(255,255,255,.08);
}
.map-embed iframe {
    width:100%;height:100%;border:none;
    filter:grayscale(30%) invert(90%) hue-rotate(145deg) brightness(.85);
}
</style>

<section class="section bg-dark" id="contact">
    <div class="container">
        <div class="label label-light fade-up">Get In Touch</div>
        <h2 class="t-h1 fade-up d1" style="color:#fff;margin-bottom:12px;letter-spacing:-.02em;">Let's Start Your Project</h2>
        <p class="fade-up d2" style="color:rgba(255,255,255,.45);max-width:500px;margin-bottom:56px;font-size:.95rem;line-height:1.75;">
            Our team is standing by to help you find the perfect vertical transport solution for your building.
        </p>

        <div class="grid-2" style="gap:56px;align-items:start;">

            {{-- Left: info --}}
            <div class="fade-left">
                <div class="contact-info-list">
                    <div class="contact-item">
                        <div class="contact-ico">📍</div>
                        <div>
                            <span class="contact-lbl">Office Address</span>
                            <span class="contact-val">Lily Pond Center, 3 R.K Mission Road,<br>Suite D-21, Motijheel C/A, Dhaka-1000</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-ico">📞</div>
                        <div>
                            <span class="contact-lbl">Phone Numbers</span>
                            <span class="contact-val">
                                <a href="tel:+8801310340173">+880 1310-340173</a><br>
                                <a href="tel:+8801918218639">+880 1918-218639</a><br>
                                <a href="tel:+8801332547591">+880 1332-547591-99</a>
                            </span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-ico">✉️</div>
                        <div>
                            <span class="contact-lbl">Email</span>
                            <span class="contact-val"><a href="mailto:md@tajtechnologyltd.com">md@tajtechnologyltd.com</a></span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-ico">🌐</div>
                        <div>
                            <span class="contact-lbl">Website</span>
                            <span class="contact-val"><a href="https://www.tajtechnologyltd.com" target="_blank" rel="noopener">www.tajtechnologyltd.com</a></span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-ico">👤</div>
                        <div>
                            <span class="contact-lbl">Managing Director</span>
                            <span class="contact-val">Engr. Khairul Islam</span>
                        </div>
                    </div>
                </div>

                <div class="map-embed">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d228.5!2d90.4125!3d23.7270!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMotijheel!5e0!3m2!1sen!2sbd!4v1"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Taj Technology office location">
                    </iframe>
                </div>
            </div>

            {{-- Right: form --}}
            <div class="contact-form-box fade-right">
                <form id="contactForm" novalidate>
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="name">Your Name</label>
                            <input class="form-control" type="text" id="name" name="name" placeholder="Full name" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="phone">Phone Number</label>
                            <input class="form-control" type="tel" id="phone" name="phone" placeholder="+880 …" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input class="form-control" type="email" id="email" name="email" placeholder="your@email.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="service">Service Required</label>
                        <select class="form-control" id="service" name="service">
                            <option value="">Select a service…</option>
                            <option>Passenger Elevator Installation</option>
                            <option>Escalator Installation</option>
                            <option>Goods / Freight Elevator</option>
                            <option>Dumbwaiter / Service Lift</option>
                            <option>Hospital Elevator</option>
                            <option>Moving Walkway</option>
                            <option>Annual Maintenance (AMC)</option>
                            <option>Modernization / Upgrade</option>
                            <option>Emergency Repair</option>
                            <option>Consultation / Site Survey</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="message">Building Details &amp; Message</label>
                        <textarea class="form-control" id="message" name="message"
                            placeholder="Tell us about your building, number of floors &amp; any specific requirements…"></textarea>
                    </div>
                    <div class="btn-submit-wrap">
                        <button type="submit" id="submitBtn" class="btn-submit">Send Enquiry →</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</section>