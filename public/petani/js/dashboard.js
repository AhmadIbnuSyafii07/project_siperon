(() => {
    const fmtIdr = (n) => 'Rp' + Math.round(n).toLocaleString('id-ID');

    // Dropdown navigasi atas + drawer mobile
    const dds = Array.from(document.querySelectorAll('[data-pt-dd]'));
    dds.forEach((dd) => {
        const btn = dd.querySelector('[data-pt-dd-btn]');
        btn?.addEventListener('click', (e) => {
            e.stopPropagation();
            const open = !dd.classList.contains('is-open');
            dds.forEach((other) => {
                other.classList.remove('is-open');
                other.querySelector('[data-pt-dd-btn]')?.setAttribute('aria-expanded', 'false');
            });
            dd.classList.toggle('is-open', open);
            btn.setAttribute('aria-expanded', String(open));
        });
    });

    document.addEventListener('click', () => {
        dds.forEach((dd) => {
            dd.classList.remove('is-open');
            dd.querySelector('[data-pt-dd-btn]')?.setAttribute('aria-expanded', 'false');
        });
    });

    const navToggle = document.querySelector('[data-pt-nav-toggle]');
    const nav = document.querySelector('[data-pt-nav]');
    navToggle?.addEventListener('click', () => {
        const open = nav?.classList.toggle('is-open');
        navToggle.setAttribute('aria-expanded', String(Boolean(open)));
    });

    document.querySelector('[data-dismiss-banner]')?.addEventListener('click', (e) => {
        e.currentTarget.closest('.pt-toast-banner')?.remove();
    });

    // Estimasi hasil panen interaktif
    const hero = document.querySelector('.pt-hero-price');
    const range = document.getElementById('ptEstimasiKg');
    const kgLabel = document.getElementById('ptEstimasiKgLabel');
    const outLabel = document.getElementById('ptEstimasiHasil');

    if (hero && range && kgLabel && outLabel) {
        const hargaKg = Number(hero.dataset.hargaKg || 2500);
        const potongPct = Number(hero.dataset.potonganPct || 0) / 100;
        const updateSim = () => {
            const kg = Number(range.value || 0);
            const bersih = kg * hargaKg * (1 - potongPct);
            kgLabel.textContent = `${kg.toLocaleString('id-ID')} kg`;
            outLabel.textContent = fmtIdr(bersih);
        };
        range.addEventListener('input', updateSim);
        updateSim();
    }

    // Grafik tren harga TBS (SVG + hover label)
    const rawData = document.getElementById('ptTrendData')?.textContent;
    const areaPath = document.getElementById('ptAreaPath');
    const linePath = document.getElementById('ptLinePath');
    const dotsGroup = document.getElementById('ptChartDots');
    const hoverLabel = document.getElementById('ptChartHoverLabel');

    if (rawData && areaPath && linePath && dotsGroup) {
        const points = JSON.parse(rawData);
        if (Array.isArray(points) && points.length > 1) {
            const vals = points.map((p) => Number(p.harga));
            const min = Math.min(...vals) - 30;
            const max = Math.max(...vals) + 30;
            const w = 560;
            const h = 175;
            const padX = 24;
            const padY = 20;

            const coords = points.map((p, i) => {
                const x = padX + (i / (points.length - 1)) * (w - padX * 2);
                const y = h - padY - ((Number(p.harga) - min) / (max - min || 1)) * (h - padY * 2);
                return { x, y, label: p.label, harga: Number(p.harga) };
            });

            const lineD = coords.map((c, i) => `${i === 0 ? 'M' : 'L'} ${c.x.toFixed(1)} ${c.y.toFixed(1)}`).join(' ');
            const areaD = `${lineD} L ${coords.at(-1).x.toFixed(1)} ${h} L ${coords[0].x.toFixed(1)} ${h} Z`;

            linePath.setAttribute('d', lineD);
            areaPath.setAttribute('d', areaD);

            coords.forEach((c, i) => {
                const circle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                circle.setAttribute('cx', c.x.toFixed(1));
                circle.setAttribute('cy', c.y.toFixed(1));
                circle.setAttribute('r', i === coords.length - 1 ? '6' : '4');
                circle.setAttribute('fill', i === coords.length - 1 ? '#EADCC8' : '#E47536');
                circle.style.cursor = 'pointer';
                circle.addEventListener('mouseenter', () => {
                    if (hoverLabel) hoverLabel.textContent = `${c.label}: ${fmtIdr(c.harga)}/kg`;
                });
                dotsGroup.appendChild(circle);
            });
        }
    }
})();