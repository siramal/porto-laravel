 <!-- Navbar -->
 <nav x-data="{
     darkMode: localStorage.getItem('dark') === 'true',
     toggleDark() {
         this.darkMode = !this.darkMode;
         localStorage.setItem('dark', this.darkMode);
         document.documentElement.classList.toggle('dark', this.darkMode);
     }
 }" x-init="document.documentElement.classList.toggle('dark', darkMode)" class="bg-white dark:bg-gray-900 shadow">
     <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
         <div class="flex h-16 items-center justify-between">

             <!-- Logo + Menu -->
             <div class="flex items-center">
                 <div class="shrink-0">
                     <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500"
                         alt="Logo" class="h-8 w-8" />
                 </div>

                 <div class="hidden md:block">
                     <div class="ml-10 flex items-baseline space-x-4">
                         <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
                         <x-nav-link href="/posts" :active="request()->is('posts')">Blog</x-nav-link>
                         <x-nav-link href="/about" :active="request()->is('about')">About</x-nav-link>
                         <x-nav-link href="/contact" :active="request()->is('contact')">Contact</x-nav-link>
                     </div>
                 </div>
             </div>

             <!-- Right Section -->
             <div class="hidden md:flex items-center space-x-4">

                 <!-- 🌙 Dark mode toggle -->
                 <button @click="toggleDark()"
                     class="p-2 rounded-full bg-gray-200 dark:bg-gray-700 
           hover:scale-110 transition-all duration-300">
                     <i x-show="!darkMode" x-transition.opacity.duration.200 class="fa-solid fa-moon text-gray-900"></i>
                     <i x-show="darkMode" x-transition.opacity.duration.200 class="fa-solid fa-sun text-yellow-300"></i>
                 </button>

                 <!-- Profile -->
                 <div class="relative">
                     <button @click="profileOpen = !profileOpen"
                         class="flex items-center rounded-full focus:outline-none">
                         <img class="h-8 w-8 rounded-full hover:ring-2 hover:ring-indigo-500 transition"
                             src="{{ url('img/10054.jpg') }}" alt="">
                     </button>

                     <!-- Dropdown -->
                     <div x-show="profileOpen" @click.away="profileOpen = false" x-transition
                         class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md 
                               bg-white dark:bg-gray-800 py-1 shadow-lg ring-1 ring-black ring-opacity-5"
                         style="display: none;">
                         <a
                             class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">Profile</a>
                         <a
                             class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">Settings</a>
                         <a
                             class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">Logout</a>
                     </div>
                 </div>

             </div>

             <!-- Mobile Menu Button -->
             <div class="flex md:hidden">
                 <button @click="mobileOpen = !mobileOpen"
                     class="p-2 rounded-md text-gray-600 dark:text-gray-200 hover:bg-gray-200/50 dark:hover:bg-gray-700/50">
                     <i x-show="!mobileOpen" class="fa-solid fa-bars text-xl"></i>
                     <i x-show="mobileOpen" class="fa-solid fa-xmark text-xl"></i>
                 </button>
             </div>
         </div>
     </div>

     <!-- Mobile Menu -->
     <div x-show="mobileOpen" x-transition class="md:hidden dark:bg-gray-900">
         <div class="space-y-1 px-2 pt-2 pb-3">
             <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
             <x-nav-link href="/posts" :active="request()->is('posts')">Blog</x-nav-link>
             <x-nav-link href="/about" :active="request()->is('about')">About</x-nav-link>
             <x-nav-link href="/contact" :active="request()->is('contact')">Contact</x-nav-link>
         </div>

         <!-- Profile mobile -->
         <div class="border-t border-gray-300 dark:border-gray-700 pt-4 pb-3">
             <div class="flex items-center px-5">
                 <img class="h-10 w-10 rounded-full" src="{{ url('img/10054.jpg') }}" alt="">
                 <div class="ml-3">
                     <div class="text-base font-medium text-gray-900 dark:text-white">User</div>
                     <div class="text-sm text-gray-600 dark:text-gray-300">email@example.com</div>
                 </div>

                 <!-- Dark Mode in mobile -->
                 <button @click="toggleDark()" class="ml-auto p-2 rounded-full bg-gray-200 dark:bg-gray-700">
                     <i x-show="!darkMode" class="fa-solid fa-moon text-gray-800 text-lg"></i>
                     <i x-show="darkMode" class="fa-solid fa-sun text-yellow-300 text-lg"></i>
                 </button>
             </div>
         </div>
     </div>
 </nav>
