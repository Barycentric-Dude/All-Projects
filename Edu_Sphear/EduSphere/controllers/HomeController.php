<?php
require_once __DIR__ . '/BaseController.php';

class HomeController extends BaseController {

    public function index() {
        $db = $this->db;
        $this->viewData['featured_news'] = $db->query("SELECT * FROM cms_news WHERE status = 'published' AND is_featured = 1 ORDER BY published_at DESC LIMIT 3")->resultSet();
        $this->viewData['latest_news'] = $db->query("SELECT * FROM cms_news WHERE status = 'published' ORDER BY published_at DESC LIMIT 6")->resultSet();
        $this->viewData['upcoming_events'] = $db->query("SELECT * FROM cms_events WHERE status = 'published' AND start_date >= NOW() ORDER BY start_date ASC LIMIT 4")->resultSet();
        $this->viewData['testimonials'] = $db->query("SELECT * FROM cms_testimonials WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 5")->resultSet();
        $this->viewData['gallery'] = $db->query("SELECT * FROM cms_gallery WHERE status = 'published' AND type != 'album' ORDER BY is_featured DESC, created_at DESC LIMIT 12")->resultSet();
        $this->viewData['page_title'] = getSetting('site_name', SITE_NAME);
        $this->viewSimple('public/home');
    }

    public function about() {
        $page = $this->db->query("SELECT * FROM cms_pages WHERE slug = 'about-us' AND status = 'published' LIMIT 1")->single();
        $this->viewData['page'] = $page;
        $this->viewData['page_title'] = 'About Us';
        $this->viewSimple('public/page');
    }

    public function contact() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $this->getPost('name'),
                'email' => $this->getPost('email'),
                'phone' => $this->getPost('phone'),
                'subject' => $this->getPost('subject'),
                'message' => $this->getPost('message'),
                'type' => $this->getPost('type', 'general'),
            ];
            $this->db->query("INSERT INTO cms_enquiries (name, email, phone, subject, message, type) VALUES (?, ?, ?, ?, ?, ?)")
                ->bind(1, $data['name'])->bind(2, $data['email'])->bind(3, $data['phone'])
                ->bind(4, $data['subject'])->bind(5, $data['message'])->bind(6, $data['type'])->execute();
            showSuccess('Thank you for your message. We will get back to you soon.');
            redirect('contact');
        }
        $this->viewData['page_title'] = 'Contact Us';
        $this->viewSimple('public/contact');
    }

    public function news($slug = null) {
        if ($slug) {
            $item = $this->db->query("SELECT * FROM cms_news WHERE slug = ? AND status = 'published' LIMIT 1")->bind(1, $slug)->single();
            if (!$item) { require_once __DIR__ . '/../views/errors/404.php'; return; }
            $this->viewData['news'] = $item;
            $this->viewData['recent'] = $this->db->query("SELECT * FROM cms_news WHERE id != ? AND status = 'published' ORDER BY published_at DESC LIMIT 5")->bind(1, $item->id)->resultSet();
            $this->viewData['page_title'] = $item->title;
            $this->viewSimple('public/news_detail');
        } else {
            $page = max(1, intval($this->getGet('page', 1)));
            $perPage = 9;
            $offset = ($page - 1) * $perPage;
            $total = $this->db->query("SELECT COUNT(*) as count FROM cms_news WHERE status = 'published'")->single()->count;
            $items = $this->db->query("SELECT * FROM cms_news WHERE status = 'published' ORDER BY published_at DESC LIMIT ? OFFSET ?")->bind(1, $perPage, PDO::PARAM_INT)->bind(2, $offset, PDO::PARAM_INT)->resultSet();
            $this->viewData['news_list'] = $items;
            $this->viewData['pagination'] = paginate($total, $page, $perPage);
            $this->viewData['page_title'] = 'News & Updates';
            $this->viewSimple('public/news');
        }
    }

    public function events($slug = null) {
        if ($slug) {
            $item = $this->db->query("SELECT * FROM cms_events WHERE slug = ? AND status = 'published' LIMIT 1")->bind(1, $slug)->single();
            if (!$item) { require_once __DIR__ . '/../views/errors/404.php'; return; }
            $this->viewData['event'] = $item;
            $this->viewData['page_title'] = $item->title;
            $this->viewSimple('public/event_detail');
        } else {
            $this->viewData['upcoming'] = $this->db->query("SELECT * FROM cms_events WHERE status = 'published' AND start_date >= NOW() ORDER BY start_date ASC")->resultSet();
            $this->viewData['past'] = $this->db->query("SELECT * FROM cms_events WHERE status = 'published' AND start_date < NOW() ORDER BY start_date DESC LIMIT 6")->resultSet();
            $this->viewData['page_title'] = 'Events';
            $this->viewSimple('public/events');
        }
    }

    public function gallery($album = null) {
        if ($album) {
            $this->viewData['items'] = $this->db->query("SELECT * FROM cms_gallery WHERE album_id = (SELECT id FROM cms_gallery WHERE slug = ? AND type = 'album') AND status = 'published' ORDER BY sort_order ASC")->bind(1, $album)->resultSet();
            $this->viewData['album'] = $this->db->query("SELECT * FROM cms_gallery WHERE slug = ? AND type = 'album' LIMIT 1")->bind(1, $album)->single();
            $this->viewData['page_title'] = $this->viewData['album']->title ?? 'Gallery';
            $this->viewSimple('public/gallery_album');
        } else {
            $this->viewData['albums'] = $this->db->query("SELECT g.*, (SELECT COUNT(*) FROM cms_gallery WHERE album_id = g.id) as image_count FROM cms_gallery g WHERE g.type = 'album' AND g.status = 'published' ORDER BY g.created_at DESC")->resultSet();
            $this->viewData['recent'] = $this->db->query("SELECT * FROM cms_gallery WHERE status = 'published' AND type = 'image' ORDER BY created_at DESC LIMIT 20")->resultSet();
            $this->viewData['page_title'] = 'Gallery';
            $this->viewSimple('public/gallery');
        }
    }

    public function page($slug) {
        $page = $this->db->query("SELECT * FROM cms_pages WHERE slug = ? AND status = 'published' LIMIT 1")->bind(1, $slug)->single();
        if (!$page) { require_once __DIR__ . '/../views/errors/404.php'; return; }
        $this->viewData['page'] = $page;
        $this->viewData['page_title'] = $page->title;
        $this->viewSimple('public/page');
    }

    public function subscribe() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $this->getPost('email');
            if (Security::isValidEmail($email)) {
                $existing = $this->db->query("SELECT * FROM newsletter_subscribers WHERE email = ?")->bind(1, $email)->single();
                if (!$existing) {
                    $this->db->query("INSERT INTO newsletter_subscribers (email) VALUES (?)")->bind(1, $email)->execute();
                }
                if (isAjaxRequest()) { jsonSuccess(null, 'Subscribed successfully'); }
                showSuccess('Thank you for subscribing!');
            } else {
                if (isAjaxRequest()) { jsonError('Invalid email'); }
                showError('Please enter a valid email');
            }
            redirect('/');
        }
    }

    public function sitemap() {
        header('Content-Type: application/xml');
        $pages = $this->db->query("SELECT slug, updated_at FROM cms_pages WHERE status = 'published'")->resultSet();
        $news = $this->db->query("SELECT slug, updated_at FROM cms_news WHERE status = 'published'")->resultSet();
        echo '<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        $urls = ['', 'about', 'contact', 'news', 'events', 'gallery'];
        foreach ($urls as $u) {
            echo '<url><loc>' . APP_URL . '/' . $u . '</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>';
        }
        foreach ($pages as $p) {
            echo '<url><loc>' . APP_URL . '/page/' . $p->slug . '</loc><lastmod>' . date('c', strtotime($p->updated_at)) . '</lastmod><priority>0.6</priority></url>';
        }
        foreach ($news as $n) {
            echo '<url><loc>' . APP_URL . '/news/' . $n->slug . '</loc><lastmod>' . date('c', strtotime($n->updated_at)) . '</lastmod><priority>0.5</priority></url>';
        }
        echo '</urlset>';
    }

    public function search() {
        $q = $this->getGet('q', '');
        $this->viewData['query'] = $q;
        $this->viewData['results'] = [];
        if (strlen($q) > 2) {
            $term = '%' . $q . '%';
            $this->viewData['results'] = $this->db->query("SELECT 'page' as type, title, slug, '' as excerpt, updated_at FROM cms_pages WHERE status = 'published' AND (title LIKE ? OR content LIKE ?) UNION SELECT 'news' as type, title, slug, excerpt, updated_at FROM cms_news WHERE status = 'published' AND (title LIKE ? OR content LIKE ?) LIMIT 20")
                ->bind(1, $term)->bind(2, $term)->bind(3, $term)->bind(4, $term)->resultSet();
        }
        $this->viewData['page_title'] = 'Search Results';
        $this->viewSimple('public/search');
    }
}
