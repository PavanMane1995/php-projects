// Time2Teleport home page enhancements. Load this after the page's own script.
(() => {
  const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const hero = document.querySelector('.hero-gradient');
  if (!hero) return;
  const title = hero.querySelector('h1');
  const input = document.getElementById('hero-search');

  const style = document.createElement('style');
  style.textContent = `
    .hero-gradient{min-height:88vh;isolation:isolate}
    .slide{position:absolute;inset:0;background-size:cover;background-position:center;opacity:0;transition:opacity 1.4s}
    .slide::after{content:"";position:absolute;inset:0;background:linear-gradient(rgba(20,0,50,.35),rgba(20,0,50,.7))}
    .slide.on{opacity:1;animation:zoom 8s ease-out forwards}
    @keyframes zoom{to{transform:scale(1.08)}}
    .slides{position:absolute;inset:0;z-index:-1;overflow:hidden}
    #place{display:block;color:#d9c2ff;font-family:'Dancing Script',cursive;font-size:1.3em}
    .chip{color:#fff;border:1px solid rgba(255,255,255,.55);border-radius:99px;padding:6px 16px;margin:6px;backdrop-filter:blur(6px)}
    .chip:hover,.chip:focus-visible{background:#fff;color:#7000FF}
    #progress{position:fixed;top:0;left:0;height:4px;width:100%;background:linear-gradient(90deg,#7000FF,#ff4fa3);transform-origin:left;transform:scaleX(0);z-index:70}
  `;
  document.head.appendChild(style);

  // 1. Destination slideshow that changes with the headline
  const u = id => `https://images.unsplash.com/photo-${id}?auto=format&fit=crop&q=80&w=2000`;
  const places = [
    ['Bali', u('1537996194471-e657df975ab4')],
    ['Italy', u('1552832230-c0197dd311b5')],
    ['the world', u('1449034446853-66c86144b0ad')]
  ];
  title.innerHTML = 'Teleport yourself to <span id="place"></span>';
  const word = document.getElementById('place');
  const layer = document.createElement('div');
  layer.className = 'slides';
  hero.prepend(layer);
  const slides = places.map(([, url]) => {
    const d = document.createElement('div');
    d.className = 'slide';
    d.style.backgroundImage = `url("${url}")`;
    layer.appendChild(d);
    return d;
  });
  let i = 0;
  const show = () => {
    slides.forEach((s, n) => s.classList.toggle('on', n === i));
    word.textContent = places[i][0];
    if (!calm) word.animate([{opacity: 0, transform: 'translateY(20px)'}, {opacity: 1, transform: 'none'}], 700);
  };
  show();
  if (!calm) setInterval(() => { i = (i + 1) % places.length; show(); }, 5000);

  // 2. One-tap destination chips that fill the search box
  const chips = document.createElement('div');
  chips.className = 'mt-6';
  ['Bali', 'Europe', 'Thailand', 'Bhutan', 'Mauritius', 'Andaman'].forEach(name => {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = 'chip';
    b.textContent = name;
    b.onclick = e => {
      e.stopPropagation();
      input.value = name;
      input.dispatchEvent(new Event('input'));
      input.focus();
    };
    chips.appendChild(b);
  });
  hero.querySelector('.max-w-4xl').appendChild(chips);

  // 3. Press Enter to search
  input.addEventListener('keydown', e => { if (e.key === 'Enter') handleHeroSearch(); });

  // 4. Scroll progress bar
  const bar = document.body.appendChild(document.createElement('div'));
  bar.id = 'progress';
  addEventListener('scroll', () => {
    const max = document.documentElement.scrollHeight - innerHeight;
    bar.style.transform = `scaleX(${max > 0 ? scrollY / max : 0})`;
  }, {passive: true});

  if (calm) return;

  // 5. Package cards tilt towards the mouse
  document.querySelectorAll('a.card-lift').forEach(card => {
    card.addEventListener('pointermove', e => {
      if (e.pointerType !== 'mouse') return;
      const r = card.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - 0.5;
      const y = (e.clientY - r.top) / r.height - 0.5;
      card.style.transform = `perspective(900px) rotateY(${x * 8}deg) rotateX(${-y * 8}deg) translateY(-8px)`;
    });
    card.addEventListener('pointerleave', () => card.style.transform = '');
  });

  // 6. Cards appear one after another as you scroll to them
  const seen = new IntersectionObserver(entries => entries.forEach(en => {
    if (!en.isIntersecting) return;
    const n = [...en.target.parentElement.children].indexOf(en.target);
    en.target.animate([{opacity: 0, translate: '0 40px'}, {opacity: 1, translate: '0 0'}],
      {duration: 700, delay: n * 150, fill: 'backwards', easing: 'ease-out'});
    seen.unobserve(en.target);
  }), {threshold: 0.2});
  document.querySelectorAll('section .grid > *').forEach(el => seen.observe(el));
})();