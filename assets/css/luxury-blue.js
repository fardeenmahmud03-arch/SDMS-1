/* ==========================================================================
   SDMS Luxury Blue Interactive Motion Engine
   - Scroll progress & ambient orb parallax
   - Sapphire/Cobalt constellation particle field
   - IntersectionObserver scroll choreography
   - Animated counters & 3D magnetic card tilt + spotlight tracking
   ========================================================================== */

(function () {
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1. Scroll Progress & Ambient Parallax
  const progressBar = document.getElementById('luxScrollProgress');
  const orb1 = document.querySelector('.lux-orb-1');
  const orb2 = document.querySelector('.lux-orb-2');
  const orb3 = document.querySelector('.lux-orb-3');

  function updateScrollEffects() {
    const scrollTop = window.scrollY || document.documentElement.scrollTop;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    if (progressBar && docHeight > 0) {
      progressBar.style.width = `${Math.min(100, Math.max(0, (scrollTop / docHeight) * 100))}%`;
    }
    if (!prefersReduced) {
      if (orb1) orb1.style.transform = `translate3d(${scrollTop * 0.04}px, ${scrollTop * 0.08}px, 0)`;
      if (orb2) orb2.style.transform = `translate3d(${-scrollTop * 0.05}px, ${scrollTop * 0.05}px, 0)`;
      if (orb3) orb3.style.transform = `translate3d(${scrollTop * 0.03}px, ${-scrollTop * 0.06}px, 0)`;
    }
  }

  window.addEventListener('scroll', updateScrollEffects, { passive: true });
  updateScrollEffects();

  // 2. Sapphire & Cobalt Particle Constellation Canvas
  const canvas = document.getElementById('luxParticleCanvas');
  if (canvas && !prefersReduced) {
    const ctx = canvas.getContext('2d');
    let width = (canvas.width = window.innerWidth);
    let height = (canvas.height = window.innerHeight);

    const mouse = { x: width * 0.5, y: height * 0.3, active: false };
    const particleCount = Math.min(68, Math.floor((width * height) / 24000));
    const colors = ['rgba(56, 189, 248, 0.72)', 'rgba(96, 165, 250, 0.68)', 'rgba(129, 140, 248, 0.62)'];

    const particles = Array.from({ length: particleCount }, () => ({
      x: Math.random() * width,
      y: Math.random() * height,
      vx: (Math.random() - 0.5) * 0.45,
      vy: (Math.random() - 0.5) * 0.45,
      r: Math.random() * 2.1 + 0.9,
      color: colors[Math.floor(Math.random() * colors.length)],
    }));

    window.addEventListener('resize', () => {
      width = canvas.width = window.innerWidth;
      height = canvas.height = window.innerHeight;
    });

    window.addEventListener('mousemove', (e) => {
      mouse.x = e.clientX;
      mouse.y = e.clientY;
      mouse.active = true;
    }, { passive: true });

    function tickParticles() {
      ctx.clearRect(0, 0, width, height);

      for (let i = 0; i < particles.length; i++) {
        const p = particles[i];
        p.x += p.vx;
        p.y += p.vy;

        if (p.x < 0 || p.x > width) p.vx *= -1;
        if (p.y < 0 || p.y > height) p.vy *= -1;

        if (mouse.active) {
          const dxm = mouse.x - p.x;
          const dym = mouse.y - p.y;
          const distM = Math.hypot(dxm, dym);
          if (distM < 140 && distM > 1) {
            p.x -= (dxm / distM) * 0.35;
            p.y -= (dym / distM) * 0.35;
          }
        }

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = p.color;
        ctx.fill();

        for (let j = i + 1; j < particles.length; j++) {
          const q = particles[j];
          const dist = Math.hypot(p.x - q.x, p.y - q.y);
          if (dist < 125) {
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(q.x, q.y);
            ctx.strokeStyle = `rgba(56, 189, 248, ${(1 - dist / 125) * 0.16})`;
            ctx.lineWidth = 0.9;
            ctx.stroke();
          }
        }
      }

      requestAnimationFrame(tickParticles);
    }
    requestAnimationFrame(tickParticles);
  }

  // 3. Scroll Reveal Choreography
  const revealEls = document.querySelectorAll('[data-reveal]');
  if ('IntersectionObserver' in window && !prefersReduced) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry, index) => {
          if (entry.isIntersecting) {
            setTimeout(() => {
              entry.target.classList.add('is-visible');
            }, index * 70);
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );
    revealEls.forEach((el) => observer.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-visible'));
  }

  // 4. Smooth Metric Counters
  document.querySelectorAll('.lux-counter').forEach((counter) => {
    const target = parseInt(counter.dataset.target || counter.textContent, 10);
    if (Number.isNaN(target) || prefersReduced) return;
    const duration = 900;
    const start = performance.now();
    counter.textContent = '0';

    function stepCounter(now) {
      const elapsed = now - start;
      const t = Math.min(1, elapsed / duration);
      const eased = 1 - Math.pow(1 - t, 3);
      counter.textContent = String(Math.round(eased * target));
      if (t < 1) requestAnimationFrame(stepCounter);
    }
    requestAnimationFrame(stepCounter);
  });

  // 5. Spotlight Hover & Subtle 3D Tilt on Glass Cards
  document.querySelectorAll('.lux-glass-card').forEach((card) => {
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      card.style.setProperty('--mouse-x', `${x}px`);
      card.style.setProperty('--mouse-y', `${y}px`);

      if (!prefersReduced && card.hasAttribute('data-tilt')) {
        const rx = ((y / rect.height) - 0.5) * -5.5;
        const ry = ((x / rect.width) - 0.5) * 6.5;
        card.style.transform = `perspective(900px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) translateY(-3px)`;
      }
    });

    card.addEventListener('mouseleave', () => {
      card.style.transform = '';
    });
  });
})();