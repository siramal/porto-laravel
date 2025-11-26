<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <!-- Hero Section -->
    <section class="py-14">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white transition">
                Selamat Datang di Website Saya!
            </h1>

            <p class="mt-4 text-gray-600 dark:text-gray-300 transition max-w-2xl mx-auto">
                Ini adalah halaman home modern dengan design minimalis dan mendukung mode gelap.
                Dibangun menggunakan Laravel, Blade Components, AlpineJS, dan TailwindCSS.
            </p>

            <div class="mt-8 flex justify-center gap-4">

                <!-- BLOG -->
                <a href="/posts"
                    class="group relative px-6 py-3 rounded-xl font-semibold 
              text-white bg-indigo-600 overflow-hidden
              shadow-md hover:shadow-xl hover:bg-indigo-700
              transform hover:scale-[1.04] transition-all duration-300">

                    <span class="relative z-10">Blog</span>

                    <!-- spotlight -->
                    <span
                        class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 
                     rounded-xl blur-xl transition duration-300"></span>
                </a>

                <!-- ABOUT -->
                <a href="/about"
                    class="group relative px-6 py-3 rounded-xl font-semibold 
              text-gray-900 dark:text-white 
              bg-gray-200 dark:bg-gray-700 overflow-hidden
              shadow-md hover:shadow-xl hover:bg-gray-300 dark:hover:bg-gray-600
              transform hover:scale-[1.04] transition-all duration-300">

                    <span class="relative z-10">About</span>

                    <!-- spotlight -->
                    <span
                        class="absolute inset-0 bg-white/30 dark:bg-white/10 opacity-0 
                     group-hover:opacity-100 rounded-xl blur-xl 
                     transition duration-300"></span>
                </a>

            </div>

        </div>
    </section>
    <!-- Fitur Section -->
    <section class="py-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto">

            <!-- Card 1 -->
            <div
                class="p-6 rounded-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm transition">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Blog</h3>
                <p class="mt-2 text-gray-600 dark:text-gray-300">
                    Berisi kumpulan artikel yang saya tulis tentang teknologi, pemrograman, dan lainnya.
                </p>
                <a href="/posts" class="mt-4 inline-block text-indigo-600 dark:text-indigo-300 hover:underline">
                    Lihat semua →
                </a>
            </div>

            <!-- Card 2 -->
            <div
                class="p-6 rounded-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm transition">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Tentang Saya</h3>
                <p class="mt-2 text-gray-600 dark:text-gray-300">
                    Kenali lebih jauh tentang siapa saya, apa yang saya kerjakan, dan skill yang saya miliki.
                </p>
                <a href="/about" class="mt-4 inline-block text-indigo-600 dark:text-indigo-300 hover:underline">
                    Baca selengkapnya →
                </a>
            </div>

            <!-- Card 3 -->
            <div
                class="p-6 rounded-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm transition">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Kontak</h3>
                <p class="mt-2 text-gray-600 dark:text-gray-300">
                    Ingin bekerjasama atau berdiskusi? Silakan hubungi saya melalui halaman kontak.
                </p>
                <a href="/contact" class="mt-4 inline-block text-indigo-600 dark:text-indigo-300 hover:underline">
                    Hubungi saya →
                </a>
            </div>

        </div>
    </section>
</x-layout>
