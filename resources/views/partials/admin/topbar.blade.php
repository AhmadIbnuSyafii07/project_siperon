<header class="admin-topbar">
    <input type="search" class="admin-search" placeholder="Cari petani, transaksi, pinjam" data-admin-search>
    <div style="display:flex;align-items:center;gap:12px;">
        <button type="button" class="btn">Notifikasi (3)</button>
        <span class="admin-brand-badge">{{ strtoupper(substr(auth()->user()->name ?? 'R', 0, 1)) }}</span>
    </div>
</header>