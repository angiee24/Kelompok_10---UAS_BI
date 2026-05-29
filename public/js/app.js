 

(function () {
    'use strict';

     
    const mobileToggle = document.querySelector('.mobile-toggle');
    const navMenu      = document.querySelector('.nav-menu');
    const navActions   = document.querySelector('.nav-actions');

    if (mobileToggle) {
        mobileToggle.addEventListener('click', function () {
            
            let drawer = document.getElementById('mobile-drawer');

            if (!drawer) {
                drawer = document.createElement('div');
                drawer.id = 'mobile-drawer';
                drawer.style.cssText = [
                    'position:fixed', 'top:68px', 'left:0', 'right:0', 'bottom:0',
                    'background:rgba(6,14,31,0.97)', 'z-index:999',
                    'display:flex', 'flex-direction:column', 'align-items:center',
                    'justify-content:flex-start', 'padding:32px 24px', 'gap:8px',
                    'animation:fadeInDown 0.2s ease'
                ].join(';');

                
                if (navMenu) {
                    navMenu.querySelectorAll('.nav-link').forEach(function (link) {
                        const clone = link.cloneNode(true);
                        clone.style.cssText = [
                            'width:100%', 'text-align:center', 'padding:16px',
                            'font-size:16px', 'border-radius:12px',
                            'color:rgba(255,255,255,0.85)'
                        ].join(';');
                        clone.addEventListener('click', function () {
                            drawer.remove();
                            updateToggleIcon(false);
                        });
                        drawer.appendChild(clone);
                    });
                }

                
                if (navActions) {
                    const sep = document.createElement('div');
                    sep.style.cssText = 'width:100%;height:1px;background:rgba(255,255,255,0.1);margin:16px 0;';
                    drawer.appendChild(sep);

                    navActions.querySelectorAll('a').forEach(function (link) {
                        const clone = link.cloneNode(true);
                        clone.style.cssText = [
                            'width:100%', 'text-align:center', 'padding:14px',
                            'font-size:15px', 'border-radius:12px', 'margin-bottom:8px'
                        ].join(';');
                        clone.addEventListener('click', function () { drawer.remove(); updateToggleIcon(false); });
                        drawer.appendChild(clone);
                    });
                }

                document.body.appendChild(drawer);
                updateToggleIcon(true);
            } else {
                drawer.remove();
                updateToggleIcon(false);
            }
        });

        
        document.addEventListener('click', function (e) {
            if (!mobileToggle.contains(e.target)) {
                const drawer = document.getElementById('mobile-drawer');
                if (drawer) { drawer.remove(); updateToggleIcon(false); }
            }
        });
    }

    function updateToggleIcon(open) {
        if (!mobileToggle) return;
        const icon = mobileToggle.querySelector('i');
        if (icon) icon.className = open ? 'fa fa-times' : 'fa fa-bars';
    }

     
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 20) {
                navbar.style.boxShadow = '0 4px 24px rgba(0,0,0,0.25)';
                navbar.style.backdropFilter = 'blur(24px)';
            } else {
                navbar.style.boxShadow = '';
                navbar.style.backdropFilter = 'blur(20px)';
            }
        }, { passive: true });
    }

     
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const id = this.getAttribute('href');
            if (id === '#') return;
            const target = document.querySelector(id);
            if (target) {
                e.preventDefault();
                window.scrollTo({
                    top: target.getBoundingClientRect().top + window.scrollY - 80,
                    behavior: 'smooth'
                });
            }
        });
    });

     
    function dismissFlash() {
        document.querySelectorAll('.flash-msg').forEach(function (msg) {
            msg.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            msg.style.opacity    = '0';
            msg.style.transform  = 'translateY(-8px)';
            setTimeout(function () { msg.remove(); }, 500);
        });
    }
    setTimeout(dismissFlash, 5000);

    document.querySelectorAll('.flash-msg').forEach(function (msg) {
        msg.style.cursor = 'pointer';
        msg.addEventListener('click', function () { dismissFlash(); });
    });

     
    document.querySelectorAll('form.bb-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            let valid = true;

            form.querySelectorAll('[required]').forEach(function (field) {
                const errorEl = field.parentElement.querySelector('.bb-error');
                const value   = field.value.trim();

                if (!value) {
                    valid = false;
                    field.style.borderColor = '#ef4444';
                    if (!errorEl) {
                        const err = document.createElement('div');
                        err.className = 'bb-error';
                        err.style.cssText = 'color:#ef4444;font-size:12px;margin-top:4px;';
                        err.textContent   = field.getAttribute('data-error') || 'Field ini wajib diisi.';
                        field.parentElement.appendChild(err);
                    }
                } else {
                    field.style.borderColor = '';
                    if (errorEl) errorEl.remove();

                    
                    if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                        valid = false;
                        field.style.borderColor = '#ef4444';
                        const err = document.createElement('div');
                        err.className  = 'bb-error';
                        err.style.cssText = 'color:#ef4444;font-size:12px;margin-top:4px;';
                        err.textContent   = 'Format email tidak valid.';
                        field.parentElement.appendChild(err);
                    }

                    
                    if (field.id === 'password_confirm') {
                        const passEl = document.getElementById('password');
                        if (passEl && passEl.value !== value) {
                            valid = false;
                            field.style.borderColor = '#ef4444';
                            const err = document.createElement('div');
                            err.className  = 'bb-error';
                            err.style.cssText = 'color:#ef4444;font-size:12px;margin-top:4px;';
                            err.textContent   = 'Password tidak cocok.';
                            field.parentElement.appendChild(err);
                        }
                    }
                }

                
                field.addEventListener('input', function () {
                    this.style.borderColor = '';
                    const err = this.parentElement.querySelector('.bb-error');
                    if (err) err.remove();
                }, { once: true });
            });

            if (!valid) {
                e.preventDefault();
                
                const firstError = form.querySelector('.bb-error');
                if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                
                const btn = form.querySelector('[type="submit"]');
                if (btn) {
                    btn.disabled     = true;
                    btn.dataset.orig = btn.innerHTML;
                    btn.innerHTML    = '<i class="fa fa-spinner fa-spin"></i> Memproses...';
                }
            }
        });
    });

     
    document.querySelectorAll('.currency-input').forEach(function (input) {
        function format(val) {
            const num = val.replace(/[^0-9]/g, '');
            return num ? Number(num).toLocaleString('id-ID') : '';
        }

        input.addEventListener('input', function () {
            const pos  = this.selectionStart;
            const prev = this.value.length;
            this.value = format(this.value);
            const diff = this.value.length - prev;
            this.setSelectionRange(pos + diff, pos + diff);
        });

        
        input.addEventListener('change', function () {
            const raw = this.value.replace(/[^0-9]/g, '');
            const hiddenId = this.getAttribute('data-raw-input');
            if (hiddenId) {
                const hidden = document.getElementById(hiddenId);
                if (hidden) hidden.value = raw;
            }
        });
    });

     
    (function initBackToTop() {
        const btn = document.createElement('button');
        btn.id    = 'backToTop';
        btn.innerHTML = '<i class="fa fa-chevron-up"></i>';
        btn.setAttribute('aria-label', 'Kembali ke atas');
        btn.style.cssText = [
            'position:fixed', 'bottom:28px', 'right:28px', 'z-index:999',
            'width:44px', 'height:44px', 'border-radius:50%',
            'background:linear-gradient(135deg,#2563eb,#1d4ed8)', 'color:white',
            'border:none', 'cursor:pointer', 'font-size:16px',
            'box-shadow:0 4px 16px rgba(37,99,235,0.4)',
            'opacity:0', 'transform:translateY(20px)',
            'transition:opacity 0.3s ease, transform 0.3s ease',
            'display:flex', 'align-items:center', 'justify-content:center'
        ].join(';');
        document.body.appendChild(btn);

        window.addEventListener('scroll', function () {
            if (window.scrollY > 300) {
                btn.style.opacity   = '1';
                btn.style.transform = 'translateY(0)';
            } else {
                btn.style.opacity   = '0';
                btn.style.transform = 'translateY(20px)';
            }
        }, { passive: true });

        btn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        btn.addEventListener('mouseenter', function () {
            this.style.transform = 'translateY(-2px) scale(1.05)';
        });
        btn.addEventListener('mouseleave', function () {
            this.style.transform = window.scrollY > 300 ? 'translateY(0)' : 'translateY(20px)';
        });
    })();

     
    document.querySelectorAll('.hover-lift').forEach(function (card) {
        card.style.transition = 'transform 0.25s ease, box-shadow 0.25s ease';
        card.addEventListener('mouseenter', function () {
            this.style.transform  = 'translateY(-4px)';
            this.style.boxShadow  = '0 12px 40px rgba(37,99,235,0.15)';
        });
        card.addEventListener('mouseleave', function () {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
    });

     
    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    entry.target.style.opacity    = '1';
                    entry.target.style.transform  = 'translateY(0)';
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.reveal').forEach(function (el) {
            el.style.opacity   = '0';
            el.style.transform = 'translateY(24px)';
            revealObserver.observe(el);
        });
    }

     
    (function setActiveNav() {
        const path = window.location.pathname.replace('/BlueBank/public', '') || '/';
        document.querySelectorAll('.nav-menu .nav-link').forEach(function (link) {
            const href = link.getAttribute('href') || '';
            const linkPath = href.replace(/.*\/BlueBank\/public/, '') || '/';

            link.classList.remove('active');
            if (linkPath === '/' && path === '/') {
                link.classList.add('active');
            } else if (linkPath !== '/' && path.startsWith(linkPath)) {
                link.classList.add('active');
            }
        });
    })();

     
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            const openDropdown = document.querySelector('.dropdown-menu[style*="visible"]');
            if (openDropdown) openDropdown.style.visibility = 'hidden';

            const mobileDrawer = document.getElementById('mobile-drawer');
            if (mobileDrawer) { mobileDrawer.remove(); updateToggleIcon(false); }
        }
    });

     
    document.querySelectorAll('.score-slider').forEach(function (slider) {
        const outputId = slider.getAttribute('data-output');
        const output   = outputId ? document.getElementById(outputId) : null;
        const prefix   = slider.getAttribute('data-prefix') || '';
        const suffix   = slider.getAttribute('data-suffix') || '';

        function updateOutput() {
            const val = Number(slider.value).toLocaleString('id-ID');
            if (output) output.textContent = prefix + val + suffix;

            
            const pct = ((slider.value - slider.min) / (slider.max - slider.min)) * 100;
            slider.style.background = [
                'linear-gradient(to right,',
                '#2563eb 0%,',
                '#2563eb ' + pct + '%,',
                '#e2e8f0 ' + pct + '%,',
                '#e2e8f0 100%)'
            ].join(' ');
        }

        slider.addEventListener('input', updateOutput);
        updateOutput(); 
    });

     
    document.querySelectorAll('img[data-src]').forEach(function (img) {
        if ('loading' in HTMLImageElement.prototype) {
            img.src     = img.dataset.src;
            img.loading = 'lazy';
        } else if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver(function (entries, obs) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.src = entry.target.dataset.src;
                        obs.unobserve(entry.target);
                    }
                });
            });
            io.observe(img);
        }
    });

     
    document.addEventListener('click', function (e) {
        const el = e.target.closest('[data-copy]');
        if (!el) return;
        const text = el.getAttribute('data-copy') ||
                     document.getElementById(el.getAttribute('data-copy-from'))?.textContent || '';
        navigator.clipboard.writeText(text).then(function () {
            const orig = el.innerHTML;
            el.innerHTML = '<i class="fa fa-check"></i> Tersalin!';
            el.style.color = '#16a34a';
            setTimeout(function () { el.innerHTML = orig; el.style.color = ''; }, 1800);
        });
    });

     
    window.addEventListener('error', function (e) {
        console.warn('[BlueBank App] JS error:', e.message);
    });

     
    (function injectKeyframes() {
        if (document.getElementById('bb-keyframes')) return;
        const style = document.createElement('style');
        style.id = 'bb-keyframes';
        style.textContent = [
            '@keyframes fadeInDown {',
            '  from { opacity: 0; transform: translateY(-12px); }',
            '  to   { opacity: 1; transform: translateY(0); }',
            '}'
        ].join('\n');
        document.head.appendChild(style);
    })();

})();
