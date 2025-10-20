<div>
    @guest
        <button class="bg-sky-800 px-4 py-2 rounded text-white cursor-pointer" wire:click='toggleModal' wire:loading.remove>ثبت نام</button>
    @endguest

    <div class="fixed bg-black/90 inset-0 w-full h-screen z-50 {{  $openModal ? '' : 'hidden' }}" id="registerModal">
        <div class="w-full h-full border relative flex justify-center items-center">
            <svg wire:click='toggleModal' xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 absolute top-2 left-2 lg:top-8 lg:left-8 fill-white cursor-pointer">
                <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <div class="w-[90%] lg:w-[40%] p-4 bg-white rounded-2xl flex flex-col">
                <h1 class="font-lalezar text-lg text-center">ثبت نام</h1>
                @if ($registered)
                    <div class="font-lalezar text-green-500 text-3xl text-center">با موفقیت ثبت نام شد</div>
                    <button class="bg-rose-500 text-white px-8 py-2 rounded " wire:click='toggleModal'>بستن مودال</button>
                @else
                    <form wire:submit='register' class="flex flex-col gap-2">
                        <input type="text" placeholder="Name" wire:model='name' class="p-2 rounded border border-gray-300 @error('name') border-rose-500 @enderror">
                        @error('name')
                            <div class="text-rose-500">{{ $message }}</div>
                        @enderror
                        <input type="email" placeholder="Email" wire:model='email' class="p-2 rounded border border-gray-300 @error('email') border-rose-500 @enderror">
                        @error('email')
                            <div class="text-rose-500">{{ $message }}</div>
                        @enderror
                        <input type="password" placeholder="Password" wire:model='password' class="p-2 rounded border border-gray-300 @error('password') border-rose-500 @enderror">
                        @error('password')
                            <div class="text-rose-500">{{ $message }}</div>
                        @enderror
                        <input type="password" placeholder="Confirm Password" wire:model='confirm' class="p-2 rounded border border-gray-300 @error('name') border-rose-500 @enderror">
                        @error('confirm')
                            <div class="text-rose-500">{{ $message }}</div>
                        @enderror
                        <button type="submit" wire:loading.remove class="bg-teal-500 cursor-pointer text-white w-full py-2 mt-2 rounded">ثبت نام </button>
                        <button disabled wire:loading class="bg-teal-500 text-white w-full py-2 mt-2 rounded"> در حال ثبت نام</button>
                        
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>