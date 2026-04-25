<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\Academic;

class AcademicController extends Controller
{
    private Academic $academicModel;

    public function __construct()
    {
        $this->academicModel = new Academic();
    }

    private function requireAuth(): array
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        return Auth::user();
    }

    public function index(): void
    {
        $this->requireAuth();

        $this->view('academics.index', [], 'base');
    }

    public function classLevels(Request $request): void
    {
        $user = $this->requireAuth();

        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'section' => trim((string) $request->input('section', '')),
        ];

        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id'], $filters);

        $this->view('academics.class_levels.index', [
            'classLevels' => $classLevels,
            'filters' => $filters,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function createClassLevel(): void
    {
        $this->requireAuth();

        $this->view('academics.class_levels.create', [
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function storeClassLevel(Request $request): void
    {
        $user = $this->requireAuth();

        $name = trim((string) $request->input('name', ''));
        $code = trim((string) $request->input('code', ''));
        $section = trim((string) $request->input('section', ''));

        if ($name === '' || $code === '' || $section === '') {
            Session::flash('error', 'Name, code and section are required.');
            $this->redirect('/academics/class-levels/create');
        }

        $this->academicModel->createClassLevel([
            'school_id' => (int) $user['school_id'],
            'name' => $name,
            'code' => $code,
            'section' => $section,
            'rank_order' => (int) $request->input('rank_order', 0),
        ]);

        Session::flash('success', 'Class level created successfully.');
        $this->redirect('/academics/class-levels');
    }

    public function editClassLevel(Request $request): void
    {
        $user = $this->requireAuth();
        $id = (int) $request->input('id', 0);

        $classLevel = $this->academicModel->findClassLevelById($id, (int) $user['school_id']);

        if (!$classLevel) {
            Session::flash('error', 'Class level not found.');
            $this->redirect('/academics/class-levels');
        }

        $this->view('academics.class_levels.edit', [
            'classLevel' => $classLevel,
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function updateClassLevel(Request $request): void
    {
        $user = $this->requireAuth();
        $id = (int) $request->input('id', 0);

        $classLevel = $this->academicModel->findClassLevelById($id, (int) $user['school_id']);

        if (!$classLevel) {
            Session::flash('error', 'Class level not found.');
            $this->redirect('/academics/class-levels');
        }

        $name = trim((string) $request->input('name', ''));
        $code = trim((string) $request->input('code', ''));
        $section = trim((string) $request->input('section', ''));

        if ($name === '' || $code === '' || $section === '') {
            Session::flash('error', 'Name, code and section are required.');
            $this->redirect('/academics/class-levels/edit?id=' . $id);
        }

        $this->academicModel->updateClassLevel($id, (int) $user['school_id'], [
            'name' => $name,
            'code' => $code,
            'section' => $section,
            'rank_order' => (int) $request->input('rank_order', 0),
        ]);

        Session::flash('success', 'Class level updated successfully.');
        $this->redirect('/academics/class-levels');
    }

    public function classArms(Request $request): void
    {
        $user = $this->requireAuth();

        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'class_level_id' => (int) $request->input('class_level_id', 0),
        ];

        $classArms = $this->academicModel->getClassArmsBySchool((int) $user['school_id'], $filters);
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);

        $this->view('academics.class_arms.index', [
            'classArms' => $classArms,
            'classLevels' => $classLevels,
            'filters' => $filters,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function createClassArm(): void
    {
        $user = $this->requireAuth();
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);

        $this->view('academics.class_arms.create', [
            'classLevels' => $classLevels,
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function storeClassArm(Request $request): void
    {
        $user = $this->requireAuth();

        $classLevelId = (int) $request->input('class_level_id', 0);
        $name = trim((string) $request->input('name', ''));
        $code = trim((string) $request->input('code', ''));

        if ($classLevelId < 1 || $name === '' || $code === '') {
            Session::flash('error', 'Class level, name and code are required.');
            $this->redirect('/academics/class-arms/create');
        }

        $this->academicModel->createClassArm([
            'school_id' => (int) $user['school_id'],
            'class_level_id' => $classLevelId,
            'name' => $name,
            'code' => $code,
            'capacity' => $request->input('capacity', '') !== '' ? (int) $request->input('capacity') : null,
        ]);

        Session::flash('success', 'Class arm created successfully.');
        $this->redirect('/academics/class-arms');
    }

    public function editClassArm(Request $request): void
    {
        $user = $this->requireAuth();
        $id = (int) $request->input('id', 0);

        $classArm = $this->academicModel->findClassArmById($id, (int) $user['school_id']);

        if (!$classArm) {
            Session::flash('error', 'Class arm not found.');
            $this->redirect('/academics/class-arms');
        }

        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);

        $this->view('academics.class_arms.edit', [
            'classArm' => $classArm,
            'classLevels' => $classLevels,
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function updateClassArm(Request $request): void
    {
        $user = $this->requireAuth();
        $id = (int) $request->input('id', 0);

        $classArm = $this->academicModel->findClassArmById($id, (int) $user['school_id']);

        if (!$classArm) {
            Session::flash('error', 'Class arm not found.');
            $this->redirect('/academics/class-arms');
        }

        $classLevelId = (int) $request->input('class_level_id', 0);
        $name = trim((string) $request->input('name', ''));
        $code = trim((string) $request->input('code', ''));

        if ($classLevelId < 1 || $name === '' || $code === '') {
            Session::flash('error', 'Class level, name and code are required.');
            $this->redirect('/academics/class-arms/edit?id=' . $id);
        }

        $this->academicModel->updateClassArm($id, (int) $user['school_id'], [
            'class_level_id' => $classLevelId,
            'name' => $name,
            'code' => $code,
            'capacity' => $request->input('capacity', '') !== '' ? (int) $request->input('capacity') : null,
        ]);

        Session::flash('success', 'Class arm updated successfully.');
        $this->redirect('/academics/class-arms');
    }

    public function subjects(Request $request): void
    {
        $user = $this->requireAuth();

        $rawIsCore = $request->input('is_core', '');
        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'is_core' => $rawIsCore === '' ? '' : (int) $rawIsCore,
        ];

        $subjects = $this->academicModel->getSubjectsBySchool((int) $user['school_id'], $filters);

        $this->view('academics.subjects.index', [
            'subjects' => $subjects,
            'filters' => $filters,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function createSubject(): void
    {
        $this->requireAuth();

        $this->view('academics.subjects.create', [
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function storeSubject(Request $request): void
    {
        $user = $this->requireAuth();

        $name = trim((string) $request->input('name', ''));
        $code = trim((string) $request->input('code', ''));

        if ($name === '' || $code === '') {
            Session::flash('error', 'Subject name and code are required.');
            $this->redirect('/academics/subjects/create');
        }

        $this->academicModel->createSubject([
            'school_id' => (int) $user['school_id'],
            'name' => $name,
            'code' => $code,
            'subject_group' => trim((string) $request->input('subject_group', '')) ?: null,
            'is_core' => (int) $request->input('is_core', 0),
        ]);

        Session::flash('success', 'Subject created successfully.');
        $this->redirect('/academics/subjects');
    }

    public function editSubject(Request $request): void
    {
        $user = $this->requireAuth();
        $id = (int) $request->input('id', 0);

        $subject = $this->academicModel->findSubjectById($id, (int) $user['school_id']);

        if (!$subject) {
            Session::flash('error', 'Subject not found.');
            $this->redirect('/academics/subjects');
        }

        $this->view('academics.subjects.edit', [
            'subject' => $subject,
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function updateSubject(Request $request): void
    {
        $user = $this->requireAuth();
        $id = (int) $request->input('id', 0);

        $subject = $this->academicModel->findSubjectById($id, (int) $user['school_id']);

        if (!$subject) {
            Session::flash('error', 'Subject not found.');
            $this->redirect('/academics/subjects');
        }

        $name = trim((string) $request->input('name', ''));
        $code = trim((string) $request->input('code', ''));

        if ($name === '' || $code === '') {
            Session::flash('error', 'Subject name and code are required.');
            $this->redirect('/academics/subjects/edit?id=' . $id);
        }

        $this->academicModel->updateSubject($id, (int) $user['school_id'], [
            'name' => $name,
            'code' => $code,
            'subject_group' => trim((string) $request->input('subject_group', '')) ?: null,
            'is_core' => (int) $request->input('is_core', 0),
        ]);

        Session::flash('success', 'Subject updated successfully.');
        $this->redirect('/academics/subjects');
    }

    public function classSubjects(Request $request): void
    {
        $user = $this->requireAuth();

        $filters = [
            'academic_session_id' => (int) $request->input('academic_session_id', 0),
            'class_level_id' => (int) $request->input('class_level_id', 0),
            'subject_id' => (int) $request->input('subject_id', 0),
        ];

        $classSubjects = $this->academicModel->getClassSubjectsBySchool((int) $user['school_id'], $filters);
        $sessions = $this->academicModel->getAllSessionsBySchool((int) $user['school_id']);
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);
        $subjects = $this->academicModel->getSubjectsBySchool((int) $user['school_id']);

        $this->view('academics.class_subjects.index', [
            'classSubjects' => $classSubjects,
            'sessions' => $sessions,
            'classLevels' => $classLevels,
            'subjects' => $subjects,
            'filters' => $filters,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function createClassSubject(): void
    {
        $user = $this->requireAuth();

        $currentSession = $this->academicModel->getCurrentSessionBySchool((int) $user['school_id']);
        $sessions = $this->academicModel->getAllSessionsBySchool((int) $user['school_id']);
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);
        $subjects = $this->academicModel->getSubjectsBySchool((int) $user['school_id']);

        $this->view('academics.class_subjects.create', [
            'currentSession' => $currentSession,
            'sessions' => $sessions,
            'classLevels' => $classLevels,
            'subjects' => $subjects,
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function storeClassSubject(Request $request): void
    {
        $user = $this->requireAuth();

        $academicSessionId = (int) $request->input('academic_session_id', 0);
        $classLevelId = (int) $request->input('class_level_id', 0);
        $subjectId = (int) $request->input('subject_id', 0);

        if ($academicSessionId < 1 || $classLevelId < 1 || $subjectId < 1) {
            Session::flash('error', 'Session, class level and subject are required.');
            $this->redirect('/academics/class-subjects/create');
        }

        $this->academicModel->createClassSubject([
            'school_id' => (int) $user['school_id'],
            'academic_session_id' => $academicSessionId,
            'class_level_id' => $classLevelId,
            'subject_id' => $subjectId,
            'is_optional' => (int) $request->input('is_optional', 0),
        ]);

        Session::flash('success', 'Class-subject assignment created successfully.');
        $this->redirect('/academics/class-subjects');
    }

    public function teacherAssignments(Request $request): void
    {
        $user = $this->requireAuth();

        $filters = [
            'academic_session_id' => (int) $request->input('academic_session_id', 0),
            'staff_id' => (int) $request->input('staff_id', 0),
            'class_level_id' => (int) $request->input('class_level_id', 0),
            'subject_id' => (int) $request->input('subject_id', 0),
        ];

        $teacherAssignments = $this->academicModel->getTeacherAssignmentsBySchool((int) $user['school_id'], $filters);
        $sessions = $this->academicModel->getAllSessionsBySchool((int) $user['school_id']);
        $staff = $this->academicModel->getStaffBySchool((int) $user['school_id']);
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);
        $subjects = $this->academicModel->getSubjectsBySchool((int) $user['school_id']);

        $this->view('academics.teacher_assignments.index', [
            'teacherAssignments' => $teacherAssignments,
            'sessions' => $sessions,
            'staff' => $staff,
            'classLevels' => $classLevels,
            'subjects' => $subjects,
            'filters' => $filters,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function createTeacherAssignment(): void
    {
        $user = $this->requireAuth();

        $currentSession = $this->academicModel->getCurrentSessionBySchool((int) $user['school_id']);
        $sessions = $this->academicModel->getAllSessionsBySchool((int) $user['school_id']);
        $staff = $this->academicModel->getStaffBySchool((int) $user['school_id']);
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);
        $classArms = $this->academicModel->getClassArmsBySchool((int) $user['school_id']);
        $subjects = $this->academicModel->getSubjectsBySchool((int) $user['school_id']);
        $terms = !empty($currentSession) ? $this->academicModel->getTermsBySession((int) $user['school_id'], (int) $currentSession['id']) : [];

        $this->view('academics.teacher_assignments.create', [
            'currentSession' => $currentSession,
            'sessions' => $sessions,
            'staff' => $staff,
            'classLevels' => $classLevels,
            'classArms' => $classArms,
            'subjects' => $subjects,
            'terms' => $terms,
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function storeTeacherAssignment(Request $request): void
    {
        $user = $this->requireAuth();

        $academicSessionId = (int) $request->input('academic_session_id', 0);
        $staffId = (int) $request->input('staff_id', 0);
        $classLevelId = (int) $request->input('class_level_id', 0);
        $subjectId = (int) $request->input('subject_id', 0);

        if ($academicSessionId < 1 || $staffId < 1 || $classLevelId < 1 || $subjectId < 1) {
            Session::flash('error', 'Session, teacher, class level and subject are required.');
            $this->redirect('/academics/teacher-assignments/create');
        }

        $this->academicModel->createTeacherAssignment([
            'school_id' => (int) $user['school_id'],
            'academic_session_id' => $academicSessionId,
            'term_id' => (int) $request->input('term_id', 0) ?: null,
            'staff_id' => $staffId,
            'class_level_id' => $classLevelId,
            'class_arm_id' => (int) $request->input('class_arm_id', 0) ?: null,
            'subject_id' => $subjectId,
            'is_class_teacher' => (int) $request->input('is_class_teacher', 0),
        ]);

        Session::flash('success', 'Teacher assignment created successfully.');
        $this->redirect('/academics/teacher-assignments');
    }


    public function assessmentComponents(Request $request): void
    {
        $user = $this->requireAuth();

        $rawIsExam = $request->input('is_exam', '');
        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'is_exam' => $rawIsExam === '' ? '' : (int) $rawIsExam,
        ];

        $components = $this->academicModel->getAssessmentComponentsBySchool((int) $user['school_id'], $filters);

        $this->view('academics.assessment_components.index', [
            'components' => $components,
            'filters' => $filters,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function createAssessmentComponent(): void
    {
        $this->requireAuth();

        $this->view('academics.assessment_components.create', [
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function storeAssessmentComponent(Request $request): void
    {
        $user = $this->requireAuth();

        $name = trim((string) $request->input('name', ''));
        $code = trim((string) $request->input('code', ''));

        if ($name === '' || $code === '') {
            Session::flash('error', 'Component name and code are required.');
            $this->redirect('/academics/assessment-components/create');
        }

        $this->academicModel->createAssessmentComponent([
            'school_id' => (int) $user['school_id'],
            'name' => $name,
            'code' => $code,
            'max_score' => (float) $request->input('max_score', 0),
            'display_order' => (int) $request->input('display_order', 0),
            'is_exam' => (int) $request->input('is_exam', 0),
        ]);

        Session::flash('success', 'Assessment component created successfully.');
        $this->redirect('/academics/assessment-components');
    }

    public function editAssessmentComponent(Request $request): void
    {
        $user = $this->requireAuth();
        $id = (int) $request->input('id', 0);

        $component = $this->academicModel->findAssessmentComponentById($id, (int) $user['school_id']);

        if (!$component) {
            Session::flash('error', 'Assessment component not found.');
            $this->redirect('/academics/assessment-components');
        }

        $this->view('academics.assessment_components.edit', [
            'component' => $component,
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function updateAssessmentComponent(Request $request): void
    {
        $user = $this->requireAuth();
        $id = (int) $request->input('id', 0);

        $component = $this->academicModel->findAssessmentComponentById($id, (int) $user['school_id']);

        if (!$component) {
            Session::flash('error', 'Assessment component not found.');
            $this->redirect('/academics/assessment-components');
        }

        $name = trim((string) $request->input('name', ''));
        $code = trim((string) $request->input('code', ''));

        if ($name === '' || $code === '') {
            Session::flash('error', 'Component name and code are required.');
            $this->redirect('/academics/assessment-components/edit?id=' . $id);
        }

        $this->academicModel->updateAssessmentComponent($id, (int) $user['school_id'], [
            'name' => $name,
            'code' => $code,
            'max_score' => (float) $request->input('max_score', 0),
            'display_order' => (int) $request->input('display_order', 0),
            'is_exam' => (int) $request->input('is_exam', 0),
        ]);

        Session::flash('success', 'Assessment component updated successfully.');
        $this->redirect('/academics/assessment-components');
    }

    public function termAssessmentConfigs(Request $request): void
    {
        $user = $this->requireAuth();

        $filters = [
            'academic_session_id' => (int) $request->input('academic_session_id', 0),
            'term_id' => (int) $request->input('term_id', 0),
            'class_level_id' => (int) $request->input('class_level_id', 0),
            'subject_id' => (int) $request->input('subject_id', 0),
        ];

        $configs = $this->academicModel->getTermAssessmentConfigsBySchool((int) $user['school_id'], $filters);
        $sessions = $this->academicModel->getAllSessionsBySchool((int) $user['school_id']);
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);
        $subjects = $this->academicModel->getSubjectsBySchool((int) $user['school_id']);
        $currentSession = $this->academicModel->getCurrentSessionBySchool((int) $user['school_id']);
        $terms = !empty($currentSession) ? $this->academicModel->getTermsBySession((int) $user['school_id'], (int) $currentSession['id']) : [];

        $this->view('academics.term_assessment_configs.index', [
            'configs' => $configs,
            'sessions' => $sessions,
            'classLevels' => $classLevels,
            'subjects' => $subjects,
            'terms' => $terms,
            'filters' => $filters,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function createTermAssessmentConfig(): void
    {
        $user = $this->requireAuth();

        $currentSession = $this->academicModel->getCurrentSessionBySchool((int) $user['school_id']);
        $sessions = $this->academicModel->getAllSessionsBySchool((int) $user['school_id']);
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);
        $subjects = $this->academicModel->getSubjectsBySchool((int) $user['school_id']);
        $components = $this->academicModel->getAssessmentComponentsBySchool((int) $user['school_id']);
        $terms = !empty($currentSession) ? $this->academicModel->getTermsBySession((int) $user['school_id'], (int) $currentSession['id']) : [];

        $this->view('academics.term_assessment_configs.create', [
            'currentSession' => $currentSession,
            'sessions' => $sessions,
            'classLevels' => $classLevels,
            'subjects' => $subjects,
            'components' => $components,
            'terms' => $terms,
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function storeTermAssessmentConfig(Request $request): void
    {
        $user = $this->requireAuth();

        $academicSessionId = (int) $request->input('academic_session_id', 0);
        $termId = (int) $request->input('term_id', 0);
        $classLevelId = (int) $request->input('class_level_id', 0);
        $componentId = (int) $request->input('assessment_component_id', 0);

        if ($academicSessionId < 1 || $termId < 1 || $classLevelId < 1 || $componentId < 1) {
            Session::flash('error', 'Session, term, class level and assessment component are required.');
            $this->redirect('/academics/term-assessment-configs/create');
        }

        $this->academicModel->createTermAssessmentConfig([
            'school_id' => (int) $user['school_id'],
            'academic_session_id' => $academicSessionId,
            'term_id' => $termId,
            'class_level_id' => $classLevelId,
            'subject_id' => (int) $request->input('subject_id', 0) ?: null,
            'assessment_component_id' => $componentId,
            'max_score' => (float) $request->input('max_score', 0),
            'display_order' => (int) $request->input('display_order', 0),
        ]);

        Session::flash('success', 'Term assessment configuration created successfully.');
        $this->redirect('/academics/term-assessment-configs');
    }

    public function studentSubjectRegistrations(Request $request): void
    {
        $user = $this->requireAuth();

        $filters = [
            'academic_session_id' => (int) $request->input('academic_session_id', 0),
            'term_id' => (int) $request->input('term_id', 0),
            'class_level_id' => (int) $request->input('class_level_id', 0),
            'student_id' => (int) $request->input('student_id', 0),
        ];

        $registrations = $this->academicModel->getStudentSubjectRegistrationsBySchool((int) $user['school_id'], $filters);
        $sessions = $this->academicModel->getAllSessionsBySchool((int) $user['school_id']);
        $currentSession = $this->academicModel->getCurrentSessionBySchool((int) $user['school_id']);
        $terms = !empty($currentSession) ? $this->academicModel->getTermsBySession((int) $user['school_id'], (int) $currentSession['id']) : [];
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);
        $students = [];

        if (!empty($filters['academic_session_id']) && !empty($filters['class_level_id'])) {
            $students = $this->academicModel->getStudentsByClassAndSession(
                (int) $user['school_id'],
                (int) $filters['academic_session_id'],
                (int) $filters['class_level_id']
            );
        }

        $this->view('academics.student_subject_registrations.index', [
            'registrations' => $registrations,
            'sessions' => $sessions,
            'terms' => $terms,
            'classLevels' => $classLevels,
            'students' => $students,
            'filters' => $filters,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function createStudentSubjectRegistration(Request $request): void
    {
        $user = $this->requireAuth();

        $currentSession = $this->academicModel->getCurrentSessionBySchool((int) $user['school_id']);
        $sessions = $this->academicModel->getAllSessionsBySchool((int) $user['school_id']);
        $terms = !empty($currentSession) ? $this->academicModel->getTermsBySession((int) $user['school_id'], (int) $currentSession['id']) : [];
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);
        $classArms = $this->academicModel->getClassArmsBySchool((int) $user['school_id']);

        $selectedSessionId = (int) $request->input('academic_session_id', !empty($currentSession) ? $currentSession['id'] : 0);
        $selectedClassLevelId = (int) $request->input('class_level_id', 0);
        $selectedClassArmId = (int) $request->input('class_arm_id', 0);

        $students = [];
        $subjects = [];

        if ($selectedSessionId > 0 && $selectedClassLevelId > 0) {
            $students = $this->academicModel->getStudentsByClassAndSession(
                (int) $user['school_id'],
                $selectedSessionId,
                $selectedClassLevelId,
                $selectedClassArmId ?: null
            );

            $subjects = $this->academicModel->getClassSubjectsForClass(
                (int) $user['school_id'],
                $selectedSessionId,
                $selectedClassLevelId
            );
        }

        $this->view('academics.student_subject_registrations.create', [
            'currentSession' => $currentSession,
            'sessions' => $sessions,
            'terms' => $terms,
            'classLevels' => $classLevels,
            'classArms' => $classArms,
            'students' => $students,
            'subjects' => $subjects,
            'selectedSessionId' => $selectedSessionId,
            'selectedClassLevelId' => $selectedClassLevelId,
            'selectedClassArmId' => $selectedClassArmId,
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function storeStudentSubjectRegistration(Request $request): void
    {
        $user = $this->requireAuth();

        $academicSessionId = (int) $request->input('academic_session_id', 0);
        $termId = (int) $request->input('term_id', 0);
        $classLevelId = (int) $request->input('class_level_id', 0);
        $studentId = (int) $request->input('student_id', 0);
        $subjectIds = $request->input('subject_ids', []);

        if ($academicSessionId < 1 || $termId < 1 || $classLevelId < 1 || $studentId < 1 || empty($subjectIds) || !is_array($subjectIds)) {
            Session::flash('error', 'Session, term, class, student and at least one subject are required.');
            $this->redirect('/academics/student-subject-registrations/create');
        }

        $this->academicModel->registerStudentSubjects(
            (int) $user['school_id'],
            $studentId,
            $academicSessionId,
            $termId,
            $classLevelId,
            $subjectIds
        );

        Session::flash('success', 'Student subject registration saved successfully.');
        $this->redirect('/academics/student-subject-registrations');
    }

    public function scoreEntry(Request $request): void
    {
        $user = $this->requireAuth();

        $currentSession = $this->academicModel->getCurrentSessionBySchool((int) $user['school_id']);
        $sessions = $this->academicModel->getAllSessionsBySchool((int) $user['school_id']);
        $terms = !empty($currentSession) ? $this->academicModel->getTermsBySession((int) $user['school_id'], (int) $currentSession['id']) : [];
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);
        $classArms = $this->academicModel->getClassArmsBySchool((int) $user['school_id']);
        $subjects = $this->academicModel->getSubjectsBySchool((int) $user['school_id']);

        $selectedSessionId = (int) $request->input('academic_session_id', !empty($currentSession) ? $currentSession['id'] : 0);
        $selectedTermId = (int) $request->input('term_id', 0);
        $selectedClassLevelId = (int) $request->input('class_level_id', 0);
        $selectedClassArmId = (int) $request->input('class_arm_id', 0);
        $selectedSubjectId = (int) $request->input('subject_id', 0);
        $selectedComponentId = (int) $request->input('assessment_component_id', 0);

        $students = [];
        $components = [];

        if ($selectedSessionId > 0 && $selectedTermId > 0 && $selectedClassLevelId > 0 && $selectedSubjectId > 0) {
            $students = $this->academicModel->getStudentRegistrationsForScoreEntry(
                (int) $user['school_id'],
                $selectedSessionId,
                $selectedTermId,
                $selectedClassLevelId,
                $selectedSubjectId
            );

            $components = $this->academicModel->getTermAssessmentComponents(
                (int) $user['school_id'],
                $selectedSessionId,
                $selectedTermId,
                $selectedClassLevelId,
                $selectedSubjectId
            );
        }

        $this->view('academics.score_entry.index', [
            'currentSession' => $currentSession,
            'sessions' => $sessions,
            'terms' => $terms,
            'classLevels' => $classLevels,
            'classArms' => $classArms,
            'subjects' => $subjects,
            'components' => $components,
            'students' => $students,
            'selectedSessionId' => $selectedSessionId,
            'selectedTermId' => $selectedTermId,
            'selectedClassLevelId' => $selectedClassLevelId,
            'selectedClassArmId' => $selectedClassArmId,
            'selectedSubjectId' => $selectedSubjectId,
            'selectedComponentId' => $selectedComponentId,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function storeScoreEntry(Request $request): void
    {
        $user = $this->requireAuth();

        $academicSessionId = (int) $request->input('academic_session_id', 0);
        $termId = (int) $request->input('term_id', 0);
        $classLevelId = (int) $request->input('class_level_id', 0);
        $classArmId = (int) $request->input('class_arm_id', 0);
        $subjectId = (int) $request->input('subject_id', 0);
        $componentId = (int) $request->input('assessment_component_id', 0);
        $scores = $request->input('scores', []);

        if ($academicSessionId < 1 || $termId < 1 || $classLevelId < 1 || $subjectId < 1 || $componentId < 1 || !is_array($scores) || empty($scores)) {
            Session::flash('error', 'Session, term, class, subject, component and student scores are required.');
            $this->redirect('/academics/score-entry');
        }

        $teacherAssignmentId = $this->academicModel->getTeacherAssignmentId(
            (int) $user['school_id'],
            $academicSessionId,
            $classLevelId,
            $classArmId ?: null,
            $subjectId
        );

        foreach ($scores as $studentId => $score) {
            if ($score === '' || $score === null) {
                continue;
            }

            $this->academicModel->saveAssessmentScore([
                'school_id' => (int) $user['school_id'],
                'student_id' => (int) $studentId,
                'academic_session_id' => $academicSessionId,
                'term_id' => $termId,
                'class_level_id' => $classLevelId,
                'class_arm_id' => $classArmId ?: null,
                'subject_id' => $subjectId,
                'assessment_component_id' => $componentId,
                'teacher_assignment_id' => $teacherAssignmentId,
                'score' => (float) $score,
                'entered_by' => (int) $user['id'],
            ]);
        }

        Session::flash('success', 'Scores saved successfully.');
        $this->redirect('/academics/scores');
    }

    public function scores(Request $request): void
    {
        $user = $this->requireAuth();

        $filters = [
            'academic_session_id' => (int) $request->input('academic_session_id', 0),
            'term_id' => (int) $request->input('term_id', 0),
            'class_level_id' => (int) $request->input('class_level_id', 0),
            'subject_id' => (int) $request->input('subject_id', 0),
            'assessment_component_id' => (int) $request->input('assessment_component_id', 0),
        ];

        $scores = $this->academicModel->getScoresBySchool((int) $user['school_id'], $filters);
        $sessions = $this->academicModel->getAllSessionsBySchool((int) $user['school_id']);
        $currentSession = $this->academicModel->getCurrentSessionBySchool((int) $user['school_id']);
        $terms = !empty($currentSession) ? $this->academicModel->getTermsBySession((int) $user['school_id'], (int) $currentSession['id']) : [];
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);
        $subjects = $this->academicModel->getSubjectsBySchool((int) $user['school_id']);
        $components = $this->academicModel->getAssessmentComponentsBySchool((int) $user['school_id']);

        $this->view('academics.scores.index', [
            'scores' => $scores,
            'sessions' => $sessions,
            'terms' => $terms,
            'classLevels' => $classLevels,
            'subjects' => $subjects,
            'components' => $components,
            'filters' => $filters,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function results(Request $request): void
    {
        $user = $this->requireAuth();

        $currentSession = $this->academicModel->getCurrentSessionBySchool((int) $user['school_id']);
        $sessions = $this->academicModel->getAllSessionsBySchool((int) $user['school_id']);
        $terms = !empty($currentSession) ? $this->academicModel->getTermsBySession((int) $user['school_id'], (int) $currentSession['id']) : [];
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);

        $this->view('academics.results.index', [
            'currentSession' => $currentSession,
            'sessions' => $sessions,
            'terms' => $terms,
            'classLevels' => $classLevels,
        ], 'base');
    }

    public function computeResults(Request $request): void
    {
        $user = $this->requireAuth();

        $academicSessionId = (int) $request->input('academic_session_id', 0);
        $termId = (int) $request->input('term_id', 0);
        $classLevelId = (int) $request->input('class_level_id', 0);

        if ($academicSessionId < 1 || $termId < 1 || $classLevelId < 1) {
            Session::flash('error', 'Session, term and class level are required.');
            $this->redirect('/academics/results');
        }

        $students = $this->academicModel->getRegisteredStudentsForResult(
            (int) $user['school_id'],
            $academicSessionId,
            $termId,
            $classLevelId
        );

        $resultRows = [];

        foreach ($students as $student) {
            $computed = $this->academicModel->computeStudentResult(
                (int) $user['school_id'],
                (int) $student['student_id'],
                $academicSessionId,
                $termId
            );

            $resultRows[] = [
                'student' => $student,
                'computed' => $computed,
            ];
        }

        $sessions = $this->academicModel->getAllSessionsBySchool((int) $user['school_id']);
        $currentSession = $this->academicModel->getCurrentSessionBySchool((int) $user['school_id']);
        $terms = !empty($currentSession) ? $this->academicModel->getTermsBySession((int) $user['school_id'], (int) $currentSession['id']) : [];
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);

        $this->view('academics.results.index', [
            'currentSession' => $currentSession,
            'sessions' => $sessions,
            'terms' => $terms,
            'classLevels' => $classLevels,
            'resultRows' => $resultRows,
            'selectedSessionId' => $academicSessionId,
            'selectedTermId' => $termId,
            'selectedClassLevelId' => $classLevelId,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function resultSheet(Request $request): void
    {
        $user = $this->requireAuth();

        $academicSessionId = (int) $request->input('academic_session_id', 0);
        $termId = (int) $request->input('term_id', 0);
        $classLevelId = (int) $request->input('class_level_id', 0);

        if ($academicSessionId < 1 || $termId < 1 || $classLevelId < 1) {
            Session::flash('error', 'Session, term and class level are required.');
            $this->redirect('/academics/results');
        }

        $students = $this->academicModel->getRegisteredStudentsForResult(
            (int) $user['school_id'],
            $academicSessionId,
            $termId,
            $classLevelId
        );

        $sheetRows = [];

        foreach ($students as $student) {
            $computed = $this->academicModel->computeStudentResult(
                (int) $user['school_id'],
                (int) $student['student_id'],
                $academicSessionId,
                $termId
            );

            $sheetRows[] = [
                'student' => $student,
                'computed' => $computed,
            ];
        }

        $this->view('academics.results.sheet', [
            'sheetRows' => $sheetRows,
        ], 'base');
    }

    public function reportCard(Request $request): void
    {
        $user = $this->requireAuth();

        $studentId = (int) $request->input('student_id', 0);
        $academicSessionId = (int) $request->input('academic_session_id', 0);
        $termId = (int) $request->input('term_id', 0);

        if ($studentId < 1 || $academicSessionId < 1 || $termId < 1) {
            Session::flash('error', 'Student, session and term are required.');
            $this->redirect('/academics/results');
        }

        $student = $this->academicModel->getStudentById((int) $user['school_id'], $studentId);

        if (!$student) {
            Session::flash('error', 'Student not found.');
            $this->redirect('/academics/results');
        }

        $computed = $this->academicModel->computeStudentResult(
            (int) $user['school_id'],
            $studentId,
            $academicSessionId,
            $termId
        );

        $position = $this->academicModel->getStudentPosition(
            (int) $user['school_id'],
            $studentId,
            $academicSessionId,
            $termId,
            (int) ($student['class_level_id'] ?? 0)
        );

        $behaviorRatings = $this->academicModel->getStudentBehaviorRatings(
            (int) $user['school_id'],
            $studentId,
            $academicSessionId,
            $termId
        );

        $reportComment = $this->academicModel->getReportComment(
            (int) $user['school_id'],
            $studentId,
            $academicSessionId,
            $termId
        );

        $this->view('academics.results.report_card', [
            'student' => $student,
            'computed' => $computed,
            'position' => $position,
            'behaviorRatings' => $behaviorRatings,
            'reportComment' => $reportComment,
        ], 'base');
    }
    public function resultComments(Request $request): void
    {
        $user = $this->requireAuth();

        $studentId = (int) $request->input('student_id', 0);
        $academicSessionId = (int) $request->input('academic_session_id', 0);
        $termId = (int) $request->input('term_id', 0);

        $student = $studentId > 0
            ? $this->academicModel->getStudentById((int) $user['school_id'], $studentId)
            : null;

        $comment = ($studentId > 0 && $academicSessionId > 0 && $termId > 0)
            ? $this->academicModel->getReportComment((int) $user['school_id'], $studentId, $academicSessionId, $termId)
            : null;

        $currentSession = $this->academicModel->getCurrentSessionBySchool((int) $user['school_id']);
        $sessions = $this->academicModel->getAllSessionsBySchool((int) $user['school_id']);
        $terms = !empty($currentSession) ? $this->academicModel->getTermsBySession((int) $user['school_id'], (int) $currentSession['id']) : [];
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);

        $students = [];
        $selectedClassLevelId = (int) $request->input('class_level_id', 0);
        if ($academicSessionId > 0 && $selectedClassLevelId > 0) {
            $students = $this->academicModel->getStudentsByClassAndSession(
                (int) $user['school_id'],
                $academicSessionId,
                $selectedClassLevelId
            );
        }

        $this->view('academics.results.comments', [
            'sessions' => $sessions,
            'terms' => $terms,
            'classLevels' => $classLevels,
            'students' => $students,
            'student' => $student,
            'comment' => $comment,
            'selectedSessionId' => $academicSessionId,
            'selectedTermId' => $termId,
            'selectedClassLevelId' => $selectedClassLevelId,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function createResultComment()
    {
        $this->resultComments(new \App\Core\Request());
    }

    public function storeResultComment(Request $request): void
    {
        $user = $this->requireAuth();

        $studentId = (int) $request->input('student_id', 0);
        $academicSessionId = (int) $request->input('academic_session_id', 0);
        $termId = (int) $request->input('term_id', 0);

        $student = $this->academicModel->getStudentById((int) $user['school_id'], $studentId);

        if (!$student || $academicSessionId < 1 || $termId < 1) {
            Session::flash('error', 'Student, session and term are required.');
            $this->redirect('/academics/result-comments');
        }

        $attendanceText = trim((string) $request->input('attendance_summary', ''));

        $attendanceSummary = null;
        if ($attendanceText !== '') {
            $attendanceSummary = json_encode([
                'summary' => $attendanceText
            ], JSON_UNESCAPED_UNICODE);
        }

        $this->academicModel->saveReportComment([
            'school_id' => (int) $user['school_id'],
            'student_id' => $studentId,
            'academic_session_id' => $academicSessionId,
            'term_id' => $termId,
            'class_level_id' => (int) ($student['class_level_id'] ?? 0),
            'class_arm_id' => (int) ($student['class_arm_id'] ?? 0) ?: null,
            'teacher_comment' => trim((string) $request->input('class_teacher_comment', '')) ?: null,
            'principal_comment' => trim((string) $request->input('principal_comment', '')) ?: null,
            'attendance_summary' => $attendanceSummary,
        ]);

        Session::flash('success', 'Report comment saved successfully.');
        $this->redirect('/academics/result-comments');
    }

    public function behaviorRatings(Request $request): void
    {
        $user = $this->requireAuth();

        $studentId = (int) $request->input('student_id', 0);
        $academicSessionId = (int) $request->input('academic_session_id', 0);
        $termId = (int) $request->input('term_id', 0);

        $traits = $this->academicModel->getBehaviorTraitsBySchool((int) $user['school_id']);
        $ratings = ($studentId > 0 && $academicSessionId > 0 && $termId > 0)
            ? $this->academicModel->getStudentBehaviorRatings((int) $user['school_id'], $studentId, $academicSessionId, $termId)
            : [];

        $currentSession = $this->academicModel->getCurrentSessionBySchool((int) $user['school_id']);
        $sessions = $this->academicModel->getAllSessionsBySchool((int) $user['school_id']);
        $terms = !empty($currentSession) ? $this->academicModel->getTermsBySession((int) $user['school_id'], (int) $currentSession['id']) : [];
        $classLevels = $this->academicModel->getClassLevelsBySchool((int) $user['school_id']);

        $students = [];
        $selectedClassLevelId = (int) $request->input('class_level_id', 0);
        if ($academicSessionId > 0 && $selectedClassLevelId > 0) {
            $students = $this->academicModel->getStudentsByClassAndSession(
                (int) $user['school_id'],
                $academicSessionId,
                $selectedClassLevelId
            );
        }

        $this->view('academics.results.behavior_ratings', [
            'traits' => $traits,
            'ratings' => $ratings,
            'sessions' => $sessions,
            'terms' => $terms,
            'classLevels' => $classLevels,
            'students' => $students,
            'selectedStudentId' => $studentId,
            'selectedSessionId' => $academicSessionId,
            'selectedTermId' => $termId,
            'selectedClassLevelId' => $selectedClassLevelId,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
        ], 'base');
    }

    public function createBehaviorRating()
    {
        $this->behaviorRatings(new \App\Core\Request());
    }

    public function storeBehaviorRating(Request $request): void
    {
        $user = $this->requireAuth();

        $studentId = (int) $request->input('student_id', 0);
        $academicSessionId = (int) $request->input('academic_session_id', 0);
        $termId = (int) $request->input('term_id', 0);
        $ratings = $request->input('ratings', []);

        if ($studentId < 1 || $academicSessionId < 1 || $termId < 1 || !is_array($ratings)) {
            Session::flash('error', 'Student, session, term and ratings are required.');
            $this->redirect('/academics/behavior-ratings');
        }

        foreach ($ratings as $traitId => $ratingValue) {
            if ($ratingValue === '' || $ratingValue === null) {
                continue;
            }

            $this->academicModel->saveBehaviorRating([
                'school_id' => (int) $user['school_id'],
                'student_id' => $studentId,
                'academic_session_id' => $academicSessionId,
                'term_id' => $termId,
                'behavior_trait_id' => (int) $traitId,
                'rating' => trim((string) $ratingValue),
                'remark' => null,
            ]);
        }

        Session::flash('success', 'Behavior ratings saved successfully.');
        $this->redirect('/academics/behavior-ratings');
    }
    public function reportCardPrint(Request $request): void
{
    $user = $this->requireAuth();

    $studentId = (int) $request->input('student_id', 0);
    $academicSessionId = (int) $request->input('academic_session_id', 0);
    $termId = (int) $request->input('term_id', 0);

    if ($studentId < 1 || $academicSessionId < 1 || $termId < 1) {
        Session::flash('error', 'Student, session and term are required.');
        $this->redirect('/academics/results');
    }

    $student = $this->academicModel->getStudentById((int) $user['school_id'], $studentId);

    if (!$student) {
        Session::flash('error', 'Student not found.');
        $this->redirect('/academics/results');
    }

    $computed = $this->academicModel->computeStudentResult(
        (int) $user['school_id'],
        $studentId,
        $academicSessionId,
        $termId
    );

    $position = $this->academicModel->getStudentPosition(
        (int) $user['school_id'],
        $studentId,
        $academicSessionId,
        $termId,
        (int) ($student['class_level_id'] ?? 0)
    );

    $behaviorRatings = $this->academicModel->getStudentBehaviorRatings(
        (int) $user['school_id'],
        $studentId,
        $academicSessionId,
        $termId
    );

    $reportComment = $this->academicModel->getReportComment(
        (int) $user['school_id'],
        $studentId,
        $academicSessionId,
        $termId
    );

    $this->view('academics.results.report_card_print', [
    'student' => $student,
    'computed' => $computed,
    'position' => $position,
    'behaviorRatings' => $behaviorRatings,
    'reportComment' => $reportComment,
], 'print');
}
}