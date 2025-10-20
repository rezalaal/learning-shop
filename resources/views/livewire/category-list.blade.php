<div>
    <ul class="lg:flex gap-2 font-light text-sm hidden">
        @foreach ($categories as $category)
            <li wire:key='{{ $category->id }}' wire:click='showProducts({{$category->id}})' class="cursor-pointer">{{ $category->title }}</li>
        @endforeach

    </ul>
    <svg id="bars" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 cursor-pointer block lg:hidden">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
    </svg>
    <div  id="sideBar" class="fixed hidden bg-sky-900 w-[80%] h-screen left-0 top-0 z-40">
        <div class="relative w-full h-full border border-sky-900">
            <svg id="close" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 absolute top-4 left-4 fill-white cursor-pointer">
                <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <ul class="flex flex-col justify-center items-center mt-24 gap-2 font-light text-lg text-white ">
                @foreach ($categories as $category)
                    <li wire:key='{{ $category->id }}' wire:click='showProducts({{$category->id}})' class="cursor-pointer">{{ $category->title }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

@script
<script>
    bars = document.querySelector("#bars")
    sideBar = document.querySelector("#sideBar")
    close = document.querySelector("#close")

    bars.addEventListener("click", openSideBar)
    close.addEventListener("click", closeSideBar)
    
    function openSideBar()
    {
        sideBar.classList.remove("hidden")
        sideBar.classList.add("moveInSidebar")
    }

    function closeSideBar()
    {
        sideBar.classList.add("hidden")
        sideBar.classList.remove("moveInSidebar")
    }
</script>
@endscript