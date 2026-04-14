(function () {
  const body = document.body;
  const path = window.location.pathname.split('/').pop() || 'index.html';

  const scrollProgress = () => {
    const total = document.documentElement.scrollHeight - window.innerHeight;
    const progress = total > 0 ? (window.scrollY / total) * 100 : 0;
    document.documentElement.style.setProperty('--scroll-progress', `${progress}%`);
  };

  window.addEventListener('scroll', scrollProgress, { passive: true });
  scrollProgress();

  const currentLinks = document.querySelectorAll('[data-nav]');
  currentLinks.forEach((link) => {
    const href = link.getAttribute('href');
    if (href === path) {
      link.classList.add('active');
    }
  });

  const menuToggle = document.querySelector('[data-menu-toggle]');
  const navLinks = document.querySelector('[data-nav-links]');
  if (menuToggle && navLinks) {
    menuToggle.addEventListener('click', () => {
      navLinks.classList.toggle('open');
    });
    navLinks.querySelectorAll('a').forEach((a) => {
      a.addEventListener('click', () => navLinks.classList.remove('open'));
    });
  }

  const glow = document.querySelector('.mouse-glow');
  if (glow) {
    window.addEventListener('mousemove', (event) => {
      glow.style.left = `${event.clientX}px`;
      glow.style.top = `${event.clientY}px`;
      glow.style.opacity = '1';
    });
    window.addEventListener('mouseleave', () => {
      glow.style.opacity = '0';
    });
  }

  const reveals = document.querySelectorAll('.reveal');
  const revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('in-view');
          revealObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.16 }
  );
  reveals.forEach((el) => revealObserver.observe(el));

  const countEls = document.querySelectorAll('[data-count]');
  const animateCount = (el) => {
    const target = Number(el.dataset.count || 0);
    const suffix = el.dataset.suffix || '';
    const duration = 1200;
    const start = performance.now();

    const tick = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = `${Math.floor(target * eased)}${suffix}`;
      if (progress < 1) requestAnimationFrame(tick);
    };

    requestAnimationFrame(tick);
  };
  const countObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          animateCount(entry.target);
          countObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.45 }
  );
  countEls.forEach((el) => countObserver.observe(el));

  const typeEl = document.querySelector('[data-typewriter]');
  if (typeEl) {
    const words = (typeEl.dataset.words || '').split('|').map((w) => w.trim()).filter(Boolean);
    if (words.length) {
      let wordIndex = 0;
      let charIndex = 0;
      let deleting = false;

      const loop = () => {
        const current = words[wordIndex];
        if (!deleting) {
          charIndex += 1;
        } else {
          charIndex -= 1;
        }

        typeEl.textContent = current.slice(0, charIndex);

        let delay = deleting ? 50 : 85;
        if (!deleting && charIndex === current.length) {
          delay = 1500;
          deleting = true;
        } else if (deleting && charIndex === 0) {
          deleting = false;
          wordIndex = (wordIndex + 1) % words.length;
          delay = 260;
        }
        window.setTimeout(loop, delay);
      };
      loop();
    }
  }

  const tiltCards = document.querySelectorAll('.tilt-card');
  tiltCards.forEach((card) => {
    const strength = 8;
    card.addEventListener('mousemove', (event) => {
      const rect = card.getBoundingClientRect();
      const x = event.clientX - rect.left;
      const y = event.clientY - rect.top;
      const rotateX = ((y / rect.height) - 0.5) * -strength;
      const rotateY = ((x / rect.width) - 0.5) * strength;
      card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-4px)`;
    });
    card.addEventListener('mouseleave', () => {
      card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0)';
    });
  });

  const toast = document.querySelector('[data-toast]');
  let toastTimer = null;
  const showToast = (message) => {
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => toast.classList.remove('show'), 2600);
  };

  document.querySelectorAll('[data-demo-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const formType = form.dataset.demoForm;
      if (formType === 'contact') {
        showToast('Message simulé envoyé. Connecte un backend plus tard si besoin.');
      } else if (formType === 'login') {
        showToast('Connexion simulée réussie. Interface frontend uniquement.');
      } else if (formType === 'register') {
        showToast('Inscription simulée enregistrée localement.');
      } else {
        showToast('Action effectuée en mode démo.');
      }
      form.reset();
      updateRegisterProgress();
    });
  });

  document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
      const inputId = button.dataset.passwordToggle;
      const input = document.getElementById(inputId);
      if (!input) return;
      const isPassword = input.type === 'password';
      input.type = isPassword ? 'text' : 'password';
      button.textContent = isPassword ? 'Masquer' : 'Afficher';
    });
  });

  const registerProgress = document.querySelector('[data-register-progress]');
  const registerFields = document.querySelectorAll('[data-register-field]');
  const updateRegisterProgress = () => {
    if (!registerProgress || !registerFields.length) return;
    const filled = [...registerFields].filter((field) => field.value.trim().length > 0).length;
    const ratio = Math.round((filled / registerFields.length) * 100);
    registerProgress.style.width = `${ratio}%`;
    const target = document.querySelector('[data-register-progress-label]');
    if (target) target.textContent = `${ratio}% complété`;
  };

  const setupConditionalOtherField = (selectId, inputId, wrapperSelector) => {
    const select = document.getElementById(selectId);
    const input = document.getElementById(inputId);
    const wrapper = document.querySelector(wrapperSelector);
    if (!select || !input || !wrapper) return;

    const toggle = () => {
      const isOther = select.value.toLowerCase() === 'autre';
      wrapper.hidden = !isOther;
      input.required = isOther;
      if (!isOther) {
        input.value = '';
      }
    };

    select.addEventListener('change', () => {
      toggle();
      updateRegisterProgress();
    });

    toggle();
  };

  setupConditionalOtherField('level', 'levelOther', '[data-other-for="level"]');
  setupConditionalOtherField('track', 'trackOther', '[data-other-for="track"]');

  registerFields.forEach((field) => {
    field.addEventListener('input', updateRegisterProgress);
  });
  updateRegisterProgress();

  const faqButtons = document.querySelectorAll('[data-faq-button]');
  faqButtons.forEach((button) => {
    button.addEventListener('click', () => {
      const item = button.closest('.faq-card');
      if (!item) return;
      item.classList.toggle('open');
    });
  });

  const canvas = document.querySelector('[data-particles]');
  if (canvas) {
    const ctx = canvas.getContext('2d');
    let width = 0;
    let height = 0;
    let particles = [];

    const resize = () => {
      width = canvas.width = window.innerWidth;
      height = canvas.height = window.innerHeight;
      const count = Math.min(90, Math.max(40, Math.floor(width / 18)));
      particles = Array.from({ length: count }, () => ({
        x: Math.random() * width,
        y: Math.random() * height,
        vx: (Math.random() - 0.5) * 0.35,
        vy: (Math.random() - 0.5) * 0.35,
        r: Math.random() * 1.8 + 0.6,
      }));
    };

    const draw = () => {
      ctx.clearRect(0, 0, width, height);

      for (let i = 0; i < particles.length; i += 1) {
        const p = particles[i];
        p.x += p.vx;
        p.y += p.vy;

        if (p.x < 0 || p.x > width) p.vx *= -1;
        if (p.y < 0 || p.y > height) p.vy *= -1;

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(182, 151, 255, 0.8)';
        ctx.fill();

        for (let j = i + 1; j < particles.length; j += 1) {
          const q = particles[j];
          const dx = p.x - q.x;
          const dy = p.y - q.y;
          const dist = Math.hypot(dx, dy);
          if (dist < 120) {
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(q.x, q.y);
            ctx.strokeStyle = `rgba(139, 92, 246, ${0.12 - dist / 1200})`;
            ctx.lineWidth = 1;
            ctx.stroke();
          }
        }
      }
      requestAnimationFrame(draw);
    };

    resize();
    draw();
    window.addEventListener('resize', resize);
  }

  const yearEls = document.querySelectorAll('[data-year]');
  yearEls.forEach((el) => {
    el.textContent = new Date().getFullYear();
  });
})();
