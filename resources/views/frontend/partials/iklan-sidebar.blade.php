@if(isset($iklanSidebar) && $iklanSidebar && $iklanSidebar->gambar)
    <a href="{{ $iklanSidebar->link ?: '#' }}" class="block max-w-[300px] mx-auto" rel="sponsored noopener" target="_blank">
        <img src="{{ asset($iklanSidebar->gambar) }}" alt="{{ $iklanSidebar->judul }}" class="w-full h-auto rounded-lg mx-auto">
    </a>
@endif
