<script>
    const searchInput = document.getElementById('search-input');
    const searchResults = document.getElementById('search-results');
    const searchContainer = document.getElementById('search-container');
    let timeout = null;

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(timeout);
            const query = this.value;

            if (query.length < 2) {
                searchResults.classList.add('hidden');
                searchResults.innerHTML = '';
                return;
            }

            timeout = setTimeout(() => {
                fetch(`/products/search?query=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(products => {
                        searchResults.innerHTML = '';
                        if (products.length > 0) {
                            searchResults.classList.remove('hidden');
                            products.forEach(product => {
                                const item = document.createElement('a');
                                item.href = `/products/${product.slug}`;
                                item.className = 'block px-4 py-3 flex items-center transition-colors duration-150 border-b border-gray-50 last:border-0';
                                item.innerHTML = `
                                    <div class="h-10 w-10 bg-black/80 flex-shrink-0 bg-cover bg-center mr-3" style="background-image: url('${product.image_url || '/default.png'}')"></div>
                                    <div>
                                        <div class="text-sm font-medium text-white/90">${product.name}</div>
                                        <div class="text-xs text-white/70">$${Number(product.price).toFixed(2)}</div>
                                    </div>
                                `;
                                searchResults.appendChild(item);
                            });
                        } else {
                            searchResults.classList.remove('hidden');
                            searchResults.innerHTML = '<div class="px-4 py-3 text-sm text-gray-500">No products found</div>';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            }, 300);
        });

        // Close search results when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchContainer.contains(e.target)) {
                searchResults.classList.add('hidden');
            }
        });

        // Show results again if input focuses (and has value)
        searchInput.addEventListener('focus', function() {
            if (this.value.length >= 2 && searchResults.children.length > 0) {
                searchResults.classList.remove('hidden');
            }
        });
    }
</script>
