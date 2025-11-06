@include('layouts.header')

<section id="home" class="min-h-screen flex items-center">
    <div class="container mx-auto px-6 py-16 flex flex-col md:flex-row items-center gap-10">
        <img src="{{ asset('img/PP2.jpg') }}" alt="Profile Photo" class="w-40 h-40 md:w-56 md:h-56 rounded-full object-cover shadow-lg border-4 border-white">
        <div class="text-center md:text-left">
            <h1 class="text-4xl md:text-6xl font-extrabold text-slate-900">Welcome to My Portfolio</h1>
            <p class="mt-4 text-lg text-gray-600">Web Developer & Gamer</p>
            <div class="mt-6 flex justify-center md:justify-start gap-4">
                <a href="#portfolio" class="px-5 py-2 bg-sky-600 text-white rounded-lg shadow hover:bg-sky-700">See Projects</a>
                <a href="/contact" class="px-5 py-2 border border-sky-600 text-sky-600 rounded-lg hover:bg-sky-50">Contact Me</a>
            </div>
        </div>
    </div>
</section>

<section id="about" class="portfolio-section bg-gray-50">
    <div class="container mx-auto px-6 py-12">
        <h2 class="text-2xl font-semibold text-slate-900">About Me</h2>
        <p class="mt-4 text-gray-600 leading-relaxed max-w-3xl">
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Facere perferendis amet maiores et temporibus
            nulla,
            voluptas suscipit consequatur provident voluptates cupiditate voluptate ad dolorum omnis voluptatem dolorem
            nostrum soluta, repellat accusamus? Aspernatur minus possimus tenetur quae perferendis quas unde itaque,
            quibusdam incidunt nam commodi expedita. Magnam, beatae corrupti. Perferendis, suscipit?
        </p>
    </div>
</section>

<section id="portfolio" class="portfolio-section">
    <div class="container mx-auto px-6 py-12">
        <h2 class="text-2xl font-semibold text-slate-900 mb-6">My Projects</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <article class="project bg-white rounded-lg shadow-sm overflow-hidden">
                <img src="{{ asset('img/1.png') }}" alt="Project 1" class="w-full h-64 md:h-80 lg:h-96 object-cover">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-slate-900">Project 1</h3>
                    <p class="mt-2 text-gray-600 text-sm">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Labore fuga suscipit maxime amet
                        voluptate
                        incidunt hic deserunt, praesentium voluptatem nulla et enim nisi modi harum.
                    </p>
                </div>
            </article>

            <article class="project bg-white rounded-lg shadow-sm overflow-hidden">
                <img src="{{ asset('img/2.png') }}" alt="Project 2" class="w-full h-64 md:h-80 lg:h-96 object-cover">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-slate-900">Project 2</h3>
                    <p class="mt-2 text-gray-600 text-sm">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Vel esse officia recusandae ipsum
                        placeat
                        ullam quibusdam consequatur quasi voluptates sit enim nulla.
                    </p>
                </div>
            </article>
        </div>
    </div>
</section>
@include('layouts.footer')
