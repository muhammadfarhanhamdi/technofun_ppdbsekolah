<!-- NEWS & EVENTS SECTION -->
<section class="py-12 md:py-20">
    <div class="text-center mb-12">
        <span class="text-green-600 font-semibold text-sm uppercase tracking-wide">Berita & Kegiatan</span>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2 mb-4">
            Update Terbaru
        </h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Ikuti berita dan kegiatan terbaru dari sekolah kami
        </p>
    </div>

    @if($latestNews->count() > 0)
        @if($latestNews->count() > 3)
        <div id="news-slider" class="relative">
            <div class="flex flex-nowrap overflow-x-auto gap-4 pb-4 md:gap-8 md:pb-0" style="scroll-snap-type: x mandatory;">
                @foreach($latestNews as $article)
                    <!-- News Card from Database -->
                    <div class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition group flex-shrink-0 w-80 md:basis-1/3 md:flex-shrink-0" style="scroll-snap-align: start;">
                        <div class="relative overflow-hidden h-48 bg-gradient-to-br from-blue-400 to-blue-600">
                            @if($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-400 to-gray-600 text-white text-3xl font-bold">
                                    📰
                                </div>
                            @endif
                            <div class="absolute top-4 left-4">
                                <span class="bg-green-600 text-white px-3 py-1 rounded-full text-xs font-semibold">Berita</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-3">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                                {{ $article->published_date->format('d M Y') }}
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-green-600 transition">
                                {{ $article->title }}
                            </h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                {{ $article->excerpt }}
                            </p>
                            <a href="/news/{{ $article->slug }}" class="text-green-600 font-semibold text-sm hover:text-green-700 inline-flex items-center">
                                Baca Selengkapnya
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            <!-- Slider Controls (Desktop only) -->
            <button type="button" class="hidden md:flex items-center justify-center absolute -left-3 top-1/2 -translate-y-1/2 bg-white border border-gray-200 shadow rounded-full w-10 h-10 hover:bg-gray-50" aria-label="Sebelumnya" data-slider-prev="#news-slider">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-gray-700"><path d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            </button>
            <button type="button" class="hidden md:flex items-center justify-center absolute -right-3 top-1/2 -translate-y-1/2 bg-white border border-gray-200 shadow rounded-full w-10 h-10 hover:bg-gray-50" aria-label="Berikutnya" data-slider-next="#news-slider">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-gray-700"><path d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            </button>
        </div>
        <script>
            (function(){
                const root = document.getElementById('news-slider');
                if(!root) return;
                const scroller = root.querySelector('div.flex');
                const prevBtn = root.querySelector('[data-slider-prev]');
                const nextBtn = root.querySelector('[data-slider-next]');
                function scrollByPage(dir){
                    if(!scroller) return;
                    const amount = scroller.clientWidth;
                    scroller.scrollBy({ left: dir * amount, behavior: 'smooth' });
                }
                prevBtn && prevBtn.addEventListener('click', () => scrollByPage(-1));
                nextBtn && nextBtn.addEventListener('click', () => scrollByPage(1));
            })();
        </script>
        @else
        <div class="flex flex-nowrap overflow-x-auto gap-4 pb-4 md:grid md:grid-cols-3 md:gap-8 md:overflow-visible md:pb-0" style="scroll-snap-type: x mandatory;">
            @foreach($latestNews as $article)
                <!-- News Card from Database -->
                <div class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition group flex-shrink-0 w-80 md:w-full md:flex-shrink" style="scroll-snap-align: start;">
                    <div class="relative overflow-hidden h-48 bg-gradient-to-br from-blue-400 to-blue-600">
                        @if($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-400 to-gray-600 text-white text-3xl font-bold">
                                📰
                            </div>
                        @endif
                        <div class="absolute top-4 left-4">
                            <span class="bg-green-600 text-white px-3 py-1 rounded-full text-xs font-semibold">Berita</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                            {{ $article->published_date->format('d M Y') }}
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-green-600 transition">
                            {{ $article->title }}
                        </h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                            {{ $article->excerpt }}
                        </p>
                        <a href="/news/{{ $article->slug }}" class="text-green-600 font-semibold text-sm hover:text-green-700 inline-flex items-center">
                            Baca Selengkapnya
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        @endif

    <!-- View All Button -->
    <div class="text-center mt-12">
        <a href="/news" class="inline-block px-8 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition">
            Lihat Semua Berita →
        </a>
    </div>
    @else
    <div class="text-center py-12">
        <p class="text-gray-500 text-lg">Belum ada berita yang ditampilkan.</p>
        <p class="text-gray-400 text-sm mt-2">Admin dapat menambahkan berita melalui panel admin.</p>
    </div>
    @endif
