@props(['items'])
<aside x-data="{ open: false }"
    class="md:w-56 w-full bg-white border border-gray-200 md:rounded-xl md:shadow-md md:ml-16 md:m-4 p-4 flex flex-col space-y-2">

    <!-- Mobile Toggle -->
    <button @click="open = !open"
        class="md:hidden flex items-center justify-between px-3 py-2 rounded-md text-sm font-medium text-gray-700 bg-gray-100 hover:bg-indigo-100 transition">
        Lihat Data Lain
        <svg :class="{ 'rotate-90': open }" class="w-4 h-4 ml-2 transform transition-transform" fill="none"
            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
    </button>

    <!-- Menu Items -->
    <div :class="{ 'hidden': !open }" class="md:block space-y-2 mt-2">
        @foreach ($items as $item)
            @php
                $isActive = Route::currentRouteName() === $item['route'];   
            @endphp

            <a href="{{ route($item['route']) }}"
                class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition duration-200
            {{ $isActive ? 'bg-indigo-100 text-indigo-700 font-semibold ring-1 ring-indigo-300' : 'text-gray-700 hover:text-white hover:bg-indigo-600' }}">

                <svg class="w-4 h-4 mr-2 {{ $isActive ? 'text-indigo-700' : 'text-indigo-500 group-hover:text-white' }}"
                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>

                {{ $item['label'] }}
            </a>
        @endforeach
    </div>
</aside>
