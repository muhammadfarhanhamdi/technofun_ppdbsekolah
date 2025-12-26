<!-- HERO SECTION -->
<section class="py-16 px-6 sm:px-8 md:px-12 md:py-24 lg:py-32">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">

        <!-- TEXT -->
        <div>
            <h1 class="text-5xl md:text-6xl font-bold text-black mb-6 leading-tight">
                Ciptakan Masa
                <p class="text-green-700">Muda yang Gemilang</span>
               <p>Bersama Sekolah Kami</p>
            </h1>

            <p class="text-lg text-gray-600 mb-8 leading-relaxed w-full md:w-4/5">
                Bergabung bersama kami hari ini dan temukan jalur karier terbaik untuk masa depan Anda.
            </p>

            @auth
                <a href="{{ route('registration.create') }}"
                   class="inline-block px-8 py-3 bg-yellow-400 text-gray-900 font-bold hover:bg-yellow-500 transition">
                    Daftar Sekarang →
                </a>
            @else
                <a href="{{ route('register') }}"
                   class="inline-block px-8 py-3 bg-yellow-400 text-gray-900 font-bold hover:bg-yellow-500 transition">
                    Buat Akun →
                </a>
            @endauth
            <a href="/about"
               class="inline-block px-8 py-3 bg-transparent border ml-3 border-yellow-500 text-black border-2 font-bold hover:bg-yellow-500 hover:text-gray-900 transition">
                Pelajari Lebih Lanjut →
            </a>

            <!-- STATS -->
            <div class="flex gap-12 mt-16">
                <div>
                    <p class="text-4xl md:text-5xl font-bold  mb-2">500+</p>
                    <p class="text-gray-600 text-sm md:text-base">Siswa Sekolah</p>
                </div>
                <div>
                    <p class="text-4xl md:text-5xl font-bold  mb-2">50+</p>
                    <p class="text-gray-600 text-sm md:text-base">Guru Sekolah</p>
                </div>
                <div>
                    <p class="text-4xl md:text-5xl font-bold  mb-2">95%</p>
                    <p class="text-gray-600 text-sm md:text-base">Tingkat Kepuasan</p>
                </div>
            </div>
        </div>

        <!-- IMAGE -->
        <div class="relative h-full min-h-96">

            <!-- DECORATION -->
            {{-- <div class="absolute -top-12 -right-12 w-48 h-48 bg-teal-500 rounded-full opacity-80 z-0"></div>
            <div class="absolute -bottom-8 -left-8 w-40 h-40 bg-yellow-400 rounded-full opacity-80 z-0"></div> --}}

            <!-- IMAGE WRAPPER -->
            <div class="relative z-10 rounded-3xl  overflow-hidden shadow-lg">
                <img
                    src="{{ asset('images/sekolah.jpg') }}"
                    alt="Sistem Manajemen Sekolah"
                    class="w-full h-full object-cover"
                >
            </div>
        </div>

    </div>
</section>
