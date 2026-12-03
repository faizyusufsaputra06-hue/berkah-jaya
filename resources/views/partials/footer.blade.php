<footer class="footer-berkah text-center py-4 mt-5">
    <div class="container">
        <h5 class="fw-bold">{{ $profil->nama_usaha }}</h5>

        <p class="mb-2">
            {{ $profil->tagline ?: 'Kebutuhan Harian Anda, Harga Bersahabat.' }}
        </p>

        <small>
            &copy; {{ date('Y') }} Berkah Jaya.
            Semua hak dilindungi.
        </small>
    </div>
</footer>
