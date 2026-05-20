const API_URL = 'api/';
const urlParams = new URLSearchParams(window.location.search);

function stripHtml(html) {
    const tmp = document.createElement('div');
    tmp.innerHTML = html;
    return tmp.textContent || tmp.innerText || '';
}

function truncate(text, len) {
    return text.length > len ? text.substring(0, len) + '...' : text;
}

/* ════════════════ CATEGORIES SIDEBAR ════════════════ */
async function loadCategoriesSidebar() {
    const ul = document.getElementById('category-list-sidebar');
    if (!ul) return;
    try {
        const res = await fetch(API_URL + 'categories.php');
        const cats = await res.json();
        const current = urlParams.get('category') || '';
        cats.forEach(c => {
            const li = document.createElement('li');
            const a = document.createElement('a');
            a.href = 'home.html?category=' + encodeURIComponent(c.name);
            a.textContent = c.name;
            if (c.name === current) a.className = 'active';
            li.appendChild(a);
            ul.appendChild(li);
        });
    } catch(_) {}
}

/* ════════════════ POSTS GRID (home.html) ════════════════ */
async function loadPostsGrid() {
    const grid = document.getElementById('blog-grid');
    if (!grid) return;
    const cat = urlParams.get('category') || '';
    try {
        let url = API_URL + 'blog.php?action=getPosts';
        if (cat) url += '&category=' + encodeURIComponent(cat);
        const res = await fetch(url);
        const posts = await res.json();

        if (!posts.length) {
            grid.innerHTML = '<div class="text-center" style="padding: 60px 20px; color: var(--text-light); grid-column: 1 / -1;"><i class="fas fa-newspaper" style="font-size: 3rem; display: block; margin-bottom: 16px;"></i><h3>No posts yet</h3><p style="margin-top: 8px;">Check back soon for new articles.</p></div>';
            return;
        }

        grid.innerHTML = posts.map(p => {
            const excerpt = truncate(stripHtml(p.content), 200);
            const img = p.image1 || 'https://placehold.co/800x400/1e3a5f/white?text=Dr.+Appointment';
            return `
                <article class="blog-card">
                    <a href="blog.html?id=${p.id}"><img src="${img}" class="blog-card-img" alt="${p.title}" loading="lazy"></a>
                    <div class="blog-card-body">
                        <span class="blog-card-category">${p.category_name || 'General'}</span>
                        <h2 class="blog-card-title"><a href="blog.html?id=${p.id}">${p.title}</a></h2>
                        <p class="blog-card-excerpt">${excerpt}</p>
                        <div class="blog-card-footer">
                            <span>${p.author || 'Staff'}</span>
                            <span>${new Date(p.created_at).toLocaleDateString()}</span>
                        </div>
                    </div>
                </article>
            `;
        }).join('');
    } catch(_) {
        const grid = document.getElementById('blog-grid');
        if (grid) grid.innerHTML = '<div class="text-center" style="padding: 60px 20px; color: var(--danger); grid-column: 1 / -1;">Failed to load posts. Make sure the server is running.</div>';
    }
}

/* ════════════════ POST DETAIL (blog.html) ════════════════ */
async function loadPostDetail() {
    const container = document.getElementById('blog-detail');
    if (!container) return;
    const id = urlParams.get('id');
    if (!id) {
        container.innerHTML = '<div class="text-center" style="padding: 60px 20px; color: var(--text-light);"><i class="fas fa-exclamation-circle" style="font-size: 3rem; display: block; margin-bottom: 16px;"></i><h3>No post selected</h3><a href="home.html" class="btn btn-primary mt-3">Back to Blog</a></div>';
        return;
    }

    try {
        const res = await fetch(API_URL + 'blog.php?action=getPosts&id=' + id);
        const p = await res.json();

        if (!p || !p.id) {
            container.innerHTML = '<div class="text-center" style="padding: 60px 20px; color: var(--danger);"><i class="fas fa-exclamation-triangle" style="font-size: 3rem; display: block; margin-bottom: 16px;"></i><h3>Post not found</h3><a href="home.html" class="btn btn-primary mt-3">Back to Blog</a></div>';
            return;
        }

        document.title = p.title + ' - Dr. Appointment Blog';

        let images = '';
        for (let i = 1; i <= 3; i++) {
            const key = 'image' + i;
            if (p[key]) images += `<img src="${p[key]}" class="blog-detail-img" alt="${p.title}" loading="lazy">`;
        }

        const video = p.video ? `<video controls style="width: 100%; border-radius: var(--radius); margin-bottom: 24px;"><source src="${p.video}"></video>` : '';

        container.innerHTML = `
            <a href="home.html" class="btn btn-outline mb-3"><i class="fas fa-arrow-left"></i> Back to Blog</a>
            <h1>${p.title}</h1>
            <div class="blog-detail-meta">
                <span><i class="fas fa-user"></i> ${p.author || 'Staff'}</span>
                <span><i class="fas fa-calendar"></i> ${new Date(p.created_at).toLocaleDateString()}</span>
                <span><i class="fas fa-tag"></i> ${p.category_name || 'Uncategorized'}</span>
            </div>
            ${images}
            ${video}
            <div class="blog-detail-content">${p.content}</div>
        `;
    } catch(_) {
        container.innerHTML = '<div class="text-center" style="padding: 60px 20px; color: var(--danger);">Failed to load post.</div>';
    }
}

/* ════════════════ INIT ════════════════ */
document.addEventListener('DOMContentLoaded', () => {
    loadCategoriesSidebar();
    if (document.getElementById('blog-grid')) loadPostsGrid();
    if (document.getElementById('blog-detail')) loadPostDetail();
});
