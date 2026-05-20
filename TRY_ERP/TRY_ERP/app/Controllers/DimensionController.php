<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class DimensionController extends Controller
{
    public function index()
    {
        $dimensions = $this->db->query("
            SELECT d.*, COUNT(dv.id) as value_count
            FROM dimensions d
            LEFT JOIN dimension_values dv ON d.id = dv.dimension_id
            GROUP BY d.id
            ORDER BY d.sort_order
        ")->fetchAll();

        $this->render('settings.dimensions', ['dimensions' => $dimensions]);
    }

    public function store()
    {
        $action = $this->getPost('action', 'create_dimension');

        if ($action === 'create_dimension') {
            $this->db->query("INSERT INTO dimensions (name, code, description, is_mandatory, sort_order, created_by) VALUES (?, ?, ?, ?, ?, ?)", [
                $this->getPost('name'),
                $this->getPost('code'),
                $this->getPost('description'),
                $this->getPost('is_mandatory', 0),
                $this->getPost('sort_order', 0),
                Auth::getInstance()->id(),
            ]);
            $this->setFlash('success', 'Dimension created successfully');
        } elseif ($action === 'create_value') {
            $this->db->query("INSERT INTO dimension_values (dimension_id, name, code, parent_id, created_by) VALUES (?, ?, ?, ?, ?)", [
                $this->getPost('dimension_id'),
                $this->getPost('name'),
                $this->getPost('code'),
                $this->getPost('parent_id') ?: null,
                Auth::getInstance()->id(),
            ]);
            $this->setFlash('success', 'Dimension value added');
        }

        $this->redirect('/dimensions');
    }
}
