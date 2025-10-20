<div dir="rtl">
    <!-- products -->
    <h2 class="mt-4 lalezar text-right text-4xl px-4">محصولات</h2>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-x-4 gap-y-8 mt-8 p-4">
        @foreach ($items as $product)
            <div wire:key='{{ $product->id }}' class="relative rounded-lg bg-sky-300 flex flex-col justify-between">
                <span class="absolute top-2 left-2 bg-rose-600 text-white rounded p-2">ریال {{ $product->price}}</span>
                <img src="{{ $product->getMedia('images')[0]->getUrl() }}" alt="product image" class="rounded-t-lg h-48 object-cover">
                <h3 class="px-4 mt-2 font-bold">{{ $product->title }}</h3>
                <p class="text-sm text-gray-400 mx-4">{{ $product->category->title }}</p>
                <p class="px-4 mt-2 text-sm">{{ $product->description }}</p>
                <livewire:add-to-cart :productId="$product->id" />
            </div>
        @endforeach                               
    </div>
</div>