<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div 
        x-data="{ show: false }" 
        x-init="setTimeout(() => show = true, 150)"
        x-transition.opacity.duration.700ms
        class="max-w-xl mx-auto mt-8"
    >

        <div 
            x-transition.duration.700ms
            class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 transform transition-all"
            :class="show ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0'"
        >

            <h3 class="text-2xl font-semibold mb-6 text-gray-800 dark:text-gray-100">
                Hubungi Kami
            </h3>

            <form id="waForm" class="space-y-6">

                <div x-data="{ focus: false }">
                    <label class="block mb-1 text-gray-700 dark:text-gray-300">Nama</label>
                    <input type="text" id="nama"
                        @focus="focus = true" 
                        @blur="focus = false"
                        class="w-full px-4 py-2 rounded-lg border dark:border-gray-700 dark:bg-gray-900 dark:text-white 
                               transition-all duration-300 focus:ring-2 focus:ring-green-500"
                        :class="focus ? 'scale-[1.02] shadow-md' : 'scale-100'"
                        required>
                </div>

                <div x-data="{ focus: false }">
                    <label class="block mb-1 text-gray-700 dark:text-gray-300">Email</label>
                    <input type="email" id="email"
                        @focus="focus = true" 
                        @blur="focus = false"
                        class="w-full px-4 py-2 rounded-lg border dark:border-gray-700 dark:bg-gray-900 dark:text-white 
                               transition-all duration-300 focus:ring-2 focus:ring-green-500"
                        :class="focus ? 'scale-[1.02] shadow-md' : 'scale-100'"
                        required>
                </div>

                <div x-data="{ focus: false }">
                    <label class="block mb-1 text-gray-700 dark:text-gray-300">Pesan</label>
                    <textarea id="pesan" rows="4"
                        @focus="focus = true" 
                        @blur="focus = false"
                        class="w-full px-4 py-2 rounded-lg border dark:border-gray-700 dark:bg-gray-900 dark:text-white 
                               transition-all duration-300 focus:ring-2 focus:ring-green-500"
                        :class="focus ? 'scale-[1.02] shadow-md' : 'scale-100'"
                        required></textarea>
                </div>

                <button type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg text-lg font-semibold 
                           transition-all duration-300 transform hover:scale-[1.03] active:scale-95 shadow-md">
                    Kirim Pesan via WhatsApp
                </button>

            </form>
        </div>
    </div>

    <script>
        document.getElementById('waForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const nama = document.getElementById('nama').value;
            const email = document.getElementById('email').value;
            const pesan = document.getElementById('pesan').value;
            const noHP = "6289610098833";

            const text = `Halo, saya *${nama}* (${email})%0A%0A${pesan}`;
            const url = `https://wa.me/${noHP}?text=${text}`;

            window.open(url, '_blank');
        });
    </script>

</x-layout>
