@if(isset($iklanSlides) && $iklanSlides->count())
    <div class="iklan-slide max-w-[300px] mx-auto" data-slide>
        <div class="relative overflow-hidden rounded-lg bg-gray-100 dark:bg-zinc-800" style="aspect-ratio: 300 / 387;">
            @foreach($iklanSlides as $i => $slide)
                <a href="{{ $slide->link ?: '#' }}" rel="sponsored noopener" target="_blank"
                   class="iklan-slide-item absolute inset-0 transition-opacity duration-500 {{ $i === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}">
                    <img src="{{ asset($slide->gambar) }}" alt="{{ $slide->judul }}" class="w-full h-full object-cover" loading="lazy">
                </a>
            @endforeach
        </div>
        @if($iklanSlides->count() > 1)
            <div class="flex items-center justify-center gap-1.5 mt-2">
                @foreach($iklanSlides as $i => $slide)
                    <span class="iklan-slide-dot w-1.5 h-1.5 rounded-full transition-colors {{ $i === 0 ? 'bg-[#008a24]' : 'bg-gray-300 dark:bg-zinc-600' }}"></span>
                @endforeach
            </div>
        @endif
    </div>

    @once
        <script>
            document.querySelectorAll('[data-slide]').forEach(function (box) {
                var items = box.querySelectorAll('.iklan-slide-item');
                var dots = box.querySelectorAll('.iklan-slide-dot');
                if (items.length < 2) return;
                var cur = 0;
                setInterval(function () {
                    items[cur].classList.replace('opacity-100', 'opacity-0');
                    items[cur].classList.add('pointer-events-none');
                    if (dots[cur]) { dots[cur].classList.replace('bg-[#008a24]', 'bg-gray-300'); }
                    cur = (cur + 1) % items.length;
                    items[cur].classList.replace('opacity-0', 'opacity-100');
                    items[cur].classList.remove('pointer-events-none');
                    if (dots[cur]) { dots[cur].classList.replace('bg-gray-300', 'bg-[#008a24]'); }
                }, 5000);
            });
        </script>
    @endonce
@endif
