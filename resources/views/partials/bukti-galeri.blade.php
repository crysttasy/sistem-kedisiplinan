{{-- Galeri foto bukti. Kebutuhan: $laporan->bukti sudah dimuat. Klik gambar untuk memperbesar. --}}
@if ($laporan->bukti->isEmpty())
    <p class="bukti-kosong"><x-ikon name="image" :size="18" /> Tidak ada bukti dilampirkan.</p>
@else
    <div class="bukti-galeri">
        @foreach ($laporan->bukti as $b)
            <a href="{{ route('laporan.bukti', $b) }}" class="bukti-item" data-bukti-buka
               title="{{ $b->nama_file }}">
                <img src="{{ route('laporan.bukti', $b) }}" alt="Bukti {{ $loop->iteration }}" loading="lazy"
                     onerror="this.closest('.bukti-item').classList.add('bukti-rusak'); this.remove();">
                <span class="bukti-nomor">{{ $loop->iteration }}</span>
            </a>
        @endforeach
    </div>

    <div class="bukti-lightbox" id="buktiLightbox" hidden>
        <button type="button" class="bukti-lightbox-tutup" aria-label="Tutup">&times;</button>
        <img src="" alt="Bukti diperbesar">
    </div>

    <script>
    (function () {
        var box = document.getElementById('buktiLightbox');
        if (!box) return;
        var img = box.querySelector('img');
        function tutup() { box.hidden = true; img.src = ''; document.body.style.overflow = ''; }
        document.querySelectorAll('[data-bukti-buka]').forEach(function (a) {
            a.addEventListener('click', function (e) {
                if (a.classList.contains('bukti-rusak')) return;
                e.preventDefault();
                img.src = a.getAttribute('href');
                box.hidden = false;
                document.body.style.overflow = 'hidden';
            });
        });
        box.addEventListener('click', function (e) { if (e.target !== img) tutup(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !box.hidden) tutup(); });
    })();
    </script>
@endif
