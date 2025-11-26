<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Tailwind -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">

    <title>{{ $title ?? 'Halaman' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full">

    <!-- WRAPPER GLOBAL → Dark mode aktif untuk semua page -->
    <div 
        x-data="{
            darkMode: localStorage.getItem('darkMode') === 'true',
            profileOpen: false,
            mobileOpen: false,
            toggleDark() {
                this.darkMode = !this.darkMode
                localStorage.setItem('darkMode', this.darkMode)
            }
        }"

        x-bind:class="darkMode ? 'dark' : ''"

        class="min-h-full bg-gray-100 dark:bg-gray-900 dark:text-gray-100 transition-colors duration-300"
    >
        <!-- NAVBAR -->
        <x-navbar></x-navbar>

        <!-- HEADER -->
        <x-header>{{ $title }}</x-header>

        <!-- CONTENT -->
        <main>
            <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
                {{ $slot }}
            </div>
        </main>

    </div>
</body>

</html>
