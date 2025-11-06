@include('layouts.header')
<section class="min-h-screen bg-gray-50 flex items-center justify-center py-12">
    <div class="max-w-3xl w-full bg-white rounded-xl shadow-lg p-8 flex flex-col md:flex-row items-center gap-8">
        <div class="shrink-0">
            <img src="{{ asset('img/PP2.jpg') }}" alt="" class="h-36 w-36 rounded-full object-cover">
        </div>
        <div class="flex-1">
            <h1 class="text-3xl font-extrabold text-gray-900">Halo, saya I Kadek Dwika Wira Ardana </h1>
            <p class="mt-1 text-sm text-gray-500">Frontend Developer • UI enthusiast</p>
            <p class="mt-4 text-gray-700 leading-relaxed">
                Saya seorang pengembang yang menyukai antarmuka bersih dan pengalaman pengguna yang intuitif.
                Saat ini fokus pada pembangunan aplikasi web modern menggunakan Laravel, Tailwind CSS, dan JavaScript.
            </p>

            <div class="mt-4 flex flex-wrap gap-2">
                <span class="text-xs bg-gray-100 text-gray-800 px-3 py-1 rounded-full">Laravel</span>
                <span class="text-xs bg-gray-100 text-gray-800 px-3 py-1 rounded-full">Tailwind CSS</span>
                <span class="text-xs bg-gray-100 text-gray-800 px-3 py-1 rounded-full">JavaScript</span>
                <span class="text-xs bg-gray-100 text-gray-800 px-3 py-1 rounded-full">PHP</span>
            </div>

            <div class="mt-6 flex items-center gap-4">
                <a href="mailto:nyenkadendwika@gmail.com"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 12l-4-3-4 3m0 6h8a2 2 0 002-2V6a2 2 0 00-2-2H8a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Email
                </a>

                <a href="https://github.com/canccripiscium" target="_blank" rel="noopener"
                    class="text-gray-500 hover:text-gray-700" aria-label="GitHub">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M12 .5C5.73.5.5 5.73.5 12c0 5.08 3.29 9.39 7.86 10.91.57.1.78-.25.78-.56 0-.28-.01-1.02-.02-2-3.2.7-3.88-1.38-3.88-1.38-.52-1.32-1.27-1.67-1.27-1.67-1.04-.71.08-.7.08-.7 1.15.08 1.75 1.19 1.75 1.19 1.02 1.75 2.68 1.25 3.33.96.1-.75.4-1.25.73-1.54-2.56-.29-5.26-1.28-5.26-5.71 0-1.26.45-2.28 1.19-3.09-.12-.29-.52-1.45.11-3.02 0 0 .97-.31 3.18 1.18a11.05 11.05 0 012.9-.39c.98.01 1.97.13 2.9.39 2.2-1.5 3.17-1.18 3.17-1.18.64 1.57.24 2.73.12 3.02.74.81 1.19 1.83 1.19 3.09 0 4.44-2.71 5.42-5.29 5.7.41.35.78 1.03.78 2.08 0 1.5-.01 2.71-.01 3.08 0 .31.21.67.79.56A10.51 10.51 0 0023.5 12C23.5 5.73 18.27.5 12 .5z" />
                    </svg>
                </a>

                <a href="https://instagram.com/dwikaawiraardana_" target="_blank" rel="noopener"
                    class="text-pink-500 hover:text-pink-700" aria-label="Instagram">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm5 3.5A5.5 5.5 0 1017.5 11 5.51 5.51 0 0012 5.5zM18.5 6a1 1 0 11-1-1 1 1 0 011 1zM12 8.5A3.5 3.5 0 1115.5 12 3.5 3.5 0 0112 8.5z" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>
@include('layouts.footer')
