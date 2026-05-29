 

(function () {
    'use strict';

     
    const toggleSidebar = document.getElementById('toggleSidebar');
    const sidebar       = document.getElementById('sidebar');
    const mainPanel     = document.querySelector('.main-panel');

    if (toggleSidebar && sidebar && mainPanel) {
        toggleSidebar.addEventListener('click', function () {
            sidebar.classList.toggle('collapsed');
            mainPanel.classList.toggle('expanded');

            
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('bluebankSidebarCollapsed', isCollapsed);
        });

        
        const savedState = localStorage.getItem('bluebankSidebarCollapsed');
        if (savedState === 'true') {
            sidebar.classList.add('collapsed');
            mainPanel.classList.add('expanded');
        }
    }

     
    const userDropdownBtn = document.getElementById('userDropdownBtn');
    const userDropdown    = document.getElementById('userDropdown');

    if (userDropdownBtn && userDropdown) {
        userDropdownBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = userDropdown.style.display === 'block';
            userDropdown.style.display = isOpen ? 'none' : 'block';
            userDropdownBtn.querySelector('i.fa-chevron-down')?.style &&
                (userDropdownBtn.querySelector('i.fa-chevron-down').style.transform = isOpen ? '' : 'rotate(180deg)');
        });

        document.addEventListener('click', function () {
            userDropdown.style.display = 'none';
            const chevron = userDropdownBtn.querySelector('i.fa-chevron-down');
            if (chevron) chevron.style.transform = '';
        });
    }

     
    function dismissFlash() {
        const flashMsgs = document.querySelectorAll('.flash-msg');
        flashMsgs.forEach(function (msg) {
            msg.style.transition = 'opacity 0.5s ease';
            msg.style.opacity    = '0';
            setTimeout(function () { msg.remove(); }, 500);
        });
    }
    setTimeout(dismissFlash, 5000);

    
    document.querySelectorAll('.flash-msg').forEach(function (msg) {
        msg.style.cursor = 'pointer';
        msg.title        = 'Klik untuk menutup';
        msg.addEventListener('click', function () {
            msg.style.transition = 'opacity 0.3s ease';
            msg.style.opacity    = '0';
            setTimeout(function () { msg.remove(); }, 300);
        });
    });

     
    const searchInput = document.querySelector('.topbar .search-bar input');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value.trim().toLowerCase();
            const rows  = document.querySelectorAll('.data-table tbody tr');
            rows.forEach(function (row) {
                const text = row.textContent.toLowerCase();
                if (query === '' || text.includes(query)) {
                    row.style.display = '';
                    if (query !== '') {
                        row.style.background = 'rgba(37,99,235,0.04)';
                    } else {
                        row.style.background = '';
                    }
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

     
    document.querySelectorAll('.data-table tbody tr').forEach(function (row) {
        row.addEventListener('mouseenter', function () {
            this.style.transition  = 'background 0.18s ease';
            this.style.background  = '#f0f6ff';
        });
        row.addEventListener('mouseleave', function () {
            this.style.background = '';
        });
    });

     
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.page-btn');
        if (!btn) return;

        
        if (btn.querySelector('i')) return;

        document.querySelectorAll('.page-btn').forEach(function (b) {
            b.classList.remove('active');
            b.setAttribute('aria-current', 'false');
        });

        btn.classList.add('active');
        btn.setAttribute('aria-current', 'page');
    });

     
    document.querySelectorAll('.badge').forEach(function (badge) {
        const text = badge.textContent.trim().toLowerCase();
        if (text.includes('low risk'))    { badge.classList.add('badge-green');  return; }
        if (text.includes('medium risk')) { badge.classList.add('badge-orange'); return; }
        if (text.includes('high risk'))   { badge.classList.add('badge-red');    return; }
        if (text.includes('approved') || text.includes('disetujui')) { badge.classList.add('badge-green');  return; }
        if (text.includes('rejected') || text.includes('ditolak'))   { badge.classList.add('badge-red');    return; }
        if (text.includes('pending') || text.includes('ditinjau'))   { badge.classList.add('badge-orange'); return; }
    });

     
    (function updateTopbarTitle() {
        const activeNav = document.querySelector('.sidebar-nav .nav-item.active span');
        const topbarTitle = document.querySelector('.topbar-left > div > div:first-child');
        if (activeNav && topbarTitle) {
            
            if (topbarTitle.textContent === 'DSS Dashboard') return;
        }
    })();

     
    document.addEventListener('click', function (e) {
        const el = e.target.closest('[data-confirm]');
        if (!el) return;
        const msg = el.getAttribute('data-confirm') || 'Apakah Anda yakin?';
        if (!window.confirm(msg)) {
            e.preventDefault();
            e.stopPropagation();
        }
    });

     
    document.querySelectorAll('.data-table thead th.sortable').forEach(function (th) {
        th.style.cursor = 'pointer';
        th.setAttribute('title', 'Klik untuk mengurutkan');

        th.addEventListener('click', function () {
            const table = th.closest('table');
            const tbody = table.querySelector('tbody');
            const idx   = Array.from(th.parentElement.children).indexOf(th);
            const asc   = th.dataset.sortDir !== 'asc';
            th.dataset.sortDir = asc ? 'asc' : 'desc';

            
            th.parentElement.querySelectorAll('th').forEach(function (t) {
                t.querySelector('.sort-icon')?.remove();
            });

            
            const icon = document.createElement('i');
            icon.className = 'sort-icon fa fa-sort-' + (asc ? 'up' : 'down');
            icon.style.cssText = 'margin-left: 4px; font-size: 10px; color: #2563eb;';
            th.appendChild(icon);

            const rows = Array.from(tbody.querySelectorAll('tr'));
            rows.sort(function (a, b) {
                const aText = (a.cells[idx]?.textContent || '').trim();
                const bText = (b.cells[idx]?.textContent || '').trim();
                const aNum  = parseFloat(aText.replace(/[^0-9.-]/g, ''));
                const bNum  = parseFloat(bText.replace(/[^0-9.-]/g, ''));

                if (!isNaN(aNum) && !isNaN(bNum)) {
                    return asc ? aNum - bNum : bNum - aNum;
                }
                return asc ? aText.localeCompare(bText) : bText.localeCompare(aText);
            });
            rows.forEach(function (row) { tbody.appendChild(row); });
        });
    });

     
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-export]');
        if (!btn) return;

        const format  = btn.getAttribute('data-export');
        const tableId = btn.getAttribute('data-table');
        const table   = tableId ? document.getElementById(tableId) : document.querySelector('.data-table');

        if (!table) return;

        const rows  = Array.from(table.querySelectorAll('tr'));
        const lines = rows.map(function (row) {
            return Array.from(row.querySelectorAll('th, td')).map(function (cell) {
                
                let text = cell.textContent.trim().replace(/\s+/g, ' ');
                if (format === 'csv') text = '"' + text.replace(/"/g, '""') + '"';
                return text;
            }).join(format === 'csv' ? ',' : '\t');
        });

        const content  = lines.join('\n');
        const mimeType = format === 'csv' ? 'text/csv;charset=utf-8;' : 'application/vnd.ms-excel';
        const ext      = format === 'csv' ? '.csv' : '.xls';
        const filename = 'bluebank-export-' + new Date().toISOString().slice(0, 10) + ext;

        const blob = new Blob(['\uFEFF' + content], { type: mimeType });
        const url  = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.setAttribute('href', url);
        link.setAttribute('download', filename);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    });

     
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-action="print"]');
        if (!btn) return;
        window.print();
    });

     
    const dateRangeBtn = document.querySelector('.date-range-btn');
    if (dateRangeBtn) {
        dateRangeBtn.addEventListener('click', function () {
            
            
            this.style.background = '#e0e7ff';
            this.style.color      = '#3730a3';
            setTimeout(function () {
                dateRangeBtn.style.background = '';
                dateRangeBtn.style.color      = '';
            }, 300);
        });
    }

     
    if ('IntersectionObserver' in window) {
        const animTargets = document.querySelectorAll('.card, .kpi-card, .chart-card, .glass-card');

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    entry.target.style.opacity    = '1';
                    entry.target.style.transform  = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        animTargets.forEach(function (el) {
            el.style.opacity   = '0';
            el.style.transform = 'translateY(16px)';
            observer.observe(el);
        });
    }

     
    (function initTooltips() {
        let tip = null;

        document.addEventListener('mouseenter', function (e) {
            const el = e.target.closest('[data-tooltip]');
            if (!el) return;

            tip = document.createElement('div');
            tip.className = 'bb-tooltip';
            tip.textContent = el.getAttribute('data-tooltip');
            tip.style.cssText = [
                'position:fixed', 'z-index:9999', 'background:#1e293b',
                'color:#f8fafc', 'padding:6px 12px', 'border-radius:8px',
                'font-size:12px', 'font-weight:500', 'pointer-events:none',
                'max-width:220px', 'line-height:1.4', 'box-shadow:0 4px 12px rgba(0,0,0,0.2)',
                'white-space:normal', 'transition:opacity 0.15s ease', 'opacity:0'
            ].join(';');
            document.body.appendChild(tip);

            const rect = el.getBoundingClientRect();
            tip.style.left = rect.left + 'px';
            tip.style.top  = (rect.bottom + 8) + 'px';
            requestAnimationFrame(function () { tip.style.opacity = '1'; });
        }, true);

        document.addEventListener('mouseleave', function (e) {
            if (tip) { tip.remove(); tip = null; }
        }, true);
    })();

     
    document.querySelectorAll('.filter-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const panel = document.getElementById('filterPanel') ||
                          this.closest('.card')?.querySelector('.filter-panel');
            if (panel) {
                const visible = panel.style.display === 'block';
                panel.style.display = visible ? 'none' : 'block';
                this.classList.toggle('active', !visible);
            }
        });
    });

     
    const bellBtn = document.querySelector('.topbar-icon-btn');
    if (bellBtn) {
        bellBtn.addEventListener('click', function () {
            const badge = this.querySelector('.notif-badge');
            if (badge) badge.remove();
        });
    }

     
    function animateCounter(el) {
        
        
        const raw   = el.textContent.replace(/\./g, '').replace(/,/g, '').replace(/[^0-9]/g, '');
        const final = parseInt(raw, 10);
        if (isNaN(final) || final < 1) return;

        const suffix   = el.textContent.replace(/[\d.,]/g, '').trim();
        const duration = 800;
        const start    = performance.now();

        function step(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased    = 1 - Math.pow(1 - progress, 3); 
            const current  = Math.round(final * eased);
            
            el.textContent = current.toLocaleString('id-ID') + (suffix ? suffix : '');
            if (progress < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }

    if ('IntersectionObserver' in window) {
        const kpiObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    kpiObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        document.querySelectorAll('.kpi-value').forEach(function (el) {
            kpiObserver.observe(el);
        });
    }

     
    window.addEventListener('error', function (e) {
        console.warn('[BlueBank Admin] JS error:', e.message, 'at', e.filename + ':' + e.lineno);
    });

})();
