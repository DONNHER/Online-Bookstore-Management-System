<script>
document.addEventListener('click', async function (e) {
    const btn = e.target.closest('[data-load-more]');
    if (!btn) return;
    e.preventDefault();

    const grid = document.getElementById('books-grid');
    if (!grid) return;

    let next = parseInt(btn.getAttribute('data-next-page'));
    const last = parseInt(btn.getAttribute('data-last-page'));
    if (!next || next > last) return;

    btn.disabled = true;
    const originalText = btn.innerHTML;
    btn.innerHTML = 'Loading...';

    try {
        const url = new URL(window.location.href);
        url.searchParams.set('page', String(next));

        const res = await fetch(url.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
        });

        if (!res.ok) throw new Error('Network error');

        const text = await res.text();
        const parser = new DOMParser();
        const doc = parser.parseFromString(text, 'text/html');
        const nextGrid = doc.getElementById('books-grid');
        if (nextGrid) {
            // Move children
            Array.from(nextGrid.children).forEach(node => {
                grid.appendChild(node);
            });
        }

        // update next page
        next = next + 1;
        if (next > last) {
            btn.style.display = 'none';
        } else {
            btn.setAttribute('data-next-page', String(next));
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    } catch (err) {
        console.error(err);
        btn.disabled = false;
        btn.innerHTML = originalText;
        alert('Unable to load more items.');
    }
});
</script>
