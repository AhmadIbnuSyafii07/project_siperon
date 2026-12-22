(() => {
    const root = document.querySelector('[data-kebijakan-app]');
    if (!root) return;

    const form = document.getElementById('kbjForm');
    const resetBtn = root.querySelector('[data-kbj-reset]');
    const toastWrap = document.getElementById('kbjToastWrap');

    const simPokok = document.getElementById('kbjSimPokok');
    const simTenor = document.getElementById('kbjSimTenor');
    const simBunga = document.getElementById('kbjSimBunga');
    const simTotal = document.getElementById('kbjSimTotal');
    const simPotongan = document.getElementById('kbjSimPotongan');

    const fmt = (n) => 'Rp' + Math.round(Number(n || 0)).toLocaleString('id-ID');

    const toast = (msg) => {
        if (!toastWrap) return;
        const el = document.createElement('div');
        el.className = 'kbj-toast';
        el.textContent = msg;
        toastWrap.appendChild(el);
        setTimeout(() => el.remove(), 3000);
    };

    const defaults = {
        bunga_flat: form?.elements.bunga_flat?.value || '2',
        plafon_maks: form?.elements.plafon_maks?.value || '10000000',
        tenor_maks: form?.elements.tenor_maks?.value || '6',
        potongan_maks: form?.elements.potongan_maks?.value || '30',
        denda_persen: form?.elements.denda_persen?.value || '1',
    };

    const hitungSimulasi = () => {
        if (!form) return;
        const bunga = Number(form.elements.bunga_flat.value || 0) / 100;
        const plafon = Number(form.elements.plafon_maks.value || 0);
        const tenor = Math.max(1, Number(form.elements.tenor_maks.value || 1));
        const potong = Number(form.elements.potongan_maks.value || 0) / 100;

        const contohPokok = Math.min(plafon || 3000000, 3000000);
        const totalBunga = contohPokok * bunga * tenor;
        const totalBayar = contohPokok + totalBunga;
        const cicilanBulan = totalBayar / tenor;
        const batasPotonganPanen = 10000000 * potong;

        if (simPokok) simPokok.textContent = fmt(contohPokok);
        if (simTenor) simTenor.textContent = `${tenor} bulan`;
        if (simBunga) simBunga.textContent = fmt(totalBunga);
        if (simTotal) simTotal.textContent = `${fmt(totalBayar)} (${fmt(cicilanBulan)}/bln)`;
        if (simPotongan) simPotongan.textContent = `${fmt(batasPotonganPanen)} (dari panen Rp10jt)`;
    };

    form?.addEventListener('input', hitungSimulasi);
    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        hitungSimulasi();
        toast('Kebijakan pinjaman diperbarui (simulasi UI aktif).');
    });

    resetBtn?.addEventListener('click', () => {
        if (!form) return;
        Object.entries(defaults).forEach(([k, v]) => {
            if (form.elements[k]) form.elements[k].value = v;
        });
        hitungSimulasi();
        toast('Nilai kebijakan dikembalikan ke awal.');
    });

    hitungSimulasi();
})();