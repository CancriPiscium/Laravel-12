<footer class="bg-slate-900 text-slate-200">
    <div
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-sm text-center sm:text-left">
            &copy; {{ date('Y') }} BelajarLaravel — Semua hak cipta dilindungi Ida Sang Hyang Widhi.
        </p>

        <nav class="flex items-center space-x-4">
            <a href="#" class="text-sm hover:text-white transition-colors">Tentang</a>
            <a href="#" class="text-sm hover:text-white transition-colors">Kontak</a>
            <a href="#" class="text-sm hover:text-white transition-colors">Privasi</a>
        </nav>
    </div>
</footer>

</body>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const link = document.querySelector('a[href="#portfolio"]');

        link.addEventListener('click', (e) => {
            e.preventDefault(); // supaya tidak langsung lompat
            document.querySelector('#portfolio').scrollIntoView({
                behavior: 'smooth', // efek halus
                block: 'start' // posisi tujuan di atas layar
            });
        });
    });
</script>


</html>
