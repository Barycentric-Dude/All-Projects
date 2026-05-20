<?php
class PagesController extends Controller
{
    private Page $pageModel;

    public function __construct()
    {
        $this->pageModel = new Page();
    }

    public function index(): void
    {
        $this->requireAuth();
        $pages = $this->pageModel->getAllWithAuthor();
        echo $this->view('admin/pages/index', ['pages' => $pages], 'admin');
    }

    public function create(): void
    {
        $this->requireAuth();
        echo $this->view('admin/pages/create', [], 'admin');
    }

    public function store(): void
    {
        $this->requireAuth();

        $title = $_POST['title'] ?? '';
        $slug = !empty($_POST['slug']) ? $_POST['slug'] : $this->pageModel->generateSlug($title);

        $data = [
            'title' => Security::sanitize($title),
            'slug' => Security::sanitize($slug),
            'content' => $_POST['content'] ?? '',
            'meta_title' => Security::sanitize($_POST['meta_title'] ?? ''),
            'meta_description' => Security::sanitize($_POST['meta_description'] ?? ''),
            'status' => $_POST['status'] ?? 'draft',
            'author_id' => Auth::id(),
        ];

        $validation = $this->validate($data, [
            'title' => 'required|min:3',
            'slug' => 'required|unique:pages,slug',
        ]);

        if ($validation['fails']) {
            Session::flash('error', $validation['errors'][array_key_first($validation['errors'])][0]);
            $this->redirect('admin/pages/create');
        }

        $pageId = $this->pageModel->create($data);
        Logger::logCreate('page', $pageId, "Created page: {$title}");

        Session::flash('success', "Page '{$title}' created successfully");
        $this->redirect('admin/pages');
    }

    public function edit(int $id): void
    {
        $this->requireAuth();
        $page = $this->pageModel->find($id);
        if (!$page) {
            Session::flash('error', 'Page not found');
            $this->redirect('admin/pages');
        }
        echo $this->view('admin/pages/edit', ['page' => $page], 'admin');
    }

    public function update(int $id): void
    {
        $this->requireAuth();

        $page = $this->pageModel->find($id);
        if (!$page) {
            Session::flash('error', 'Page not found');
            $this->redirect('admin/pages');
        }

        $title = $_POST['title'] ?? '';
        $slug = !empty($_POST['slug']) ? $_POST['slug'] : $this->pageModel->generateSlug($title, $id);

        $data = [
            'title' => Security::sanitize($title),
            'slug' => Security::sanitize($slug),
            'content' => $_POST['content'] ?? '',
            'meta_title' => Security::sanitize($_POST['meta_title'] ?? ''),
            'meta_description' => Security::sanitize($_POST['meta_description'] ?? ''),
            'status' => $_POST['status'] ?? 'draft',
        ];

        $validation = $this->validate($data, [
            'title' => 'required|min:3',
            'slug' => "required|unique:pages,slug,{$id}",
        ]);

        if ($validation['fails']) {
            Session::flash('error', $validation['errors'][array_key_first($validation['errors'])][0]);
            $this->redirect("admin/pages/edit/{$id}");
        }

        $this->pageModel->update($id, $data);
        Logger::logUpdate('page', $id, "Updated page: {$title}");

        Session::flash('success', "Page '{$title}' updated successfully");
        $this->redirect('admin/pages');
    }

    public function delete(int $id): void
    {
        $this->requireAuth();

        $page = $this->pageModel->find($id);
        if (!$page) {
            Session::flash('error', 'Page not found');
            $this->redirect('admin/pages');
        }

        $this->pageModel->delete($id);
        Logger::logDelete('page', $id, "Deleted page: {$page['title']}");

        Session::flash('success', 'Page deleted successfully');
        $this->redirect('admin/pages');
    }
}
