<div class="relative">
    <span class="absolute flex justify-center items-center -top-2 -right-2 bg-rose-500 w-4 h-4 rounded-full text-white text-[9px]">{{ $counter }}</span>
    <svg wire:click='toggleCartModal' xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 cursor-pointer">
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
    </svg>
    <div class="z-50 {{ $isOpenModal ? '': 'hidden'}} fixed inset-0 w-full h-screen bg-black/90 flex justify-center items-center">
        <div class="w-full h-full relative flex justify-center items-center">
            <svg wire:click='toggleCartModal' xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-8 cursor-pointer absolute left-8 top-8 fill-white text-white">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
            <livewire:show-cart-items>
        </div>
    </div>
</div>