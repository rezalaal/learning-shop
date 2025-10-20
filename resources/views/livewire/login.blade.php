<div>
    @auth
        <button class="bg-black text-white px-4 py-2 rounded cursor-pointer" wire:click='signout' wire.loading.remove>خروج</button>
    @endauth
    @guest
        <button class="bg-green-700 text-white px-4 py-2 rounded cursor-pointer" wire:click='toggleModal' wire:loading.remove>ورود</button>
    @endguest
    <div class="fixed bg-black/90 inset-0 w-full h-screen z-50 {{  $openModal ? '' : 'hidden' }}" id="registerModal">
        <div class="w-full h-full border relative flex justify-center items-center">
            <svg wire:click='toggleModal' xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 absolute top-2 left-2 lg:top-8 lg:left-8 fill-white cursor-pointer">
                <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <div class="w-[90%] lg:w-[40%] p-4 bg-white rounded-2xl flex flex-col">
                <h1 class="font-lalezar text-lg text-center">ورود</h1>
                
                    <form wire:submit='check' class="flex flex-col gap-2">
                        
                        <input type="email" placeholder="Email" wire:model='email' class="p-2 rounded border border-gray-300 @error('email') border-rose-500 @enderror">
                        @error('email')
                            <div class="text-rose-500">{{ $message }}</div>
                        @enderror
                        <input type="password" placeholder="Password" wire:model='password' class="p-2 rounded border border-gray-300 @error('password') border-rose-500 @enderror">
                        @error('password')
                            <div class="text-rose-500">{{ $message }}</div>
                        @enderror
                        <button type="submit" wire:loading.remove class="bg-teal-500 cursor-pointer text-white w-full py-2 mt-2 rounded"> ورود</button>
                        <button disabled wire:loading class="bg-teal-500 text-white w-full py-2 mt-2 rounded"> در حال  بررسی...</button>
                        @session('error')
                            <div class="text-rose-500">نام کاربری یا کلمه عبور نادرست است</div>
                        @endsession
                    </form>
            </div>
        </div>
    </div>
</div>
