// Search and filter functionality
const searchInput = document.getElementById('searchInput');
const filterNationality = document.getElementById('filterNationality');
const filterYear = document.getElementById('filterYear');

function applyFilters() {
    const params = new URLSearchParams();

    if (searchInput.value) params.set('search', searchInput.value);
    if (filterNationality.value) params.set('nationality', filterNationality.value);
    if (filterYear.value) params.set('year_min', filterYear.value);

    window.location.search = params.toString();
}

// Debounce search
let searchTimeout;
searchInput.addEventListener('input', () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(applyFilters, 500);
});

searchInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
        clearTimeout(searchTimeout);
        applyFilters();
    }
});

filterNationality.addEventListener('change', applyFilters);
filterYear.addEventListener('change', applyFilters);

// AI Search Modal
const aiModal = document.getElementById('aiModal');
const aiQuery = document.getElementById('aiQuery');
const aiResult = document.getElementById('aiResult');
const loader = document.getElementById('loader');

function aiSearch() {
    aiModal.style.display = 'flex';
    aiQuery.focus();
    aiResult.style.display = 'none';
}

function closeAiModal() {
    aiModal.style.display = 'none';
    aiQuery.value = '';
    aiResult.style.display = 'none';
}

aiModal.addEventListener('click', (e) => {
    if (e.target === aiModal) closeAiModal();
});

aiQuery.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') executeAiSearch();
});

function executeAiSearch() {
    const query = aiQuery.value.trim();
    if (!query) return;

    loader.classList.add('active');

    fetch('api/ai_search.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ query })
    })
    .then(r => r.json())
    .then(data => {
        loader.classList.remove('active');

        // Show the generated query
        aiResult.style.display = 'block';
        aiResult.innerHTML = `<strong>AI Generated Filters:</strong><br>${JSON.stringify(data.filters, null, 2)}`;

        // Apply filters after a short delay
        setTimeout(() => {
            const params = new URLSearchParams(data.filters);
            window.location.search = params.toString();
        }, 1500);
    })
    .catch(err => {
        loader.classList.remove('active');
        alert('AI Search failed. Please try again.');
    });
}

// Close modal on Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeAiModal();
});
