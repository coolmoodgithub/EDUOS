<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\Staff;

class StaffController extends Controller
{
    private Staff $staffModel;

    public function __construct()
    {
        $this->staffModel = new Staff();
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
        $fileName = uniqid('staff_', true) . '.' . $extension;

        $uploadDir = base_path('storage/uploads/staff');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $destination = $uploadDir . '/' . $fileName;

        if (!move_uploaded_file($tmpPath, $destination)) {
            return null;
        }

        return 'storage/uploads/staff/' . $fileName;
    }

    public function index(Request $request): void
    {
        $user = $this->requireAuth();

        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'status' => trim((string) $request->input('status', '')),
            'staff_type' => trim((string) $request->input('staff_type', '')),
        ];

        $staff = $this->staffModel->getAllBySchool((int) $user['school_id'], $filters);

        $this->view('staff.index', [
            'user' => $user,
            'staff' => $staff,
            'filters' => $filters,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function create(): void
    {
        $user = $this->requireAuth();

        $this->view('staff.create', [
            'user' => $user,
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function store(Request $request): void
    {
        $user = $this->requireAuth();

        $staffNo = trim((string) $request->input('staff_no', ''));
        $firstName = trim((string) $request->input('first_name', ''));
        $lastName = trim((string) $request->input('last_name', ''));

        if ($staffNo === '' || $firstName === '' || $lastName === '') {
            Session::flash('error', 'Staff number, first name and last name are required.');
            $this->redirect('/staff/create');
        }

        $photoPath = $this->handlePhotoUpload($_FILES['photo'] ?? null);

        $this->staffModel->create([
            'school_id' => (int) $user['school_id'],
            'staff_no' => $staffNo,
            'title' => trim((string) $request->input('title', '')) ?: null,
            'first_name' => $firstName,
            'middle_name' => trim((string) $request->input('middle_name', '')) ?: null,
            'last_name' => $lastName,
            'gender' => $request->input('gender', '') ?: null,
            'date_of_birth' => $request->input('date_of_birth', '') ?: null,
            'email' => trim((string) $request->input('email', '')) ?: null,
            'phone' => trim((string) $request->input('phone', '')) ?: null,
            'address' => trim((string) $request->input('address', '')) ?: null,
            'employment_date' => $request->input('employment_date', '') ?: null,
            'staff_type' => $request->input('staff_type', 'teaching') ?: 'teaching',
            'department' => trim((string) $request->input('department', '')) ?: null,
            'designation' => trim((string) $request->input('designation', '')) ?: null,
            'photo_path' => $photoPath,
            'status' => $request->input('status', 'active') ?: 'active',
        ]);

        Session::flash('success', 'Staff record created successfully.');
        $this->redirect('/staff');
    }

    public function edit(Request $request): void
    {
        $user = $this->requireAuth();

        $id = (int) $request->input('id', 0);

        if ($id < 1) {
            Session::flash('error', 'Invalid staff selected.');
            $this->redirect('/staff');
        }

        $staff = $this->staffModel->findById($id, (int) $user['school_id']);

        if (!$staff) {
            Session::flash('error', 'Staff record not found.');
            $this->redirect('/staff');
        }

        $this->view('staff.edit', [
            'user' => $user,
            'staff' => $staff,
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function update(Request $request): void
    {
        $user = $this->requireAuth();

        $id = (int) $request->input('id', 0);

        if ($id < 1) {
            Session::flash('error', 'Invalid staff record.');
            $this->redirect('/staff');
        }

        $staff = $this->staffModel->findById($id, (int) $user['school_id']);

        if (!$staff) {
            Session::flash('error', 'Staff record not found.');
            $this->redirect('/staff');
        }

        $photoPath = $this->handlePhotoUpload($_FILES['photo'] ?? null);
        if (!$photoPath) {
            $photoPath = $staff['photo_path'] ?? null;
        }

        $data = [
            'staff_no' => trim((string) $request->input('staff_no', '')),
            'title' => trim((string) $request->input('title', '')) ?: null,
            'first_name' => trim((string) $request->input('first_name', '')),
            'middle_name' => trim((string) $request->input('middle_name', '')) ?: null,
            'last_name' => trim((string) $request->input('last_name', '')),
            'gender' => $request->input('gender', '') ?: null,
            'date_of_birth' => $request->input('date_of_birth', '') ?: null,
            'email' => trim((string) $request->input('email', '')) ?: null,
            'phone' => trim((string) $request->input('phone', '')) ?: null,
            'address' => trim((string) $request->input('address', '')) ?: null,
            'employment_date' => $request->input('employment_date', '') ?: null,
            'staff_type' => $request->input('staff_type', 'teaching') ?: 'teaching',
            'department' => trim((string) $request->input('department', '')) ?: null,
            'designation' => trim((string) $request->input('designation', '')) ?: null,
            'photo_path' => $photoPath,
            'status' => $request->input('status', 'active') ?: 'active',
        ];

        if ($data['staff_no'] === '' || $data['first_name'] === '' || $data['last_name'] === '') {
            Session::flash('error', 'Staff number, first name and last name are required.');
            $this->redirect('/staff/edit?id=' . $id);
        }

        $this->staffModel->updateById($id, (int) $user['school_id'], $data);

        Session::flash('success', 'Staff record updated successfully.');
        $this->redirect('/staff');
    }

    public function show(Request $request): void
    {
        $user = $this->requireAuth();

        $id = (int) $request->input('id', 0);

        if ($id < 1) {
            Session::flash('error', 'Invalid staff selected.');
            $this->redirect('/staff');
        }

        $staff = $this->staffModel->findById($id, (int) $user['school_id']);

        if (!$staff) {
            Session::flash('error', 'Staff record not found.');
            $this->redirect('/staff');
        }

        $this->view('staff.profile', [
            'user' => $user,
            'staff' => $staff,
        ], 'base');
    }
}