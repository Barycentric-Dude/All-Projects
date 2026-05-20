<?php
require_once __DIR__ . '/BaseController.php';

class CmsController extends BaseController {

    public function __construct() {
        parent::__construct();
        $this->requireAdmin();
    }

    public function pages() {
        $items = $this->db->query("SELECT p.*, u.full_name as author FROM cms_pages p LEFT JOIN users u ON p.created_by = u.id WHERE p.deleted_at IS NULL ORDER BY p.sort_order, p.title")->resultSet();
        $this->viewData['pages'] = $items;
        $this->viewData['page_title'] = 'CMS Pages';
        $this->adminView('cms/pages');
    }

    public function pageCreate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $slug = slugify($this->getPost('title'));
            $this->db->query("INSERT INTO cms_pages (title, slug, content, meta_title, meta_description, meta_keywords, status, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
                ->bind(1, $this->getPost('title'))->bind(2, $slug)
                ->bind(3, $this->getPost('content'))->bind(4, $this->getPost('meta_title'))
                ->bind(5, $this->getPost('meta_description'))->bind(6, $this->getPost('meta_keywords'))
                ->bind(7, $this->getPost('status', 'draft'))->bind(8, Session::userId())->execute();
            showSuccess('Page created successfully');
            redirect('cms/pages');
        }
        $this->viewData['page_title'] = 'Create Page';
        $this->adminView('cms/page_form');
    }

    public function pageEdit($id) {
        $page = $this->db->query("SELECT * FROM cms_pages WHERE id = ?")->bind(1, $id)->single();
        if (!$page) { showError('Page not found'); redirect('cms/pages'); }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $slug = $this->getPost('slug') ?: slugify($this->getPost('title'));
            $this->db->query("UPDATE cms_pages SET title=?, slug=?, content=?, meta_title=?, meta_description=?, meta_keywords=?, og_image=?, status=?, published_at=NOW() WHERE id=?")
                ->bind(1, $this->getPost('title'))->bind(2, $slug)
                ->bind(3, $this->getPost('content'))->bind(4, $this->getPost('meta_title'))
                ->bind(5, $this->getPost('meta_description'))->bind(6, $this->getPost('meta_keywords'))
                ->bind(7, $this->getPost('og_image'))->bind(8, $this->getPost('status', 'draft'))
                ->bind(9, $id)->execute();
            showSuccess('Page updated successfully');
            redirect('cms/pages');
        }
        $this->viewData['page'] = $page;
        $this->viewData['page_title'] = 'Edit Page';
        $this->adminView('cms/page_form');
    }

    public function pageDelete($id) {
        $this->db->query("UPDATE cms_pages SET deleted_at = NOW() WHERE id = ?")->bind(1, $id)->execute();
        if (isAjaxRequest()) jsonSuccess(null, 'Page deleted');
        showSuccess('Page deleted');
        redirect('cms/pages');
    }

    public function news() {
        $items = $this->db->query("SELECT n.*, u.full_name as author FROM cms_news n LEFT JOIN users u ON n.created_by = u.id WHERE n.deleted_at IS NULL ORDER BY n.published_at DESC")->resultSet();
        $this->viewData['news'] = $items;
        $this->viewData['page_title'] = 'News Management';
        $this->adminView('cms/news');
    }

    public function newsCreate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $slug = slugify($this->getPost('title'));
            $this->db->query("INSERT INTO cms_news (title, slug, excerpt, content, featured_image, category, is_featured, status, published_at, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)")
                ->bind(1, $this->getPost('title'))->bind(2, $slug)
                ->bind(3, $this->getPost('excerpt'))->bind(4, $this->getPost('content'))
                ->bind(5, $this->getPost('featured_image'))->bind(6, $this->getPost('category'))
                ->bind(7, $this->getPost('is_featured', 0))->bind(8, $this->getPost('status', 'draft'))
                ->bind(9, Session::userId())->execute();
            showSuccess('News created successfully');
            redirect('cms/news');
        }
        $this->viewData['page_title'] = 'Create News';
        $this->adminView('cms/news_form');
    }

    public function newsEdit($id) {
        $item = $this->db->query("SELECT * FROM cms_news WHERE id = ?")->bind(1, $id)->single();
        if (!$item) { showError('News not found'); redirect('cms/news'); }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->db->query("UPDATE cms_news SET title=?, excerpt=?, content=?, featured_image=?, category=?, is_featured=?, status=? WHERE id=?")
                ->bind(1, $this->getPost('title'))->bind(2, $this->getPost('excerpt'))
                ->bind(3, $this->getPost('content'))->bind(4, $this->getPost('featured_image'))
                ->bind(5, $this->getPost('category'))->bind(6, $this->getPost('is_featured', 0))
                ->bind(7, $this->getPost('status', 'draft'))->bind(8, $id)->execute();
            showSuccess('News updated');
            redirect('cms/news');
        }
        $this->viewData['news'] = $item;
        $this->viewData['page_title'] = 'Edit News';
        $this->adminView('cms/news_form');
    }

    public function newsDelete($id) {
        $this->db->query("UPDATE cms_news SET deleted_at = NOW() WHERE id = ?")->bind(1, $id)->execute();
        if (isAjaxRequest()) jsonSuccess(null, 'News deleted');
        showSuccess('News deleted');
        redirect('cms/news');
    }

    public function events() {
        $items = $this->db->query("SELECT e.*, u.full_name as creator FROM cms_events e LEFT JOIN users u ON e.created_by = u.id ORDER BY e.start_date DESC")->resultSet();
        $this->viewData['events'] = $items;
        $this->viewData['page_title'] = 'Events Management';
        $this->adminView('cms/events');
    }

    public function eventsCreate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $slug = slugify($this->getPost('title'));
            $this->db->query("INSERT INTO cms_events (title, slug, description, venue, start_date, end_date, is_all_day, category, status, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
                ->bind(1, $this->getPost('title'))->bind(2, $slug)
                ->bind(3, $this->getPost('description'))->bind(4, $this->getPost('venue'))
                ->bind(5, $this->getPost('start_date'))->bind(6, $this->getPost('end_date'))
                ->bind(7, $this->getPost('is_all_day', 0))->bind(8, $this->getPost('category'))
                ->bind(9, $this->getPost('status', 'draft'))->bind(10, Session::userId())->execute();
            showSuccess('Event created');
            redirect('cms/events');
        }
        $this->viewData['page_title'] = 'Create Event';
        $this->adminView('cms/event_form');
    }

    public function eventsEdit($id) {
        $item = $this->db->query("SELECT * FROM cms_events WHERE id = ?")->bind(1, $id)->single();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->db->query("UPDATE cms_events SET title=?, description=?, venue=?, start_date=?, end_date=?, is_all_day=?, category=?, status=? WHERE id=?")
                ->bind(1, $this->getPost('title'))->bind(2, $this->getPost('description'))
                ->bind(3, $this->getPost('venue'))->bind(4, $this->getPost('start_date'))
                ->bind(5, $this->getPost('end_date'))->bind(6, $this->getPost('is_all_day', 0))
                ->bind(7, $this->getPost('category'))->bind(8, $this->getPost('status', 'draft'))
                ->bind(9, $id)->execute();
            showSuccess('Event updated');
            redirect('cms/events');
        }
        $this->viewData['event'] = $item;
        $this->viewData['page_title'] = 'Edit Event';
        $this->adminView('cms/event_form');
    }

    public function eventsDelete($id) {
        $this->db->query("DELETE FROM cms_events WHERE id = ?")->bind(1, $id)->execute();
        if (isAjaxRequest()) jsonSuccess(null, 'Event deleted');
        showSuccess('Event deleted');
        redirect('cms/events');
    }

    public function gallery() {
        $items = $this->db->query("SELECT g.*, u.full_name as uploader FROM cms_gallery g LEFT JOIN users u ON g.created_by = u.id ORDER BY g.created_at DESC")->resultSet();
        $this->viewData['gallery'] = $items;
        $this->viewData['page_title'] = 'Gallery Management';
        $this->adminView('cms/gallery');
    }

    public function galleryUpload() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['file']['name'])) {
            $result = uploadFile($_FILES['file'], dirname(__DIR__) . '/uploads/gallery/', ['jpg','jpeg','png','gif','webp','mp4','avi']);
            if ($result['success']) {
                $this->db->query("INSERT INTO cms_gallery (title, slug, type, file_path, thumbnail_path, status, created_by) VALUES (?, ?, 'image', ?, ?, 'published', ?)")
                    ->bind(1, $this->getPost('title', $result['filename']))
                    ->bind(2, time())
                    ->bind(3, 'uploads/gallery/' . $result['filename'])
                    ->bind(4, 'uploads/gallery/' . $result['filename'])
                    ->bind(5, Session::userId())->execute();
                if (isAjaxRequest()) jsonSuccess(['id' => $this->db->lastInsertId(), 'path' => 'uploads/gallery/' . $result['filename']], 'Uploaded');
                showSuccess('File uploaded');
            } else {
                if (isAjaxRequest()) jsonError($result['message']);
                showError($result['message']);
            }
            redirect('cms/gallery');
        }
        $this->viewData['page_title'] = 'Upload Gallery';
        $this->adminView('cms/gallery_upload');
    }

    public function galleryDelete($id) {
        $item = $this->db->query("SELECT * FROM cms_gallery WHERE id = ?")->bind(1, $id)->single();
        if ($item) {
            deleteFile(dirname(__DIR__) . '/' . $item->file_path);
            $this->db->query("DELETE FROM cms_gallery WHERE id = ?")->bind(1, $id)->execute();
        }
        if (isAjaxRequest()) jsonSuccess(null, 'Deleted');
        showSuccess('Gallery item deleted');
        redirect('cms/gallery');
    }

    public function menus() {
        $menus = $this->db->query("SELECT * FROM cms_menus ORDER BY name")->resultSet();
        $this->viewData['menus'] = $menus;
        $this->viewData['page_title'] = 'Menu Management';
        $this->adminView('cms/menus');
    }

    public function menusBuild($id) {
        $menu = $this->db->query("SELECT * FROM cms_menus WHERE id = ?")->bind(1, $id)->single();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->db->query("INSERT INTO cms_menu_items (menu_id, parent_id, title, url, page_id, target, icon, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
                ->bind(1, $id)->bind(2, $this->getPost('parent_id'))
                ->bind(3, $this->getPost('title'))->bind(4, $this->getPost('url'))
                ->bind(5, $this->getPost('page_id'))->bind(6, $this->getPost('target', '_self'))
                ->bind(7, $this->getPost('icon'))->bind(8, $this->getPost('sort_order', 0))->execute();
            showSuccess('Menu item added');
            redirect('cms/menus-build/' . $id);
        }
        $this->viewData['menu'] = $menu;
        $this->viewData['items'] = $this->db->query("SELECT * FROM cms_menu_items WHERE menu_id = ? ORDER BY sort_order")->bind(1, $id)->resultSet();
        $this->viewData['pages'] = $this->db->query("SELECT id, title FROM cms_pages WHERE status = 'published' ORDER BY title")->resultSet();
        $this->viewData['page_title'] = 'Build Menu';
        $this->adminView('cms/menu_build');
    }

    public function enquiries() {
        $items = $this->db->query("SELECT * FROM cms_enquiries ORDER BY is_read ASC, created_at DESC")->resultSet();
        $this->viewData['enquiries'] = $items;
        $this->viewData['page_title'] = 'Enquiries';
        $this->adminView('cms/enquiries');
    }

    public function enquiriesRead($id) {
        $this->db->query("UPDATE cms_enquiries SET is_read = 1 WHERE id = ?")->bind(1, $id)->execute();
        if (isAjaxRequest()) jsonSuccess(null, 'Marked as read');
        redirect('cms/enquiries');
    }

    public function testimonials() {
        $items = $this->db->query("SELECT * FROM cms_testimonials ORDER BY sort_order")->resultSet();
        $this->viewData['testimonials'] = $items;
        $this->viewData['page_title'] = 'Testimonials';
        $this->adminView('cms/testimonials');
    }

    public function testimonialsCreate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->db->query("INSERT INTO cms_testimonials (name, designation, content, photo, rating, sort_order) VALUES (?, ?, ?, ?, ?, ?)")
                ->bind(1, $this->getPost('name'))->bind(2, $this->getPost('designation'))
                ->bind(3, $this->getPost('content'))->bind(4, $this->getPost('photo'))
                ->bind(5, $this->getPost('rating', 5))->bind(6, $this->getPost('sort_order', 0))->execute();
            showSuccess('Testimonial added');
            redirect('cms/testimonials');
        }
        $this->viewData['page_title'] = 'Add Testimonial';
        $this->adminView('cms/testimonial_form');
    }

    public function testimonialsDelete($id) {
        $this->db->query("DELETE FROM cms_testimonials WHERE id = ?")->bind(1, $id)->execute();
        showSuccess('Testimonial deleted');
        redirect('cms/testimonials');
    }
}
