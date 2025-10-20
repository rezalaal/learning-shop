<div dir="rtl">
    @auth
    <button wire:click='toggleOrdersModal' class="bg-black text-white px-4 py-2 rounded cursor-pointer">سفارشات</button>
    @endauth
    <div id="ordersModal" class="fixed inset-0 z-50 w-full flex justify-center items-center h-screen bg-black/90 {{ $isModalOpen ? '':'hidden'}}">
        <div class="bg-white text-black w-[90%] lg:w-[80%] p-4 relative">
            <svg wire:click='toggleOrdersModal' xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 absolute left-4 top-4 text-red-700">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
            <table class="mt-8 w-full border-1 bg-sky-300 p-4 rounded-lg">
                <tr>
                    <th class="bg-sky-400 text-white">ردیف</th>
                    <th class="bg-sky-400 text-white">وضعیت پرداخت</th>
                    <th class="bg-sky-400 text-white">تعداد</th>
                    <th class="bg-sky-400 text-white">قیمت</th>
                    <th class="bg-sky-400 text-white">وضعیت</th>
                </tr>
            @foreach ($items as $order)
                <tr class="hover:bg-rose-400 py-2 odd:bg-sky-400 even:bg-white">
                    <td  class="py-2 text-center px-4">{{ $loop->index+1 }}</td>
                    <td  class="py-2 text-center px-4">
                        @if($order->payment_type == "online")
                            پرداخت شده
                        @else
                            پس پرداخت
                        @endif
                    </td>
                    <td  class="py-2 text-center px-4">{{ $order->items_count }}</td>
                    <td  class="py-2 text-center px-4">{{ $order->sum_price }}</td>
                    <td  class="py-2 text-center px-4">{{ $order->status }}</td>
                </tr>
            @endforeach
            </table>
        </div>
    </div>
</div>
