@include('layouts.header')

<main class="grow container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white shadow rounded-lg p-6">
        <h1 class="text-2xl font-semibold mb-4">Kontak Kami</h1>
        <p class="text-sm text-gray-600 mb-6">Silakan isi form di bawah untuk menghubungi kami.</p>

        <div class="space-y-4">
            <div>
            <label class="block text-sm font-medium text-gray-700">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}"
                class="mt-1 block w-full h-10 rounded-md border border-gray-300 bg-white text-gray-700 pl-4 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Nama lengkap">
            </div>

            <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                class="mt-1 block w-full h-10 rounded-md border border-gray-300 bg-white text-gray-700 pl-4 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="email@contoh.com">
            </div>

            <div>
            <label class="block text-sm font-medium text-gray-700">Pesan</label>
            <textarea name="message" rows="6"
                class="mt-1 block w-full rounded-md border border-gray-300 bg-white text-gray-700 pl-4 pt-2 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Tulis pesan Anda...">{{ old('message') }}</textarea>
            </div>
        </div>
    </div>
</main>
@include('layouts.footer')
