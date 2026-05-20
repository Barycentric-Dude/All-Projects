<?php
require_once __DIR__ . '/BaseController.php';

class OnlineExamsController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index()
    {
        $pageTitle = 'Online Exams';

        $conditions = ['oe.deleted_at IS NULL'];
        $params = [];

        if ($search = $this->getGet('search')) {
            $conditions[] = 'oe.title LIKE ?';
            $params[] = "%{$search}%";
        }
        if (($status = $this->getGet('status')) !== '') {
            $conditions[] = 'oe.is_active = ?';
            $params[] = $status === 'active' ? 1 : 0;
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM online_exams oe WHERE {$where}";
        $query = "SELECT oe.*,
            (SELECT COUNT(*) FROM online_exam_questions oeq WHERE oeq.online_exam_id = oe.id) as question_count,
            (SELECT COUNT(*) FROM online_exam_attempts oea WHERE oea.online_exam_id = oe.id) as attempt_count
            FROM online_exams oe
            WHERE {$where} ORDER BY oe.created_at DESC";

        $result = $this->paginate($query, $countQuery, $params);
        $exams = $result['items'];
        $pagination = $result['pagination'];

        $this->adminView('online_exams/index', compact('pageTitle', 'exams', 'pagination', 'status', 'search'));
    }

    public function create()
    {
        $pageTitle = 'Create Online Exam';
        $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $data = [];
        $this->adminView('online_exams/form', compact('pageTitle', 'subjects', 'data'));
    }

    public function store()
    {
        if (!Security::checkRequestMethod('POST')) {
            showError('Invalid request method');
            redirect('online-exams/create');
        }
        if (!$this->validateCSRF()) return;

        $validator = new Validator();
        $rules = [
            'title' => 'required|max:300',
            'duration_minutes' => 'required|integer|min:1|max:600',
            'pass_marks' => 'required|numeric|min:0',
            'max_marks' => 'required|numeric|min:1',
            'valid_from' => 'required',
            'valid_to' => 'required',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            setOld($data);
            showError('Please fix the errors below.');
            $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
            $this->adminView('online_exams/form', compact('pageTitle', 'subjects', 'data'));
            return;
        }

        try {
            $totalQuestions = 0;
            $maxMarks = 0;
            $questionIds = $this->getPost('question_ids', []);

            if (!empty($questionIds)) {
                $totalQuestions = count($questionIds);
                $marksSum = $this->db->query("SELECT COALESCE(SUM(marks), 0) as total FROM question_bank WHERE id IN (" . implode(',', array_fill(0, count($questionIds), '?')) . ") AND deleted_at IS NULL")
                    ->resultSet($questionIds);
                $maxMarks = $marksSum[0]->total ?? 0;
            }

            $this->db->beginTransaction();

            $this->db->query("INSERT INTO online_exams (title, description, duration_minutes, total_questions, max_marks, pass_marks, shuffle_questions, shuffle_options, allow_review, show_result, negative_marking, random_question_count, valid_from, valid_to, is_active, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, NOW(), NOW())")
                ->bind(1, $data['title'])
                ->bind(2, $data['description'] ?? null)
                ->bind(3, $data['duration_minutes'])
                ->bind(4, $totalQuestions)
                ->bind(5, $data['max_marks'])
                ->bind(6, $data['pass_marks'])
                ->bind(7, $data['shuffle_questions'] ?? 1)
                ->bind(8, $data['shuffle_options'] ?? 1)
                ->bind(9, $data['allow_review'] ?? 0)
                ->bind(10, $data['show_result'] ?? 0)
                ->bind(11, $data['negative_marking'] ?? 0)
                ->bind(12, $data['random_question_count'] ?? null)
                ->bind(13, $data['valid_from'])
                ->bind(14, $data['valid_to'])
                ->bind(15, $this->viewData['user_id'])
                ->execute();

            $examId = $this->db->lastInsertId();

            if (!empty($questionIds)) {
                $sortOrder = 0;
                foreach ($questionIds as $qbId) {
                    $qb = $this->db->query("SELECT * FROM question_bank WHERE id = ? AND deleted_at IS NULL")
                        ->bind(1, $qbId)->single();

                    if (!$qb) continue;

                    $this->db->query("INSERT INTO online_exam_questions (online_exam_id, question_bank_id, question, question_type, options, correct_answer, marks, negative_marks, sort_order, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())")
                        ->bind(1, $examId)
                        ->bind(2, $qb->id)
                        ->bind(3, $qb->question_text)
                        ->bind(4, $qb->question_type)
                        ->bind(5, $qb->options)
                        ->bind(6, $qb->correct_answer)
                        ->bind(7, $qb->marks)
                        ->bind(8, $qb->negative_marks)
                        ->bind(9, $sortOrder++)
                        ->execute();
                }
            }

            $this->db->query("UPDATE online_exams SET total_questions = ?, max_marks = ? WHERE id = ?")
                ->bind(1, $totalQuestions)
                ->bind(2, $data['max_marks'])
                ->bind(3, $examId)
                ->execute();

            Audit::log('create', 'online_exams', $examId, "Created online exam {$data['title']}");
            $this->db->commit();

            showSuccess('Online exam created successfully');
            redirect('online-exams');
        } catch (Exception $e) {
            $this->db->rollback();
            showError('Failed to create online exam: ' . $e->getMessage());
            $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
            $this->adminView('online_exams/form', compact('pageTitle', 'subjects', 'data'));
        }
    }

    public function edit($id)
    {
        $pageTitle = 'Edit Online Exam';
        $exam = $this->db->query("SELECT * FROM online_exams WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$exam) {
            showError('Online exam not found');
            redirect('online-exams');
        }

        $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $selectedQuestions = $this->db->query("SELECT oeq.*, qb.id as question_bank_id FROM online_exam_questions oeq LEFT JOIN question_bank qb ON oeq.question_bank_id = qb.id WHERE oeq.online_exam_id = ? ORDER BY oeq.sort_order")
            ->bind(1, $id)->resultSet();

        if (Security::checkRequestMethod('POST')) {
            if (!$this->validateCSRF()) return;

            $validator = new Validator();
            $rules = [
                'title' => 'required|max:300',
                'duration_minutes' => 'required|integer|min:1|max:600',
                'pass_marks' => 'required|numeric|min:0',
                'max_marks' => 'required|numeric|min:1',
                'valid_from' => 'required',
                'valid_to' => 'required',
            ];

            $data = $this->getPost();
            if (!$validator->validate($data, $rules)) {
                setOld($data);
                showError('Please fix the errors below.');
                $this->adminView('online_exams/form', compact('pageTitle', 'exam', 'subjects', 'selectedQuestions', 'data'));
                return;
            }

            try {
                $this->db->beginTransaction();

                $this->db->query("UPDATE online_exams SET title = ?, description = ?, duration_minutes = ?, max_marks = ?, pass_marks = ?, shuffle_questions = ?, shuffle_options = ?, allow_review = ?, show_result = ?, negative_marking = ?, random_question_count = ?, valid_from = ?, valid_to = ?, updated_at = NOW() WHERE id = ?")
                    ->bind(1, $data['title'])
                    ->bind(2, $data['description'] ?? null)
                    ->bind(3, $data['duration_minutes'])
                    ->bind(4, $data['max_marks'])
                    ->bind(5, $data['pass_marks'])
                    ->bind(6, $data['shuffle_questions'] ?? 1)
                    ->bind(7, $data['shuffle_options'] ?? 1)
                    ->bind(8, $data['allow_review'] ?? 0)
                    ->bind(9, $data['show_result'] ?? 0)
                    ->bind(10, $data['negative_marking'] ?? 0)
                    ->bind(11, $data['random_question_count'] ?? null)
                    ->bind(12, $data['valid_from'])
                    ->bind(13, $data['valid_to'])
                    ->bind(14, $id)
                    ->execute();

                $questionIds = $this->getPost('question_ids', []);
                $this->db->query("DELETE FROM online_exam_questions WHERE online_exam_id = ?")
                    ->bind(1, $id)->execute();

                $sortOrder = 0;
                foreach ($questionIds as $qbId) {
                    $qb = $this->db->query("SELECT * FROM question_bank WHERE id = ? AND deleted_at IS NULL")
                        ->bind(1, $qbId)->single();
                    if (!$qb) continue;

                    $this->db->query("INSERT INTO online_exam_questions (online_exam_id, question_bank_id, question, question_type, options, correct_answer, marks, negative_marks, sort_order, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())")
                        ->bind(1, $id)
                        ->bind(2, $qb->id)
                        ->bind(3, $qb->question_text)
                        ->bind(4, $qb->question_type)
                        ->bind(5, $qb->options)
                        ->bind(6, $qb->correct_answer)
                        ->bind(7, $qb->marks)
                        ->bind(8, $qb->negative_marks)
                        ->bind(9, $sortOrder++)
                        ->execute();
                }

                $this->db->query("UPDATE online_exams SET total_questions = ?, max_marks = ? WHERE id = ?")
                    ->bind(1, count($questionIds))
                    ->bind(2, $data['max_marks'])
                    ->bind(3, $id)
                    ->execute();

                Audit::log('update', 'online_exams', $id, "Updated online exam {$data['title']}");
                $this->db->commit();

                showSuccess('Online exam updated successfully');
                redirect('online-exams');
            } catch (Exception $e) {
                $this->db->rollback();
                showError('Failed to update online exam: ' . $e->getMessage());
                $this->adminView('online_exams/form', compact('pageTitle', 'exam', 'subjects', 'selectedQuestions', 'data'));
            }
            return;
        }

        $data = [];
        $this->adminView('online_exams/form', compact('pageTitle', 'exam', 'subjects', 'selectedQuestions', 'data'));
    }

    public function update($id)
    {
        $this->edit($id);
    }

    public function delete($id)
    {
        if (!$this->validateCSRF()) return;

        $exam = $this->db->query("SELECT * FROM online_exams WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$exam) {
            if (isAjaxRequest()) {
                $this->jsonError('Online exam not found');
            }
            showError('Online exam not found');
            redirect('online-exams');
        }

        try {
            $this->db->query("UPDATE online_exams SET deleted_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();

            Audit::log('delete', 'online_exams', $id, "Deleted online exam {$exam->title}");

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Online exam deleted successfully');
            }
            showSuccess('Online exam deleted successfully');
            redirect('online-exams');
        } catch (Exception $e) {
            $msg = 'Failed to delete online exam: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('online-exams');
        }
    }

    public function toggleStatus($id)
    {
        if (!$this->validateCSRF()) return;

        $exam = $this->db->query("SELECT * FROM online_exams WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$exam) {
            $this->jsonError('Online exam not found');
            return;
        }

        $newStatus = $exam->is_active ? 0 : 1;
        $this->db->query("UPDATE online_exams SET is_active = ?, updated_at = NOW() WHERE id = ?")
            ->bind(1, $newStatus)->bind(2, $id)->execute();

        Audit::log('toggle_status', 'online_exams', $id, "Toggled online exam status to " . ($newStatus ? 'active' : 'inactive'));

        if (isAjaxRequest()) {
            $this->jsonSuccess(['is_active' => $newStatus], 'Status updated');
        }
        showSuccess('Exam status updated');
        redirect('online-exams');
    }

    public function start($id)
    {
        if (!isStudent()) {
            showError('Access denied');
            redirect('dashboard');
        }

        $exam = $this->db->query("SELECT * FROM online_exams WHERE id = ? AND deleted_at IS NULL AND is_active = 1")
            ->bind(1, $id)->single();

        if (!$exam) {
            showError('Online exam not found or inactive');
            redirect('online-exams/student');
        }

        $now = date('Y-m-d H:i:s');
        if ($now < $exam->valid_from) {
            showError('This exam has not started yet');
            redirect('online-exams/student');
        }
        if ($now > $exam->valid_to) {
            showError('This exam has expired');
            redirect('online-exams/student');
        }

        $student = $this->db->query("SELECT id FROM students WHERE user_id = ? AND deleted_at IS NULL")
            ->bind(1, $this->viewData['user_id'])->single();

        if (!$student) {
            showError('Student profile not found');
            redirect('dashboard');
        }

        $existingAttempt = $this->db->query("SELECT * FROM online_exam_attempts WHERE online_exam_id = ? AND student_id = ?")
            ->bind(1, $id)->bind(2, $student->id)->single();

        if ($existingAttempt) {
            if ($existingAttempt->status === 'in_progress') {
                $pageTitle = $exam->title;
                $questions = $this->db->query("SELECT * FROM online_exam_questions WHERE online_exam_id = ? ORDER BY sort_order")
                    ->bind(1, $id)->resultSet();

                $answers = $this->db->query("SELECT * FROM online_exam_answers WHERE attempt_id = ?")
                    ->bind(1, $existingAttempt->id)->resultSet();
                $answerMap = [];
                foreach ($answers as $a) {
                    $answerMap[$a->question_id] = $a->answer;
                }

                $this->adminView('online_exams/take_exam', compact('pageTitle', 'exam', 'questions', 'attempt' => $existingAttempt, 'answerMap'));
                return;
            }
            showError('You have already completed this exam');
            redirect('online-exams/student');
        }

        try {
            $this->db->query("INSERT INTO online_exam_attempts (online_exam_id, student_id, start_time, status, ip_address, user_agent, created_at) VALUES (?, ?, NOW(), 'in_progress', ?, ?, NOW())")
                ->bind(1, $id)
                ->bind(2, $student->id)
                ->bind(3, $_SERVER['REMOTE_ADDR'] ?? null)
                ->bind(4, $_SERVER['HTTP_USER_AGENT'] ?? null)
                ->execute();

            $attemptId = $this->db->lastInsertId();
            Audit::log('start_exam', 'online_exam_attempts', $attemptId, "Started online exam {$exam->title}");

            $questions = $this->db->query("SELECT * FROM online_exam_questions WHERE online_exam_id = ? ORDER BY sort_order")
                ->bind(1, $id)->resultSet();

            $pageTitle = $exam->title;
            $attempt = $this->db->query("SELECT * FROM online_exam_attempts WHERE id = ?")
                ->bind(1, $attemptId)->single();

            $this->adminView('online_exams/take_exam', compact('pageTitle', 'exam', 'questions', 'attempt'));
        } catch (Exception $e) {
            showError('Failed to start exam: ' . $e->getMessage());
            redirect('online-exams/student');
        }
    }

    public function submit($id)
    {
        if (!isStudent()) {
            $this->jsonError('Access denied');
            return;
        }

        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $exam = $this->db->query("SELECT * FROM online_exams WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$exam) {
            $this->jsonError('Exam not found');
            return;
        }

        $student = $this->db->query("SELECT id FROM students WHERE user_id = ? AND deleted_at IS NULL")
            ->bind(1, $this->viewData['user_id'])->single();

        if (!$student) {
            $this->jsonError('Student not found');
            return;
        }

        $attempt = $this->db->query("SELECT * FROM online_exam_attempts WHERE online_exam_id = ? AND student_id = ? AND status = 'in_progress'")
            ->bind(1, $id)->bind(2, $student->id)->single();

        if (!$attempt) {
            $this->jsonError('No active attempt found');
            return;
        }

        $questions = $this->db->query("SELECT * FROM online_exam_questions WHERE online_exam_id = ? ORDER BY sort_order")
            ->bind(1, $id)->resultSet();

        $answers = $this->getPost('answers', []);
        $totalMarks = 0;
        $maxMarks = 0;

        try {
            $this->db->beginTransaction();

            foreach ($questions as $q) {
                $givenAnswer = $answers[$q->id] ?? null;
                $isCorrect = null;
                $marksObtained = 0;

                if ($q->question_type === 'mcq' || $q->question_type === 'true_false') {
                    $isCorrect = ($givenAnswer === $q->correct_answer) ? 1 : 0;
                    $marksObtained = $isCorrect ? (float)$q->marks : 0;
                    if (!$isCorrect && $exam->negative_marking) {
                        $marksObtained = -1 * (float)($q->negative_marks ?: 0);
                    }
                } elseif ($q->question_type === 'numerical') {
                    $isCorrect = (abs((float)$givenAnswer - (float)$q->correct_answer) < 0.001) ? 1 : 0;
                    $marksObtained = $isCorrect ? (float)$q->marks : 0;
                } else {
                    $marksObtained = 0;
                }

                $maxMarks += (float)$q->marks;

                $existing = $this->db->query("SELECT id FROM online_exam_answers WHERE attempt_id = ? AND question_id = ?")
                    ->bind(1, $attempt->id)->bind(2, $q->id)->single();

                if ($existing) {
                    $this->db->query("UPDATE online_exam_answers SET answer = ?, marks_obtained = ?, is_correct = ? WHERE id = ?")
                        ->bind(1, $givenAnswer)
                        ->bind(2, $marksObtained)
                        ->bind(3, $isCorrect)
                        ->bind(4, $existing->id)
                        ->execute();
                } else {
                    $this->db->query("INSERT INTO online_exam_answers (attempt_id, question_id, answer, marks_obtained, is_correct, created_at) VALUES (?, ?, ?, ?, ?, NOW())")
                        ->bind(1, $attempt->id)
                        ->bind(2, $q->id)
                        ->bind(3, $givenAnswer)
                        ->bind(4, $marksObtained)
                        ->bind(5, $isCorrect)
                        ->execute();
                }

                $totalMarks += $marksObtained;
            }

            $finalObtained = max(0, $totalMarks);
            $percentage = $maxMarks > 0 ? round(($finalObtained / $maxMarks) * 100, 2) : 0;

            $this->db->query("UPDATE online_exam_attempts SET end_time = NOW(), total_marks_obtained = ?, total_marks = ?, percentage = ?, status = 'completed' WHERE id = ?")
                ->bind(1, $finalObtained)
                ->bind(2, $maxMarks)
                ->bind(3, $percentage)
                ->bind(4, $attempt->id)
                ->execute();

            Audit::log('submit_exam', 'online_exam_attempts', $attempt->id, "Submitted online exam {$exam->title} with {$percentage}%");
            $this->db->commit();

            if (isAjaxRequest()) {
                $this->jsonSuccess(['attempt_id' => $attempt->id, 'percentage' => $percentage], 'Exam submitted successfully');
            }
            showSuccess('Exam submitted successfully');
            redirect('online-exams/results/' . $id);
        } catch (Exception $e) {
            $this->db->rollback();
            $msg = 'Failed to submit exam: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('online-exams/student');
        }
    }

    public function results($id)
    {
        $exam = $this->db->query("SELECT * FROM online_exams WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$exam) {
            showError('Online exam not found');
            redirect('online-exams');
        }

        $pageTitle = 'Results - ' . htmlspecialchars($exam->title);

        if (isStudent()) {
            $student = $this->db->query("SELECT id FROM students WHERE user_id = ? AND deleted_at IS NULL")
                ->bind(1, $this->viewData['user_id'])->single();

            if ($student) {
                $attempts = $this->db->query("SELECT * FROM online_exam_attempts WHERE online_exam_id = ? AND student_id = ? ORDER BY created_at DESC")
                    ->bind(1, $id)->bind(2, $student->id)->resultSet();

                $this->adminView('online_exams/student_results', compact('pageTitle', 'exam', 'attempts'));
                return;
            }
        }

        $attempts = $this->db->query("SELECT oea.*, s.first_name, s.last_name, s.student_id, s.roll_number
            FROM online_exam_attempts oea
            LEFT JOIN students s ON oea.student_id = s.id
            WHERE oea.online_exam_id = ?
            ORDER BY oea.percentage DESC")
            ->bind(1, $id)->resultSet();

        $this->adminView('online_exams/results', compact('pageTitle', 'exam', 'attempts'));
    }

    public function attempt($attemptId)
    {
        $pageTitle = 'Attempt Details';

        $attempt = $this->db->query("SELECT oea.*, oe.title as exam_title, oe.shuffle_questions, oe.shuffle_options, oe.show_result, s.first_name, s.last_name, s.student_id, s.roll_number
            FROM online_exam_attempts oea
            LEFT JOIN online_exams oe ON oea.online_exam_id = oe.id
            LEFT JOIN students s ON oea.student_id = s.id
            WHERE oea.id = ?")
            ->bind(1, $attemptId)->single();

        if (!$attempt) {
            showError('Attempt not found');
            redirect('online-exams');
        }

        $answers = $this->db->query("SELECT oea.*, oeq.question, oeq.question_type, oeq.options, oeq.correct_answer, oeq.marks, oeq.negative_marks
            FROM online_exam_answers oea
            LEFT JOIN online_exam_questions oeq ON oea.question_id = oeq.id
            WHERE oea.attempt_id = ?
            ORDER BY oeq.sort_order")
            ->bind(1, $attemptId)->resultSet();

        $this->adminView('online_exams/attempt_detail', compact('pageTitle', 'attempt', 'answers'));
    }

    public function studentExams()
    {
        if (!isStudent()) {
            showError('Access denied');
            redirect('dashboard');
        }

        $pageTitle = 'My Online Exams';
        $now = date('Y-m-d H:i:s');

        $exams = $this->db->query("SELECT oe.*,
            (SELECT oea.status FROM online_exam_attempts oea WHERE oea.online_exam_id = oe.id AND oea.student_id = ?) as attempt_status,
            (SELECT oea.percentage FROM online_exam_attempts oea WHERE oea.online_exam_id = oe.id AND oea.student_id = ?) as percentage,
            (SELECT oea.id FROM online_exam_attempts oea WHERE oea.online_exam_id = oe.id AND oea.student_id = ?) as attempt_id
            FROM online_exams oe
            WHERE oe.deleted_at IS NULL AND oe.is_active = 1 AND oe.valid_from <= ? AND oe.valid_to >= ?
            ORDER BY oe.valid_from ASC")
            ->bind(1, $this->viewData['user_id'])
            ->bind(2, $this->viewData['user_id'])
            ->bind(3, $this->viewData['user_id'])
            ->bind(4, $now)
            ->bind(5, $now)
            ->resultSet();

        $student = $this->db->query("SELECT id FROM students WHERE user_id = ? AND deleted_at IS NULL")
            ->bind(1, $this->viewData['user_id'])->single();

        $availableExams = [];
        $completedExams = [];
        if ($student) {
            foreach ($exams as $e) {
                if ($e->attempt_status === 'completed' || $e->attempt_status === 'timed_out') {
                    $completedExams[] = $e;
                } else {
                    $availableExams[] = $e;
                }
            }
        }

        $this->adminView('online_exams/student_exams', compact('pageTitle', 'availableExams', 'completedExams'));
    }

    public function getQuestions($subjectId = null)
    {
        $conditions = ['qb.deleted_at IS NULL'];
        $params = [];

        if ($subjectId) {
            $conditions[] = 'qb.subject_id = ?';
            $params[] = $subjectId;
        }
        if ($chapterId = $this->getGet('chapter_id')) {
            $conditions[] = 'qb.chapter_id = ?';
            $params[] = $chapterId;
        }
        if ($type = $this->getGet('type')) {
            $conditions[] = 'qb.question_type = ?';
            $params[] = $type;
        }

        $where = implode(' AND ', $conditions);
        $questions = $this->db->query("SELECT qb.id, qb.question_type, qb.question_text as question, qb.difficulty, qb.marks, qb.options,
            s.name as subject_name, c.name as chapter_name
            FROM question_bank qb
            LEFT JOIN subjects s ON qb.subject_id = s.id
            LEFT JOIN chapters c ON qb.chapter_id = c.id
            WHERE {$where} ORDER BY s.name, c.chapter_number, qb.id")
            ->resultSet();

        $this->jsonSuccess($questions);
    }

    public function getChapters($subjectId)
    {
        $chapters = $this->db->query("SELECT id, name FROM chapters WHERE subject_id = ? AND deleted_at IS NULL ORDER BY chapter_number")
            ->bind(1, $subjectId)->resultSet();
        $this->jsonSuccess($chapters);
    }
}
