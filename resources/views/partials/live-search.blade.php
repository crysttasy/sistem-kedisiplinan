<script>
(function () {
    if (window.__liveFilter) return;
    window.__liveFilter = true;

    const form = document.querySelector('form.filter-bar');
    if (!form) return;

    // Tombol Terapkan/Cari tidak diperlukan lagi
    form.querySelectorAll('button[type="submit"]').forEach(function (b) { b.style.display = 'none'; });

    let timer = null;
    let controller = null;

    form.addEventListener('input', function (e) {
        if (e.target.matches('input[type="text"], input[type="search"]')) {
            clearTimeout(timer);
            timer = setTimeout(muat, 300);
        }
    });

    form.addEventListener('change', function (e) {
        if (e.target.matches('select, input[type="date"], input[type="month"]')) {
            clearTimeout(timer);
            muat();
        }
    });

    async function muat() {
        if (controller) controller.abort();
        controller = new AbortController();

        const params = new URLSearchParams(new FormData(form));
        const url = (form.getAttribute('action') || window.location.pathname) + '?' + params.toString();

        try {
            const res  = await fetch(url, { signal: controller.signal, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const html = await res.text();
            const doc  = new DOMParser().parseFromString(html, 'text/html');

            const formBaru = doc.querySelector('form.filter-bar');
            if (!formBaru) return;

            // Ganti semua isi setelah form
            while (form.nextSibling) form.parentNode.removeChild(form.nextSibling);
            let node = formBaru.nextSibling;
            while (node) {
                const next = node.nextSibling;
                form.parentNode.appendChild(document.importNode(node, true));
                node = next;
            }

            // Perbarui link di dalam form (mis. Cetak Laporan Lengkap)
            const lama = form.querySelectorAll('a');
            const baru = formBaru.querySelectorAll('a');
            lama.forEach(function (a, i) { if (baru[i]) a.setAttribute('href', baru[i].getAttribute('href')); });

            history.replaceState(null, '', url);
        } catch (e) {
            if (e.name !== 'AbortError') console.error(e);
        }
    }
})();
</script>