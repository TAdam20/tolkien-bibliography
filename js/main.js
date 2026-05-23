document.addEventListener('DOMContentLoaded', () => {
    
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const bookCards = document.querySelectorAll('.book-card');

    function filterBooks() {
        const searchText = searchInput.value.toLowerCase();
        const selectedCategory = categoryFilter.value;

        bookCards.forEach(card => {
            const title = card.getAttribute('data-title');
            const category = card.getAttribute('data-category');

            const matchesSearch = title.includes(searchText);
            const matchesCategory = (selectedCategory === 'all') || (category === selectedCategory);

            if (matchesSearch && matchesCategory) {
                card.style.display = 'flex'; 
            } else {
                card.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('keyup', filterBooks);
    categoryFilter.addEventListener('change', filterBooks);
});