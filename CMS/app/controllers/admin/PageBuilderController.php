<?php
class PageBuilderController extends Controller
{
    private Page $pageModel;
    private PageComponent $pageComponentModel;

    public function __construct()
    {
        $this->pageModel = new Page();
        $this->pageComponentModel = new PageComponent();
    }

    public function index(int $pageId): void
    {
        $this->requireAuth();

        $page = $this->pageModel->find($pageId);
        if (!$page) {
            Session::flash('error', 'Page not found');
            $this->redirect('admin/pages');
        }

        ComponentRegistry::init();
        $components = ComponentRegistry::getAll();
        $categories = ComponentRegistry::getCategories();

        echo $this->view('admin/page-builder/index', [
            'page' => $page,
            'components' => $components,
            'categories' => $categories,
            'pageTitle' => 'Page Builder - ' . $page['title'],
        ], 'admin');
    }

    public function load(int $pageId): void
    {
        $this->requireAuth();

        $tree = $this->pageComponentModel->getTree($pageId);
        $tree = $this->addRenderedHtml($tree);

        $this->json(['components' => $tree]);
    }

    public function save(int $pageId): void
    {
        $this->requireAuth();

        $input = json_decode(file_get_contents('php://input'), true);
        $components = $input['components'] ?? [];

        $this->pageComponentModel->saveComponents($pageId, $components);
        Logger::logUpdate('page', $pageId, "Updated page layout via builder");

        $this->json(['success' => true]);
    }

    public function preview(): void
    {
        $this->requireAuth();

        $input = json_decode(file_get_contents('php://input'), true);
        $type = $input['type'] ?? '';
        $data = $input['data'] ?? [];

        $html = ComponentRenderer::renderPreview($type, $data);

        $this->json(['html' => $html]);
    }

    private function addRenderedHtml(array $components): array
    {
        foreach ($components as &$comp) {
            $comp['type'] = $comp['component_type'];
            $comp['data'] = $comp['component_data'];
            $comp['html'] = ComponentRenderer::renderPreview($comp['type'], $comp['data']);
            if (!empty($comp['children'])) {
                $comp['children'] = $this->addRenderedHtml($comp['children']);
            }
        }
        return $components;
    }
}
