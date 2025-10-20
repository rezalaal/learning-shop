<div class="flex justify-center my-4 items-center  flex-col">
    @if($has_product)
    <div class="flex gap-2 ">
        <button class="w-4 h-4 bg-black text-white rounded-full flex justify-center items-center text-lg p-4" wire:click='up'>+</button>
        <input type="text" class="w-8 border border-black pr-2" value="{{ $quantity }}">
        <button class="w-4 h-4 bg-black text-white rounded-full flex justify-center items-center text-lg p-4" wire:click='down'>-</button>
    </div>
    @else
        <button class="bg-teal-600 text-white px-4 py-2 w-48 rounded-lg cursor-pointer" wire:click='add'> <span wire:loading.remove>افزودن به سبد خرید</span><span wire:loading>صبر کنید...</span></button>
    @endif
    @error('productId')
        <div class="text-rose-500">{{ $message }}</div>
    @enderror

    @session('error')
        <div class="text-rose-500">{{ session('error') }}</div>
    @endsession
</div>