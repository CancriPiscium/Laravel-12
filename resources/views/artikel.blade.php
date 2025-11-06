@include('layouts.header')

<section class="bg-sky-50 py-8">
    <div class="container mx-auto px-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-sky-700">Artikel Terbaru</h1>
                <p class="text-gray-600 mt-2">Kumpulan tulisan singkat seputar teknologi, karir, dan edukasi. Pilih topik atau cari artikel yang Anda butuhkan.</p>
            </div>
            <form action="" method="GET" class="flex items-center gap-2">
                <input type="search" name="q" placeholder="Cari artikel..." class="border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-300" />
                <button type="submit" class="bg-sky-600 text-white px-4 py-2 rounded-lg hover:bg-sky-700">Cari</button>
            </form>
        </div>
        <div class="mt-4 flex gap-2 flex-wrap">
            <a href="#" class="text-sm bg-white border border-sky-200 text-sky-700 px-3 py-1 rounded-full">Semua</a>
            <a href="#" class="text-sm bg-white border border-sky-200 text-sky-700 px-3 py-1 rounded-full">Teknologi</a>
            <a href="#" class="text-sm bg-white border border-sky-200 text-sky-700 px-3 py-1 rounded-full">Karir</a>
            <a href="#" class="text-sm bg-white border border-sky-200 text-sky-700 px-3 py-1 rounded-full">Pendidikan</a>
        </div>
    </div>
</section>

<main class="container mx-auto px-6 py-10 space-y-10">
    <!-- Artikel 1 -->
    <article class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/3">
                <img src="{{ asset('img/teknologi.jpg') }}" alt="Teknologi"
                    class="w-full h-48 md:h-full object-cover">
            </div>
            <div class="p-6 md:w-2/3">
                <h2 class="text-2xl font-semibold text-sky-700 mb-2">Inovasi Teknologi untuk Pendidikan Modern</h2>
                <div class="text-sm text-gray-500 mb-4">oleh Admin • 6 November 2025</div>
                <p class="text-gray-700 mb-4">
                    Perkembangan teknologi membuka banyak peluang untuk meningkatkan kualitas pembelajaran.
                    Aplikasi pembelajaran daring, platform kolaborasi, dan alat penilaian berbasis data membantu
                    guru
                    dan siswa mencapai hasil yang lebih baik. Integrasi AR/VR juga mulai menghadirkan pengalaman
                    interaktif yang memperkaya materi pelajaran.
                </p>
                <p class="text-gray-700 mb-4">
                    Penting untuk merancang konten yang inklusif dan mudah diakses agar semua siswa dapat
                    memanfaatkan
                    teknologi ini secara maksimal. Selain itu, pelatihan bagi tenaga pendidik menjadi kunci sukses
                    implementasi.
                </p>
                <div class="flex items-center gap-3">
                    <a href="#"
                        class="inline-block bg-sky-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-sky-700">Baca
                        Selengkapnya</a>
                    <span class="text-sm text-gray-500">5 menit baca</span>
                </div>
            </div>
        </div>
    </article>

    <!-- Artikel 2 -->
    <article class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="md:flex flex-row-reverse">
            <div class="md:w-1/3">
                <img src="{{ asset('img/karir.jpg') }}" alt="Karir"
                    class="w-full h-48 md:h-full object-cover">
            </div>
            <div class="p-6 md:w-2/3">
                <h2 class="text-2xl font-semibold text-sky-700 mb-2">Membangun Karir di Era Digital</h2>
                <div class="text-sm text-gray-500 mb-4">oleh Redaksi • 6 November 2025</div>
                <p class="text-gray-700 mb-4">
                    Era digital menuntut keterampilan baru: literasi data, pemahaman alat kolaborasi, dan kemampuan
                    adaptasi. Profesional yang sukses menggabungkan keahlian teknis dengan soft skills seperti
                    komunikasi dan pemecahan masalah.
                </p>
                <p class="text-gray-700 mb-4">
                    Untuk mempercepat perkembangan karir, buat portofolio yang kuat, ikuti kursus relevan, dan aktif
                    berjejaring. Fleksibilitas kerja hybrid atau remote juga membuka peluang global bagi pekerja
                    berbakat.
                </p>
                <div class="flex items-center gap-3">
                    <a href="#"
                        class="inline-block bg-sky-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-sky-700">Baca
                        Selengkapnya</a>
                    <span class="text-sm text-gray-500">4 menit baca</span>
                </div>
            </div>
        </div>
    </article>
</main>
@include('layouts.footer')