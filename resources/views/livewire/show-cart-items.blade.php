<div dir="rtl" class="bg-white text-sky-900 w-[90%] lg:w-[80%] p-4 rounded-xl">
    @if ($items && count($items))
    <table class="w-full border-1 bg-sky-300 p-4 rounded-lg">
            <tr>
                <th class="bg-sky-400 text-white">ردیف</th>
                <th></th>
                <th class="bg-sky-400 text-white">عنوان</th>
                <th class="bg-sky-400 text-white">تعداد </th>
                <th class="bg-sky-400 text-white">قیمت واحد</th>
                <th class="bg-sky-400 text-white">جمع</th>
            </tr>
            @php $sum_quantity = 0  @endphp
            @php $sum_price = 0  @endphp
        @foreach ($items as $item)
                @php $sum_quantity += $item->quantity @endphp
                @php $sum_price += $item->product->price  @endphp
                <tr class="hover:bg-rose-400 py-2 odd:bg-sky-400 even:bg-white">
                    <td class="py-2 text-center px-4">{{ $loop->index+1 }}</td>
                    <td><livewire:add-to-cart :productId="$item->product->id" /></td>
                    <td class="py-2 text-center px-4">{{ $item->product->title }} ({{ $item->product->category->title}})</td>
                    <td class="py-2 text-center px-4">{{ $item->quantity }}</td>
                    <td class="py-2 text-center px-4">{{ $item->product->price }}</td>
                    <td class="py-2 text-center px-4">{{ $item->product->price * $item->quantity }}
                </tr>
            
        @endforeach
        <tr class="bg-lime-800 text-white">
            <td  class="py-2 text-center px-4" colspan="3">جمع کل</td>
            <td  class="py-2 text-center px-4">{{ $sum_quantity }}</td>
            <td  class="py-2 text-center px-4">{{ $sum_price }}</td>
            <td  class="py-2 text-center px-4">{{ $sum_price * $sum_quantity }}</td>
        </tr>
    </table>

    <livewire:register-cart>
    @else
    <p class="text-center text-rose-500  text-lg">سبد خرید خالی است </p>
    @endif
</div>
