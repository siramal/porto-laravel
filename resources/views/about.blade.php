<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="max-w-5xl mx-auto py-16 px-6">

        {{-- HERO SECTION --}}
        <div class="text-center mb-16">
            <div class="relative w-40 h-40 mx-auto">
                <img src="/img/10054.jpg" class="w-40 h-40 rounded-3xl object-cover shadow-2xl border-4 border-white">
                <div class="absolute inset-0 rounded-3xl bg-gradient-to-br from-blue-400/20 to-purple-500/20 blur-xl">
                </div>
            </div>

            <h1 class="text-5xl font-extrabold mt-6 tracking-tight">
                Sirojul Kamal
            </h1>

            <p class="text-gray-600 text-xl mt-3">
                Web Developer — Laravel Specialist
            </p>

            <div class="mt-6 flex items-center justify-center gap-4">

                <!-- Contact Me -->
                <a href="/contact"
                    class="px-6 py-3 rounded-xl font-semibold
               bg-gradient-to-r from-indigo-500 to-purple-500
               text-white shadow-md
               hover:shadow-xl hover:scale-105
               transition-all duration-300">
                    Contact Me
                </a>

                <!-- Download CV -->
                <a
                    class="px-6 py-3 rounded-xl font-semibold
               border border-gray-300 dark:border-gray-600
               bg-white/30 dark:bg-gray-700/30
               backdrop-blur-md
               shadow-sm
               hover:bg-white/50 dark:hover:bg-gray-700/50
               hover:shadow-md hover:scale-105
               transition-all duration-300 cursor-pointer">
                    Download CV
                </a>

            </div>

        </div>

        {{-- ABOUT SECTION --}}
       <div class="glass-card p-10 mb-16">
    <h2 class="section-title">Tentang Saya</h2>

    <p class="leading-relaxed text-gray-700 dark:text-gray-300 text-lg mt-3">
        Halo! Saya <b>Sirojul Kamal</b>, seorang Web Developer yang berfokus pada
        pengembangan aplikasi modern menggunakan <b>Laravel</b>.
        Saya berkomitmen membuat aplikasi yang cepat, bersih, dan mudah digunakan.
        Saya juga terbuka untuk project freelance dan kerja sama aplikasi berbasis web.
    </p>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-8">

        <!-- EMAIL -->
        <div class="info-card">
            <p class="info-title">Email</p>
            <p class="info-value">sirojulkamal13@gmail.com</p>
        </div>

        <!-- TELEPON -->
        <div class="info-card">
            <p class="info-title">No. Telepon</p>
            <p class="info-value">0896-1009-8833</p>
        </div>

        <!-- LOKASI -->
        <div class="info-card">
            <p class="info-title">Lokasi</p>
            <p class="info-value">Indonesia</p>
        </div>

        <!-- ROLE -->
        <div class="info-card">
            <p class="info-title">Role</p>
            <p class="info-value">Web Developer </p>
        </div>

    </div>
</div>


        {{-- PROJECTS --}}
        <div class="glass-card p-10 mb-16">
            <h2 class="section-title">Project Portfolio</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                @foreach ([['Apotek App', 'Sistem manajemen apotek modern'], ['Data Siswa App', 'Aplikasi pendataan siswa digital'], ['Rental Mobil App', 'Sistem peminjaman mobil profesional']] as $project)
                    <div class="project-card">
                        <h3 class="font-semibold text-lg">{{ $project[0] }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $project[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- TECH STACK --}}
        <div class="glass-card p-10 mb-16">
            <h2 class="section-title text-center">Tech Stack</h2>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-8 mt-10">

                @php
                    $stacks = [
                        ['Laravel', 'https://www.svgrepo.com/show/353985/laravel.svg'],
                        ['PHP', 'https://www.svgrepo.com/show/452088/php.svg'],
                        ['MySQL', 'https://www.svgrepo.com/show/303251/mysql-logo.svg'],
                        ['JavaScript', 'https://www.svgrepo.com/show/349419/javascript.svg'],
                        ['TailwindCSS', 'https://www.svgrepo.com/show/374118/tailwind.svg'],
                        ['Bootstrap', 'https://www.svgrepo.com/show/353498/bootstrap.svg'],
                        ['Flutter', 'https://www.svgrepo.com/show/373604/flutter.svg'],
                    ];
                @endphp

                @foreach ($stacks as $item)
                    <div class="stack-card">
                        <img src="{{ $item[1] }}" class="w-12 h-12 opacity-80 group-hover:opacity-100 transition">
                        <p class="mt-3 text-sm font-semibold">{{ $item[0] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- EXPERIENCE --}}
        <div class="glass-card p-10 mb-16">
            <h2 class="section-title">Experience</h2>

            <div class="exp-card mt-6">
                <h3 class="text-2xl font-bold">Programmer — PT. Mede Media Softika</h3>
                <p class="text-gray-500 text-sm">Magang · Jan 2025 – Jun 2025 (6 bulan)</p>

                <p class="mt-4 text-gray-700 leading-relaxed">
                    “Alhamdulillah, saya menyelesaikan PKL selama 6 bulan di PT. MEDE MEDIA SOFTIKA.
                    Saya belajar banyak tentang development workflow, kolaborasi tim, dan standar industri IT.”
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-6">
                    <img src="/images/sertifikat1.jpg" class="cert-img">
                    <img src="/images/sertifikat2.jpg" class="cert-img">
                </div>
            </div>
        </div>

        {{-- SOCIAL --}}
        <section class="social-links">
            <h2>Social Links</h2>
            <div class="icons">
                <a href="https://github.com/siramal" class="github" target="_blank">
                    <i class="fab fa-github"></i>
                </a>
                <a href="https://instagram.com/sirojulkamal" class="instagram" target="_blank">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://www.linkedin.com/in/sirojulkamal/" class="linkedin" target="_blank">
                    <i class="fab fa-linkedin"></i>
                </a>
                <a href="https://mail.google.com/mail/?view=cm&fs=1&to=sirojulkamal13@gmail.com" target="_blank"
                    class="email">
                    <i class="fas fa-envelope"></i>
                </a>

            </div>
        </section>



    </div>

</x-layout>
