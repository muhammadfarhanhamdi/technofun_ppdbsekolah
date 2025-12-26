<!-- TESTIMONIALS SECTION -->
<section class="py-12 md:py-20 from-blue-50 to-green-50">
    <div class="text-center mb-12">
        <span class="text-green-600 font-semibold text-sm uppercase tracking-wide">Testimonial</span>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2 mb-4">
            Kata Mereka Tentang Kami
        </h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Dengarkan pengalaman orang tua dan siswa yang telah bergabung bersama kami
        </p>
    </div>

    @if($testimonials->count() > 0)
        @if($testimonials->count() > 3)
        <div id="testimonials-slider" class="relative">
            <div class="flex flex-nowrap overflow-x-auto gap-4 pb-4 md:gap-8 md:pb-0" style="scroll-snap-type: x mandatory;">
                @foreach($testimonials as $testimonial)
                    <!-- Testimonial from Database -->
                    <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition break-words flex-shrink-0 w-80 md:basis-1/3 md:flex-shrink-0" style="scroll-snap-align: start;">
                        @if($testimonial->image)
                            <div class="w-12 h-12 rounded-full overflow-hidden mr-3 mb-4">
                                <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->name }}" class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="w-12 h-12 bg-green-600 text-white rounded-full flex items-center justify-center font-bold text-lg mr-3 mb-4">
                                {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="break-words">
                            <h4 class="font-bold text-gray-900">{{ $testimonial->name }}</h4>
                            <p class="text-sm text-gray-500">{{ $testimonial->role }}</p>
                        </div>
                        <div class="flex mb-3 mt-3">
                            @for($i = 0; $i < $testimonial->rating; $i++)
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                        <p class="text-gray-600 italic break-words leading-relaxed">"{{ $testimonial->message }}"</p>
                    </div>
                @endforeach
            </div>
            <!-- Slider Controls (Desktop only) -->
            <button type="button" class="hidden md:flex items-center justify-center absolute -left-3 top-1/2 -translate-y-1/2 bg-white border border-gray-200 shadow rounded-full w-10 h-10 hover:bg-gray-50" aria-label="Sebelumnya" data-slider-prev="#testimonials-slider">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-gray-700"><path d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            </button>
            <button type="button" class="hidden md:flex items-center justify-center absolute -right-3 top-1/2 -translate-y-1/2 bg-white border border-gray-200 shadow rounded-full w-10 h-10 hover:bg-gray-50" aria-label="Berikutnya" data-slider-next="#testimonials-slider">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-gray-700"><path d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            </button>
        </div>
        <script>
            (function(){
                const root = document.getElementById('testimonials-slider');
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
            @foreach($testimonials as $testimonial)
                <!-- Testimonial from Database -->
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition break-words flex-shrink-0 w-80 md:w-full md:flex-shrink" style="scroll-snap-align: start;">
                    @if($testimonial->image)
                        <div class="w-12 h-12 rounded-full overflow-hidden mr-3 mb-4">
                            <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->name }}" class="w-full h-full object-cover">
                        </div>
                    @else
                        <div class="w-12 h-12 bg-green-600 text-white rounded-full flex items-center justify-center font-bold text-lg mr-3 mb-4">
                            {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="break-words">
                        <h4 class="font-bold text-gray-900">{{ $testimonial->name }}</h4>
                        <p class="text-sm text-gray-500">{{ $testimonial->role }}</p>
                    </div>
                    <div class="flex mb-3 mt-3">
                        @for($i = 0; $i < $testimonial->rating; $i++)
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                    <p class="text-gray-600 italic break-words leading-relaxed">"{{ $testimonial->message }}"</p>
                </div>
            @endforeach
        </div>
        @endif
    @else
    <div class="text-center py-12">
        <p class="text-gray-500 text-lg">Belum ada testimoni yang ditampilkan.</p>
        <p class="text-gray-400 text-sm mt-2">Admin dapat menambahkan testimoni melalui panel admin.</p>
    </div>
    @endif
</section>
