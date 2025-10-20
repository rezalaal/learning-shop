<div>
    @if ($step == 1)
        <h1 class="mt-4 text-sky-500">مرحله اول ثبت سفارش</h1>
        <button wire:click='stepTwo' class="bg-teal-500 px-4 py-2 text-white rounded cursor-pointer">ثبت نهایی سفارش </button>
    @endif
    @if($step == 2)
        @if ($address)
            <h1 class="mt-2">آدرس فعلی شما</h1>
            <p class="text-sky-600">{{ $address }}</p>
            <svg wire:click='editAddress' xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 cursor-pointer">
                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
            </svg>
            <button class="bg-teal-500 text-white rounded mt-4 px-4 py-2 cursor-pointer" wire:click='stepThree'>مرحله بعدی </button>
        @else
            <h1 class="mt-4 text-blue-500">آدرس محل دریافت مرسوله را وارد کنید </h1>
            <form wire:submit='saveAddress' class="flex gap-4">
                <input class="border-1 rounded p-2 w-full" type="text" wire:model='address' placeholder="آدرس خود را وارد کنید">
                <button class="bg-teal-500 text-white px-4 py-2 rounded" type="submit">ثبت آدرس</button>
            </form>
        @endif
    @endif
    @if ($step == 3)
        <div>
            <h1 class="mt-4 text-sky-600">انتخاب نوع پرداخت</h1>
            <button class="bg-red-600 text-white px-4 py-2 rounded cursor-pointer">پرداخت آنلاین</button>
            <button wire:click='addCartToOrder'  class="bg-teal-600 text-white px-4 py-2 rounded cursor-pointer">پس پرداخت</button>
        </div>
    @endif
</div>
