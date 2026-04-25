<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\ParentModel;

class ParentController extends Controller
{
    private ParentModel $parentModel;

    public function __construct()
    {
        $this->parentModel = new ParentModel();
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
        $fileName = uniqid('parent_', true) . '.' . $extension;

        $uploadDir = base_path('storage/uploads/parents');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $destination = $uploadDir . '/' . $fileName;

        if (!move_uploaded_file($tmpPath, $destination)) {
            return null;
        }

        return 'storage/uploads/parents/' . $fileName;
    }

    public function index(Request $request): void
    {
        $user = $this->requireAuth();

        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'status' => trim((string) $request->input('status', '')),
            'relationship_type' => trim((string) $request->input('relationship_type', '')),
        ];

        $parents = $this->parentModel->getAllBySchool((int) $user['school_id'], $filters);

        $this->view('parents.index', [
            'user' => $user,
            'parents' => $parents,
            'filters' => $filters,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function create(): void
    {
        $user = $this->requireAuth();

        $this->view('parents.create', [
            'user' => $user,
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function store(Request $request): void
    {
        $user = $this->requireAuth();

        $parentNo = trim((string) $request->input('parent_no', ''));
        $firstName = trim((string) $request->input('first_name', ''));
        $lastName = trim((string) $request->input('last_name', ''));
        $phone = trim((string) $request->input('phone', ''));

        if ($parentNo === '' || $firstName === '' || $lastName === '' || $phone === '') {
            Session::flash('error', 'Parent number, first name, last name, and phone are required.');
            $this->redirect('/parents/create');
        }

        $photoPath = $this->handlePhotoUpload($_FILES['photo'] ?? null);

        $this->parentModel->create([
            'school_id' => (int) $user['school_id'],
            'parent_no' => $parentNo,
            'title' => trim((string) $request->input('title', '')) ?: null,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'relationship_type' => trim((string) $request->input('relationship_type', '')) ?: null,
            'email' => trim((string) $request->input('email', '')) ?: null,
            'phone' => $phone,
            'alternate_phone' => trim((string) $request->input('alternate_phone', '')) ?: null,
            'address' => trim((string) $request->input('address', '')) ?: null,
            'occupation' => trim((string) $request->input('occupation', '')) ?: null,
            'employer' => trim((string) $request->input('employer', '')) ?: null,
            'photo_path' => $photoPath,
            'status' => $request->input('status', 'active') ?: 'active',
        ]);

        Session::flash('success', 'Parent record created successfully.');
        $this->redirect('/parents');
    }

    public function edit(Request $request): void
    {
        $user = $this->requireAuth();

        $id = (int) $request->input('id', 0);

        if ($id < 1) {
            Session::flash('error', 'Invalid parent selected.');
            $this->redirect('/parents');
        }

        $parent = $this->parentModel->findById($id, (int) $user['school_id']);

        if (!$parent) {
            Session::flash('error', 'Parent record not found.');
            $this->redirect('/parents');
        }

        $this->view('parents.edit', [
            'user' => $user,
            'parent' => $parent,
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function update(Request $request): void
    {
        $user = $this->requireAuth();

        $id = (int) $request->input('id', 0);

        if ($id < 1) {
            Session::flash('error', 'Invalid parent record.');
            $this->redirect('/parents');
        }

        $parent = $this->parentModel->findById($id, (int) $user['school_id']);

        if (!$parent) {
            Session::flash('error', 'Parent record not found.');
            $this->redirect('/parents');
        }

        $photoPath = $this->handlePhotoUpload($_FILES['photo'] ?? null);
        if (!$photoPath) {
            $photoPath = $parent['photo_path'] ?? null;
        }

        $data = [
            'parent_no' => trim((string) $request->input('parent_no', '')),
            'title' => trim((string) $request->input('title', '')) ?: null,
            'first_name' => trim((string) $request->input('first_name', '')),
            'last_name' => trim((string) $request->input('last_name', '')),
            'relationship_type' => trim((string) $request->input('relationship_type', '')) ?: null,
            'email' => trim((string) $request->input('email', '')) ?: null,
            'phone' => trim((string) $request->input('phone', '')),
            'alternate_phone' => trim((string) $request->input('alternate_phone', '')) ?: null,
            'address' => trim((string) $request->input('address', '')) ?: null,
            'occupation' => trim((string) $request->input('occupation', '')) ?: null,
            'employer' => trim((string) $request->input('employer', '')) ?: null,
            'photo_path' => $photoPath,
            'status' => $request->input('status', 'active') ?: 'active',
        ];

        if ($data['parent_no'] === '' || $data['first_name'] === '' || $data['last_name'] === '' || $data['phone'] === '') {
            Session::flash('error', 'Parent number, first name, last name, and phone are required.');
            $this->redirect('/parents/edit?id=' . $id);
        }

        $this->parentModel->updateById($id, (int) $user['school_id'], $data);

        Session::flash('success', 'Parent record updated successfully.');
        $this->redirect('/parents');
    }

    public function show(Request $request): void
    {
        $user = $this->requireAuth();

        $id = (int) $request->input('id', 0);

        if ($id < 1) {
            Session::flash('error', 'Invalid parent selected.');
            $this->redirect('/parents');
        }

        $parent = $this->parentModel->findById($id, (int) $user['school_id']);

        if (!$parent) {
            Session::flash('error', 'Parent record not found.');
            $this->redirect('/parents');
        }

        $this->view('parents.profile', [
            'user' => $user,
            'parent' => $parent,
        ], 'base');
    }
}