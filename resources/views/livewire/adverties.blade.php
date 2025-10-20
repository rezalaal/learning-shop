<div class="w-full h-[300px] lg:h-[500px] flex overflow-x-hidden">
    @foreach ($adverties as $item)
        <img wire:key='{{ $item->id }}' class="hero-img w-full h-full object-cover" src="{{ $item->getMedia("images")[0]->getUrl() }}" alt="fig1">
    @endforeach
</div>