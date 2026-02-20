<!-- Search Bar -->
<!-- Search Bar -->
<div class="flex-1 max-w-lg mx-8 h-fit self-center w-full relative" id="search-container">
    <form action="{{ route('products.index') }}" method="GET" class="relative flex items-center group w-full h-fit bg-white text-black transition-all duration-200 shadow-sm hover:shadow-md focus-within:shadow-lg focus-within:ring-2 focus-within:ring-primary-500/50">
        <input 
            type="text" 
            name="search"
            id="search-input"
            class="block w-full bg-white px-3 py-2 text-black h-full transition-all duration-200 focus:outline-none" 
            placeholder="Search products..." 
            autocomplete="off"
            value="{{ request('search') }}"
        >
        <button type="submit" class="pr-5 border-l border-black/80 hover:bg-black/5 p-2 px-3 cursor-pointer hover:text-black transition-colors duration-200 flex items-center">
            <svg class="h-5 w-5 text-gray-500 group-focus-within:text-black transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </button>
    </form>
    
    <!-- Search Results Dropdown -->
    <div id="search-results" class="hidden absolute top-full left-0 w-full grid grid-cols-2 bg-black/90 mt-2 shadow-xl border border-gray-100 z-50 overflow-hidden text-gray-900">
        <!-- Results injected by JS -->
    </div>
</div>
