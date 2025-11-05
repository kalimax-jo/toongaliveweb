document.addEventListener('DOMContentLoaded', function() {
    let page = 1;
    let loading = false;
    let hasMore = true;
    const productsContainer = document.querySelector('.products-container .grid');
    const loadingIndicator = document.createElement('div');
    loadingIndicator.className = 'loading-indicator';
    loadingIndicator.innerHTML = `
        <div class="flex items-center justify-center p-4">
            <div class="animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-[#f0b739]"></div>
        </div>
    `;

    // Function to show loading indicator
    function showLoading() {
        if (!document.querySelector('.loading-indicator')) {
            productsContainer.parentNode.appendChild(loadingIndicator);
        }
    }

    // Function to hide loading indicator
    function hideLoading() {
        const indicator = document.querySelector('.loading-indicator');
        if (indicator) {
            indicator.remove();
        }
    }

    // Function to load more products
    async function loadMoreProducts() {
        if (loading || !hasMore) return;
        
        loading = true;
        showLoading();

        // Get current filters
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('page', page + 1);
        urlParams.set('ajax', '1'); // To identify AJAX requests

        try {
            const response = await fetch(`${window.location.pathname}?${urlParams.toString()}`);
            const data = await response.json();

            if (data.html) {
                // Insert new products
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = data.html;
                const newProducts = tempDiv.querySelectorAll('.group');
                newProducts.forEach(product => {
                    productsContainer.appendChild(product);
                });

                page++;
                hasMore = data.hasMore;

                // Initialize product modals for new items
                initializeProductModals(newProducts);
            } else {
                hasMore = false;
            }
        } catch (error) {
            console.error('Error loading more products:', error);
        } finally {
            loading = false;
            hideLoading();
        }
    }

    // Infinite scroll handler
    function handleScroll() {
        if (loading) return;

        const scrollPosition = window.innerHeight + window.scrollY;
        const bodyHeight = document.documentElement.scrollHeight;

        if (scrollPosition >= bodyHeight - 1000 && hasMore) { // Load more when within 1000px of bottom
            loadMoreProducts();
        }
    }

    // Handle filter changes
    function handleFilterChange() {
        // Reset pagination
        page = 1;
        hasMore = true;
        loading = false;

        // Clear existing products
        productsContainer.innerHTML = '';

        // Load first page with new filters
        loadMoreProducts();
    }

    // Attach scroll event listener
    window.addEventListener('scroll', handleScroll);

    // Attach filter change listeners
    document.querySelectorAll('.filter-form input, .filter-form select').forEach(input => {
        input.addEventListener('change', handleFilterChange);
    });

    // Initialize product modals for newly loaded items
    function initializeProductModals(products) {
        products.forEach(product => {
            const article = product.querySelector('article');
            if (article) {
                const onclick = article.getAttribute('onclick');
                if (onclick) {
                    article.addEventListener('click', () => {
                        eval(onclick);
                    });
                }
            }
        });
    }
});