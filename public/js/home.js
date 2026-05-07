let currentSlide=0;
const slides=document.querySelectorAll('.slide');
const dotsContainer=document.getElementById('sliderDots');
slides.forEach((_,i)=>{
  const dot=document.createElement('div');
  dot.className='dot'+(i===0?' active':'');
  dot.onclick=()=>goToSlide(i);
  dotsContainer.appendChild(dot);
});
function goToSlide(n){
  slides[currentSlide].classList.remove('active');
  document.querySelectorAll('.dot')[currentSlide].classList.remove('active');
  currentSlide=(n+slides.length)%slides.length;
  slides[currentSlide].classList.add('active');
  document.querySelectorAll('.dot')[currentSlide].classList.add('active');
}
function changeSlide(dir){goToSlide(currentSlide+dir)}
setInterval(()=>changeSlide(1),5000);

// NAV MOBILE
function toggleMenu(){
  const m=document.getElementById('mobileMenu');
  m.classList.toggle('open');
}

// SCROLL ANIMATIONS
const observer=new IntersectionObserver((entries)=>{
  entries.forEach(e=>{if(e.isIntersecting)e.target.classList.add('visible')});
},{threshold:0.1});
document.querySelectorAll('.fade-up').forEach(el=>observer.observe(el));

// NAV SCROLL
window.addEventListener('scroll',()=>{
  const nav=document.querySelector('nav');
  nav.style.background=window.scrollY>80?'rgba(13,31,26,0.98)':'rgba(13,31,26,0.95)';
});

// FORM SUBMIT
function handleSubmit(){
  const btn=document.querySelector('.btn-submit');
  btn.textContent='✅ Sent! We will contact you soon.';
  btn.style.background='#1D9E75';
  setTimeout(()=>{btn.textContent='Send Enquiry →';btn.style.background='';},4000);
}