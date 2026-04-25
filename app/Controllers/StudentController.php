<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\Student;

class StudentController extends Controller
{
    private Student $studentModel;

    public function __construct()
    {
        $this->studentModel = new Student();
    }

    private function requireAuth(): array
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        return Auth::user();
    }

    private function handlePhotoUpload(?array $file): ?string
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowedMime = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        $tmpPath = $file['tmp_name'] ?? '';
        $mime = mime_content_type($tmpPath);

        if (!isset($allowedMime[$mime])) {
            return null;
        }

        if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
            return null;
        }

        $extension = $allowedMime[$mime];
        $fileName = uniqid('student_', true) . '.' . $extension;

        $uploadDir = base_path('storage/uploads/students');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $destination = $uploadDir . '/' . $fileName;

        if (!move_uploaded_file($tmpPath, $destination)) {
            return null;
        }

        return 'storage/uploads/students/' . $fileName;
    }

    public function index(Request $request): void
    {
        $user = $this->requireAuth();

        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'status' => trim((string) $request->input('status', '')),
            'class_level_id' => (int) $request->input('class_level_id', 0),
        ];

        $students = $this->studentModel->getAllBySchool((int) $user['school_id'], $filters);
        $classLevels = $this->studentModel->getClassLevelsBySchool((int) $user['school_id']);

        $this->view('students.index', [
            'user' => $user,
            'students' => $students,
            'classLevels' => $classLevels,
            'filters' => $filters,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function create(): void
    {
        $user = $this->requireAuth();

        $classLevels = $this->studentModel->getClassLevelsBySchool((int) $user['school_id']);
        $classArms = $this->studentModel->getClassArmsBySchool((int) $user['school_id']);
        $currentSession = $this->studentModel->getCurrentSessionBySchool((int) $user['school_id']);

        $this->view('students.create', [
            'user' => $user,
            'classLevels' => $classLevels,
            'classArms' => $classArms,
            'currentSession' => $currentSession,
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function store(Request $request): void
    {
        $user = $this->requireAuth();

        $firstName = trim((string) $request->input('first_name', ''));
        $lastName = trim((string) $request->input('last_name', ''));
        $admissionNo = trim((string) $request->input('admission_no', ''));
        $academicSessionId = (int) $request->input('academic_session_id', 0);
        $classLevelId = (int) $request->input('class_level_id', 0);

        if ($firstName === '' || $lastName === '' || $admissionNo === '' || $academicSessionId < 1 || $classLevelId < 1) {
            Session::flash('error', 'Please fill all required student and enrollment fields.');
            $this->redirect('/students/create');
        }

        $photoPath = $this->handlePhotoUpload($_FILES['photo'] ?? null);

        $data = [
            'school_id' => (int) $user['school_id'],
            'admission_no' => $admissionNo,
            'first_name' => $firstName,
            'middle_name' => trim((string) $request->input('middle_name', '')) ?: null,
            'last_name' => $lastName,
            'gender' => $request->input('gender', '') ?: null,
            'date_of_birth' => $request->input('date_of_birth', '') ?: null,
            'email' => trim((string) $request->input('email', '')) ?: null,
            'phone' => trim((string) $request->input('phone', '')) ?: null,
            'blood_group' => trim((string) $request->input('blood_group', '')) ?: null,
            'genotype' => trim((string) $request->input('genotype', '')) ?: null,
            'religion' => trim((string) $request->input('religion', '')) ?: null,
            'nationality' => trim((string) $request->input('nationality', 'Nigerian')) ?: 'Nigerian',
            'state_of_origin' => trim((string) $request->input('state_of_origin', '')) ?: null,
            'lga' => trim((string) $request->input('lga', '')) ?: null,
            'home_address' => trim((string) $request->input('home_address', '')) ?: null,
            'admission_date' => $request->input('admission_date', '') ?: date('Y-m-d'),
            'photo_path' => $photoPath,
            'status' => $request->input('status', 'active') ?: 'active',
        ];

        $studentId = $this->studentModel->create($data);

        $this->studentModel->createEnrollment([
            'school_id' => (int) $user['school_id'],
            'student_id' => $studentId,
            'academic_session_id' => $academicSessionId,
            'class_level_id' => $classLevelId,
            'class_arm_id' => (int) $request->input('class_arm_id', 0),
            'enrollment_date' => $request->input('admission_date', '') ?: date('Y-m-d'),
            'roll_no' => trim((string) $request->input('roll_no', '')) ?: null,
            'boarding_status' => $request->input('boarding_status', '') ?: null,
            'enrollment_status' => $request->input('enrollment_status', 'active') ?: 'active',
        ]);

        Session::flash('success', 'Student created successfully.');
        $this->redirect('/students');
    }

    public function edit(Request $request): void
    {
        $user = $this->requireAuth();

        $id = (int) $request->input('id', 0);

        if ($id < 1) {
            Session::flash('error', 'Invalid student selected.');
            $this->redirect('/students');
        }

        $student = $this->studentModel->findById($id, (int) $user['school_id']);

        if (!$student) {
            Session::flash('error', 'Student not found.');
            $this->redirect('/students');
        }

        $classLevels = $this->studentModel->getClassLevelsBySchool((int) $user['school_id']);
        $classArms = $this->studentModel->getClassArmsBySchool((int) $user['school_id']);
        $currentSession = $this->studentModel->getCurrentSessionBySchool((int) $user['school_id']);

        $this->view('students.edit', [
            'user' => $user,
            'student' => $student,
            'classLevels' => $classLevels,
            'classArms' => $classArms,
            'currentSession' => $currentSession,
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function update(Request $request): void
    {
        $user = $this->requireAuth();

        $id = (int) $request->input('id', 0);

        if ($id < 1) {
            Session::flash('error', 'Invalid student record.');
            $this->redirect('/students');
        }

        $student = $this->studentModel->findById($id, (int) $user['school_id']);

        if (!$student) {
            Session::flash('error', 'Student not found.');
            $this->redirect('/students');
        }

        $photoPath = $this->handlePhotoUpload($_FILES['photo'] ?? null);
        if (!$photoPath) {
            $photoPath = $student['photo_path'] ?? null;
        }

        $data = [
            'admission_no' => trim((string) $request->input('admission_no', '')),
            'first_name' => trim((string) $request->input('first_name', '')),
            'middle_name' => trim((string) $request->input('middle_name', '')) ?: null,
            'last_name' => trim((string) $request->input('last_name', '')),
            'gender' => $request->input('gender', '') ?: null,
            'date_of_birth' => $request->input('date_of_birth', '') ?: null,
            'email' => trim((string) $request->input('email', '')) ?: null,
            'phone' => trim((string) $request->input('phone', '')) ?: null,
            'blood_group' => trim((string) $request->input('blood_group', '')) ?: null,
            'genotype' => trim((string) $request->input('genotype', '')) ?: null,
            'religion' => trim((string) $request->input('religion', '')) ?: null,
            'nationality' => trim((string) $request->input('nationality', 'Nigerian')) ?: 'Nigerian',
            'state_of_origin' => trim((string) $request->input('state_of_origin', '')) ?: null,
            'lga' => trim((string) $request->input('lga', '')) ?: null,
            'home_address' => trim((string) $request->input('home_address', '')) ?: null,
            'admission_date' => $request->input('admission_date', '') ?: date('Y-m-d'),
            'photo_path' => $photoPath,
            'status' => $request->input('status', 'active') ?: 'active',
        ];

        if ($data['admission_no'] === '' || $data['first_name'] === '' || $data['last_name'] === '') {
            Session::flash('error', 'Admission number, first name and last name are required.');
            $this->redirect('/students/edit?id=' . $id);
        }

        $this->studentModel->updateById($id, (int) $user['school_id'], $data);

        $this->studentModel->updateEnrollment($id, (int) $user['school_id'], [
            'academic_session_id' => (int) $request->input('academic_session_id', 0),
            'class_level_id' => (int) $request->input('class_level_id', 0),
            'class_arm_id' => (int) $request->input('class_arm_id', 0),
            'enrollment_date' => $request->input('admission_date', '') ?: date('Y-m-d'),
            'roll_no' => trim((string) $request->input('roll_no', '')) ?: null,
            'boarding_status' => $request->input('boarding_status', '') ?: null,
            'enrollment_status' => $request->input('enrollment_status', 'active') ?: 'active',
        ]);

        Session::flash('success', 'Student updated successfully.');
        $this->redirect('/students');
    }

    public function show(Request $request): void
    {
        $user = $this->requireAuth();

        $id = (int) $request->input('id', 0);

        if ($id < 1) {
            Session::flash('error', 'Invalid student selected.');
            $this->redirect('/students');
        }

        $student = $this->studentModel->findById($id, (int) $user['school_id']);

        if (!$student) {
            Session::flash('error', 'Student not found.');
            $this->redirect('/students');
        }

        $this->view('students.profile', [
            'user' => $user,
            'student' => $student,
        ], 'base');
    }
}