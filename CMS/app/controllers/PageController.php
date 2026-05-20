<?php
class PageController extends Controller
{
    public function show(string $slug): void
    {
        $pageModel = new Page();
        $page = $pageModel->findBySlug($slug);

        if (!$page || $page['status'] !== 'published') {
            http_response_code(404);
            echo '<h1>Page Not Found</h1>';
            exit;
        }

        $pageComponentModel = new PageComponent();
        $components = $pageComponentModel->getTree($page['id']);

        $pageTitle = $page['meta_title'] ?: $page['title'];
        $metaDescription = $page['meta_description'] ?? '';

        echo $this->view('frontend/page', [
            'page' => $page,
            'components' => $components,
            'pageTitle' => $pageTitle,
            'metaDescription' => $metaDescription,
        ]);
    }
}
