<?php
require_once __DIR__ . '/BaseController.php';

class QuestionsController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index()
    {
        $pageTitle = 'Question Bank';
        $conditions = ['q.deleted_at IS NULL'];
        $params = [];

        if ($subjectId = $this->getGet('subject_id')) {
            $conditions[] = 'q.subject_id = ?';
            $params[] = $subjectId;
        }
        if ($chapterId = $this->getGet('chapter_id')) {
            $conditions[] = 'q.chapter_id = ?';
            $params[] = $chapterId;
        }
        if ($type = $this->getGet('type')) {
            $conditions[] = 'q.question_type = ?';
            $params[] = $type;
        }
        if ($difficulty = $this->getGet('difficulty')) {
            $conditions[] = 'q.difficulty = ?';
            $params[] = $difficulty;
        }
        if ($search = $this->getGet('search')) {
            $conditions[] = 'q.question_text LIKE ?';
            $params[] = "%{$search}%";
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM questions q WHERE {$where}";
        $query = "SELECT q.*, s.name as subject_name, c.name as chapter_name,
            (SELECT COUNT(*) FROM assignment_questions aq WHERE aq.question_id = q.id) as usage_count
            FROM questions q
            LEFT JOIN subjects s ON q.subject_id = s.id
            LEFT JOIN chapters c ON q.chapter_id = c.id
            WHERE {$where} ORDER BY q.created_at DESC";

        $result = $this->paginate($query, $countQuery, $params);
        $questions = $result['items'];
        $pagination = $result['pagination'];

        $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $this->adminView('questions/index', compact('pageTitle', 'questions', 'pagination', 'subjects', 'subjectId', 'chapterId', 'type', 'difficulty', 'search'));
    }

    public function create()
    {
        $pageTitle = 'Add Question';
        $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $data = [];
        $this->adminView('questions/form', compact('pageTitle', 'subjects', 'data'));
    }

    public function store()
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $validator = new Validator();
        $rules = [
            'subject_id' => 'required|integer',
            'chapter_id' => 'required|integer',
            'question_type' => 'required|in:mcq,true_false,descriptive,numerical',
            'question_text' => 'required',
            'difficulty' => 'required|in:easy,medium,hard',
            'marks' => 'required|numeric|min:0|max:1000',
            'negative_marks' => 'numeric|min:0',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            if (isAjaxRequest()) {
                $this->jsonValidationError($validator->errorList());
            }
            setOld($data);
            showError('Please fix the errors below.');
            $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
            $this->adminView('questions/form', compact('pageTitle', 'subjects', 'data'));
            return;
        }

        $subject = $this->db->query("SELECT id FROM subjects WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $data['subject_id'])->single();
        if (!$subject) {
            showError('Subject not found');
            redirect('questions');
        }

        $chapter = $this->db->query("SELECT id FROM chapters WHERE id = ? AND subject_id = ? AND deleted_at IS NULL")
            ->bind(1, $data['chapter_id'])->bind(2, $data['subject_id'])->single();
        if (!$chapter) {
            showError('Chapter not found for selected subject');
            redirect('questions/create');
        }

        $options = null;
        $correctAnswer = null;
        if ($data['question_type'] === 'mcq') {
            $options = json_encode([
                'A' => $data['option_a'] ?? '',
                'B' => $data['option_b'] ?? '',
                'C' => $data['option_c'] ?? '',
                'D' => $data['option_d'] ?? '',
            ]);
            $correctAnswer = $data['correct_answer'] ?? null;
            if (!$correctAnswer || !in_array($correctAnswer, ['A', 'B', 'C', 'D'])) {
                showError('Please select the correct answer');
                $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('questions/form', compact('pageTitle', 'subjects', 'data'));
                return;
            }
        } elseif ($data['question_type'] === 'true_false') {
            $options = json_encode([
                'True' => 'True',
                'False' => 'False',
            ]);
            $correctAnswer = $data['correct_answer'] ?? null;
            if (!$correctAnswer || !in_array($correctAnswer, ['True', 'False'])) {
                showError('Please select the correct answer');
                $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('questions/form', compact('pageTitle', 'subjects', 'data'));
                return;
            }
        } elseif ($data['question_type'] === 'descriptive') {
            $correctAnswer = $data['model_answer'] ?? null;
        } elseif ($data['question_type'] === 'numerical') {
            $correctAnswer = $data['correct_value'] ?? null;
            if ($correctAnswer === '' || $correctAnswer === null) {
                showError('Please enter the correct numerical value');
                $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('questions/form', compact('pageTitle', 'subjects', 'data'));
                return;
            }
        }

        try {
            $this->db->query("INSERT INTO questions (subject_id, chapter_id, question_type, question_text, options, correct_answer, difficulty, marks, negative_marks, explanation, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())")
                ->bind(1, $data['subject_id'])
                ->bind(2, $data['chapter_id'])
                ->bind(3, $data['question_type'])
                ->bind(4, $data['question_text'])
                ->bind(5, $options)
                ->bind(6, $correctAnswer)
                ->bind(7, $data['difficulty'])
                ->bind(8, $data['marks'])
                ->bind(9, $data['negative_marks'] ?? 0)
                ->bind(10, $data['explanation'] ?? null)
                ->bind(11, $this->viewData['user_id'])
                ->execute();

            $questionId = $this->db->lastInsertId();
            Audit::log('create', 'questions', $questionId, "Created {$data['question_type']} question");

            if (isAjaxRequest()) {
                $this->jsonSuccess(['id' => $questionId], 'Question created successfully');
            }
            showSuccess('Question created successfully');
            redirect('questions');
        } catch (Exception $e) {
            showError('Failed to create question: ' . $e->getMessage());
            $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
            $this->adminView('questions/form', compact('pageTitle', 'subjects', 'data'));
        }
    }

    public function edit($id)
    {
        $pageTitle = 'Edit Question';
        $question = $this->db->query("SELECT * FROM questions WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$question) {
            showError('Question not found');
            redirect('questions');
        }

        $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();

        if (Security::checkRequestMethod('POST')) {
            if (!$this->validateCSRF()) return;

            $validator = new Validator();
            $rules = [
                'subject_id' => 'required|integer',
                'chapter_id' => 'required|integer',
                'question_type' => 'required|in:mcq,true_false,descriptive,numerical',
                'question_text' => 'required',
                'difficulty' => 'required|in:easy,medium,hard',
                'marks' => 'required|numeric|min:0|max:1000',
                'negative_marks' => 'numeric|min:0',
            ];

            $data = $this->getPost();
            if (!$validator->validate($data, $rules)) {
                setOld($data);
                showError('Please fix the errors below.');
                $this->adminView('questions/form', compact('pageTitle', 'question', 'subjects', 'data'));
                return;
            }

            $options = $question->options;
            $correctAnswer = $question->correct_answer;
            if ($data['question_type'] === 'mcq') {
                $options = json_encode([
                    'A' => $data['option_a'] ?? '',
                    'B' => $data['option_b'] ?? '',
                    'C' => $data['option_c'] ?? '',
                    'D' => $data['option_d'] ?? '',
                ]);
                $correctAnswer = $data['correct_answer'] ?? null;
                if (!$correctAnswer || !in_array($correctAnswer, ['A', 'B', 'C', 'D'])) {
                    showError('Please select the correct answer');
                    $this->adminView('questions/form', compact('pageTitle', 'question', 'subjects', 'data'));
                    return;
                }
            } elseif ($data['question_type'] === 'true_false') {
                $options = json_encode(['True' => 'True', 'False' => 'False']);
                $correctAnswer = $data['correct_answer'] ?? null;
                if (!$correctAnswer || !in_array($correctAnswer, ['True', 'False'])) {
                    showError('Please select the correct answer');
                    $this->adminView('questions/form', compact('pageTitle', 'question', 'subjects', 'data'));
                    return;
                }
            } elseif ($data['question_type'] === 'descriptive') {
                $correctAnswer = $data['model_answer'] ?? null;
            } elseif ($data['question_type'] === 'numerical') {
                $correctAnswer = $data['correct_value'] ?? null;
                if ($correctAnswer === '' || $correctAnswer === null) {
                    showError('Please enter the correct numerical value');
                    $this->adminView('questions/form', compact('pageTitle', 'question', 'subjects', 'data'));
                    return;
                }
            }

            try {
                $this->db->query("UPDATE questions SET subject_id = ?, chapter_id = ?, question_type = ?, question_text = ?, options = ?, correct_answer = ?, difficulty = ?, marks = ?, negative_marks = ?, explanation = ?, updated_at = NOW() WHERE id = ?")
                    ->bind(1, $data['subject_id'])
                    ->bind(2, $data['chapter_id'])
                    ->bind(3, $data['question_type'])
                    ->bind(4, $data['question_text'])
                    ->bind(5, $options)
                    ->bind(6, $correctAnswer)
                    ->bind(7, $data['difficulty'])
                    ->bind(8, $data['marks'])
                    ->bind(9, $data['negative_marks'] ?? 0)
                    ->bind(10, $data['explanation'] ?? null)
                    ->bind(11, $id)
                    ->execute();

                Audit::log('update', 'questions', $id, 'Updated question');
                showSuccess('Question updated successfully');
                redirect('questions');
            } catch (Exception $e) {
                showError('Failed to update question: ' . $e->getMessage());
                $this->adminView('questions/form', compact('pageTitle', 'question', 'subjects', 'data'));
            }
            return;
        }

        $data = [];
        $this->adminView('questions/form', compact('pageTitle', 'question', 'subjects', 'data'));
    }

    public function update($id)
    {
        $this->edit($id);
    }

    public function delete($id)
    {
        if (!$this->validateCSRF()) return;

        $question = $this->db->query("SELECT * FROM questions WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$question) {
            if (isAjaxRequest()) {
                $this->jsonError('Question not found');
            }
            showError('Question not found');
            redirect('questions');
        }

        try {
            $this->db->query("UPDATE questions SET deleted_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();

            Audit::log('delete', 'questions', $id, 'Soft deleted question');

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Question deleted successfully');
            }
            showSuccess('Question deleted successfully');
            redirect('questions');
        } catch (Exception $e) {
            $msg = 'Failed to delete question: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('questions');
        }
    }

    public function import()
    {
        $pageTitle = 'Import Questions';

        if (Security::checkRequestMethod('POST')) {
            if (!$this->validateCSRF()) return;

            if (!isset($_FILES['import_file']) || $_FILES['import_file']['error'] !== UPLOAD_ERR_OK) {
                showError('Please upload a valid CSV or Excel file');
                $this->adminView('questions/import', compact('pageTitle'));
                return;
            }

            $file = $_FILES['import_file'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, ['csv', 'xls', 'xlsx'])) {
                showError('Only CSV and Excel files are supported');
                $this->adminView('questions/import', compact('pageTitle'));
                return;
            }

            $imported = 0;
            $errors = [];

            try {
                if ($ext === 'csv') {
                    $handle = fopen($file['tmp_name'], 'r');
                    $header = fgetcsv($handle);
                    $rowNum = 1;
                    while (($row = fgetcsv($handle)) !== false) {
                        $rowNum++;
                        $data = array_combine($header, $row);
                        try {
                            $this->importQuestionRow($data);
                            $imported++;
                        } catch (Exception $e) {
                            $errors[] = "Row {$rowNum}: {$e->getMessage()}";
                        }
                    }
                    fclose($handle);
                } else {
                    require_once dirname(__DIR__) . '/libs/PhpSpreadsheet/autoload.php';
                    $reader = $ext === 'xlsx'
                        ? new PhpOffice\PhpSpreadsheet\Reader\Xlsx()
                        : new PhpOffice\PhpSpreadsheet\Reader\Xls();
                    $spreadsheet = $reader->load($file['tmp_name']);
                    $worksheet = $spreadsheet->getActiveSheet();
                    $rows = $worksheet->toArray();
                    $header = array_shift($rows);
                    foreach ($rows as $index => $row) {
                        $rowNum = $index + 2;
                        $data = array_combine($header, $row);
                        try {
                            $this->importQuestionRow($data);
                            $imported++;
                        } catch (Exception $e) {
                            $errors[] = "Row {$rowNum}: {$e->getMessage()}";
                        }
                    }
                }

                if ($imported > 0) {
                    Audit::log('import', 'questions', 0, "Imported {$imported} questions");
                }

                if (!empty($errors)) {
                    $errorMsg = 'Imported ' . $imported . ' questions with ' . count($errors) . ' errors.';
                    showWarning($errorMsg);
                    Session::set('import_errors', $errors);
                } else {
                    showSuccess("Successfully imported {$imported} questions");
                }
                redirect('questions');
            } catch (Exception $e) {
                showError('Import failed: ' . $e->getMessage());
                $this->adminView('questions/import', compact('pageTitle'));
            }
            return;
        }

        $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $this->adminView('questions/import', compact('pageTitle', 'subjects'));
    }

    private function importQuestionRow($data)
    {
        $required = ['subject_name', 'chapter_name', 'question_text', 'question_type', 'difficulty', 'marks'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new Exception("Missing required field: {$field}");
            }
        }

        $subject = $this->db->query("SELECT id FROM subjects WHERE name = ? AND deleted_at IS NULL")
            ->bind(1, $data['subject_name'])->single();
        if (!$subject) {
            throw new Exception("Subject not found: {$data['subject_name']}");
        }

        $chapter = $this->db->query("SELECT id FROM chapters WHERE name = ? AND subject_id = ? AND deleted_at IS NULL")
            ->bind(1, $data['chapter_name'])->bind(2, $subject->id)->single();
        if (!$chapter) {
            throw new Exception("Chapter not found: {$data['chapter_name']} for subject {$data['subject_name']}");
        }

        $type = strtolower($data['question_type']);
        if (!in_array($type, ['mcq', 'true_false', 'descriptive', 'numerical'])) {
            throw new Exception("Invalid question type: {$data['question_type']}");
        }

        $difficulty = strtolower($data['difficulty']);
        if (!in_array($difficulty, ['easy', 'medium', 'hard'])) {
            throw new Exception("Invalid difficulty: {$data['difficulty']}");
        }

        $options = null;
        $correctAnswer = null;
        if ($type === 'mcq') {
            if (empty($data['option_a']) || empty($data['option_b']) || empty($data['correct_answer'])) {
                throw new Exception('MCQ requires options A, B and correct_answer');
            }
            $options = json_encode([
                'A' => $data['option_a'] ?? '',
                'B' => $data['option_b'] ?? '',
                'C' => $data['option_c'] ?? '',
                'D' => $data['option_d'] ?? '',
            ]);
            $correctAnswer = $data['correct_answer'];
        } elseif ($type === 'true_false') {
            $options = json_encode(['True' => 'True', 'False' => 'False']);
            $correctAnswer = $data['correct_answer'] ?? null;
            if (!in_array($correctAnswer, ['True', 'False'])) {
                throw new Exception('True/False requires correct_answer as True or False');
            }
        } elseif ($type === 'numerical') {
            $correctAnswer = $data['correct_answer'] ?? null;
            if ($correctAnswer === null || $correctAnswer === '') {
                throw new Exception('Numerical question requires correct_answer');
            }
        } elseif ($type === 'descriptive') {
            $correctAnswer = $data['model_answer'] ?? null;
        }

        $this->db->query("INSERT INTO questions (subject_id, chapter_id, question_type, question_text, options, correct_answer, difficulty, marks, negative_marks, explanation, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())")
            ->bind(1, $subject->id)
            ->bind(2, $chapter->id)
            ->bind(3, $type)
            ->bind(4, $data['question_text'])
            ->bind(5, $options)
            ->bind(6, $correctAnswer)
            ->bind(7, $difficulty)
            ->bind(8, $data['marks'])
            ->bind(9, $data['negative_marks'] ?? 0)
            ->bind(10, $data['explanation'] ?? null)
            ->bind(11, $this->viewData['user_id'])
            ->execute();
    }

    public function export($subjectId = null)
    {
        $conditions = ['q.deleted_at IS NULL'];
        $params = [];

        if ($subjectId) {
            $conditions[] = 'q.subject_id = ?';
            $params[] = $subjectId;
        }

        $where = implode(' AND ', $conditions);

        $questions = $this->db->query("
            SELECT q.*, s.name as subject_name, c.name as chapter_name
            FROM questions q
            LEFT JOIN subjects s ON q.subject_id = s.id
            LEFT JOIN chapters c ON q.chapter_id = c.id
            WHERE {$where} ORDER BY s.name, c.chapter_number, q.id
        ")->resultSet();

        $filename = 'question_bank_' . date('Y-m-d_His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($output, [
            'subject_name', 'chapter_name', 'question_type', 'question_text',
            'option_a', 'option_b', 'option_c', 'option_d',
            'correct_answer', 'difficulty', 'marks', 'negative_marks', 'explanation'
        ]);

        foreach ($questions as $q) {
            $options = json_decode($q->options, true);
            fputcsv($output, [
                $q->subject_name,
                $q->chapter_name,
                $q->question_type,
                $q->question_text,
                $options['A'] ?? '',
                $options['B'] ?? '',
                $options['C'] ?? '',
                $options['D'] ?? '',
                $q->correct_answer,
                $q->difficulty,
                $q->marks,
                $q->negative_marks ?? 0,
                $q->explanation ?? '',
            ]);
        }

        fclose($output);
        exit;
    }

    public function getBySubject($subjectId)
    {
        $chapterId = $this->getGet('chapter_id');
        $type = $this->getGet('type');

        $conditions = ['q.deleted_at IS NULL', 'q.subject_id = ?'];
        $params = [$subjectId];

        if ($chapterId) {
            $conditions[] = 'q.chapter_id = ?';
            $params[] = $chapterId;
        }
        if ($type) {
            $conditions[] = 'q.question_type = ?';
            $params[] = $type;
        }

        $where = implode(' AND ', $conditions);
        $questions = $this->db->query("
            SELECT q.id, q.question_type, q.question_text, q.difficulty, q.marks, q.options,
                   c.name as chapter_name
            FROM questions q
            LEFT JOIN chapters c ON q.chapter_id = c.id
            WHERE {$where}
            ORDER BY c.chapter_number, q.id
        ")->resultSet();

        $this->jsonSuccess($questions);
    }
}
