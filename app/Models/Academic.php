<?php

namespace App\Models;

class Academic extends BaseModel
{
    public function getClassLevelsBySchool(int $schoolId, array $filters = []): array
    {
        $sql = "SELECT *
                FROM class_levels
                WHERE school_id = :school_id";

        $params = [':school_id' => $schoolId];

        if (!empty($filters['search'])) {
            $sql .= " AND (
                        name LIKE :search_name
                        OR code LIKE :search_code
                      )";

            $searchValue = '%' . $filters['search'] . '%';
            $params[':search_name'] = $searchValue;
            $params[':search_code'] = $searchValue;
        }

        if (!empty($filters['section'])) {
            $sql .= " AND section = :section";
            $params[':section'] = $filters['section'];
        }

        $sql .= " ORDER BY rank_order ASC, name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll() ?: [];
    }

    public function findClassLevelById(int $id, int $schoolId): ?array
    {
        $sql = "SELECT *
                FROM class_levels
                WHERE id = :id
                  AND school_id = :school_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':school_id' => $schoolId,
        ]);

        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function createClassLevel(array $data): int
    {
        $sql = "INSERT INTO class_levels (
                    school_id,
                    name,
                    code,
                    section,
                    rank_order
                ) VALUES (
                    :school_id,
                    :name,
                    :code,
                    :section,
                    :rank_order
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':school_id' => $data['school_id'],
            ':name' => $data['name'],
            ':code' => $data['code'],
            ':section' => $data['section'],
            ':rank_order' => $data['rank_order'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateClassLevel(int $id, int $schoolId, array $data): bool
    {
        $sql = "UPDATE class_levels
                SET name = :name,
                    code = :code,
                    section = :section,
                    rank_order = :rank_order
                WHERE id = :id
                  AND school_id = :school_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name' => $data['name'],
            ':code' => $data['code'],
            ':section' => $data['section'],
            ':rank_order' => $data['rank_order'],
            ':id' => $id,
            ':school_id' => $schoolId,
        ]);
    }

    public function getClassArmsBySchool(int $schoolId, array $filters = []): array
    {
        $sql = "SELECT ca.*, cl.name AS class_level_name
                FROM class_arms ca
                INNER JOIN class_levels cl ON cl.id = ca.class_level_id
                WHERE ca.school_id = :school_id";

        $params = [':school_id' => $schoolId];

        if (!empty($filters['search'])) {
            $sql .= " AND (
                        ca.name LIKE :search_name
                        OR ca.code LIKE :search_code
                        OR cl.name LIKE :search_class
                      )";

            $searchValue = '%' . $filters['search'] . '%';
            $params[':search_name'] = $searchValue;
            $params[':search_code'] = $searchValue;
            $params[':search_class'] = $searchValue;
        }

        if (!empty($filters['class_level_id'])) {
            $sql .= " AND ca.class_level_id = :class_level_id";
            $params[':class_level_id'] = (int) $filters['class_level_id'];
        }

        $sql .= " ORDER BY cl.rank_order ASC, ca.name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll() ?: [];
    }

    public function findClassArmById(int $id, int $schoolId): ?array
    {
        $sql = "SELECT *
                FROM class_arms
                WHERE id = :id
                  AND school_id = :school_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':school_id' => $schoolId,
        ]);

        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function createClassArm(array $data): int
    {
        $sql = "INSERT INTO class_arms (
                    school_id,
                    class_level_id,
                    name,
                    code,
                    capacity
                ) VALUES (
                    :school_id,
                    :class_level_id,
                    :name,
                    :code,
                    :capacity
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':school_id' => $data['school_id'],
            ':class_level_id' => $data['class_level_id'],
            ':name' => $data['name'],
            ':code' => $data['code'],
            ':capacity' => $data['capacity'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateClassArm(int $id, int $schoolId, array $data): bool
    {
        $sql = "UPDATE class_arms
                SET class_level_id = :class_level_id,
                    name = :name,
                    code = :code,
                    capacity = :capacity
                WHERE id = :id
                  AND school_id = :school_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':class_level_id' => $data['class_level_id'],
            ':name' => $data['name'],
            ':code' => $data['code'],
            ':capacity' => $data['capacity'],
            ':id' => $id,
            ':school_id' => $schoolId,
        ]);
    }

    public function getSubjectsBySchool(int $schoolId, array $filters = []): array
{
    $sql = "SELECT *
            FROM subjects
            WHERE school_id = :school_id";

    $params = [':school_id' => $schoolId];

    if (!empty($filters['search'])) {
        $sql .= " AND (
                    name LIKE :search_name
                    OR code LIKE :search_code
                    OR subject_group LIKE :search_group
                  )";

        $searchValue = '%' . $filters['search'] . '%';
        $params[':search_name'] = $searchValue;
        $params[':search_code'] = $searchValue;
        $params[':search_group'] = $searchValue;
    }

    if (array_key_exists('is_core', $filters) && $filters['is_core'] !== '' && $filters['is_core'] !== null) {
        $sql .= " AND is_core = :is_core";
        $params[':is_core'] = (int) $filters['is_core'];
    }

    $sql .= " ORDER BY name ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll() ?: [];
}

    public function findSubjectById(int $id, int $schoolId): ?array
    {
        $sql = "SELECT *
                FROM subjects
                WHERE id = :id
                  AND school_id = :school_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':school_id' => $schoolId,
        ]);

        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function createSubject(array $data): int
    {
        $sql = "INSERT INTO subjects (
                    school_id,
                    name,
                    code,
                    subject_group,
                    is_core
                ) VALUES (
                    :school_id,
                    :name,
                    :code,
                    :subject_group,
                    :is_core
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':school_id' => $data['school_id'],
            ':name' => $data['name'],
            ':code' => $data['code'],
            ':subject_group' => $data['subject_group'],
            ':is_core' => $data['is_core'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateSubject(int $id, int $schoolId, array $data): bool
    {
        $sql = "UPDATE subjects
                SET name = :name,
                    code = :code,
                    subject_group = :subject_group,
                    is_core = :is_core
                WHERE id = :id
                  AND school_id = :school_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name' => $data['name'],
            ':code' => $data['code'],
            ':subject_group' => $data['subject_group'],
            ':is_core' => $data['is_core'],
            ':id' => $id,
            ':school_id' => $schoolId,
        ]);
    }


public function getCurrentSessionBySchool(int $schoolId): ?array
{
    $sql = "SELECT id, name
            FROM academic_sessions
            WHERE school_id = :school_id
              AND is_current = 1
            LIMIT 1";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':school_id' => $schoolId]);

    $row = $stmt->fetch();
    return $row ?: null;
}

public function getAllSessionsBySchool(int $schoolId): array
{
    $sql = "SELECT id, name
            FROM academic_sessions
            WHERE school_id = :school_id
            ORDER BY id DESC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':school_id' => $schoolId]);

    return $stmt->fetchAll() ?: [];
}

public function getStaffBySchool(int $schoolId): array
{
    $sql = "SELECT id, staff_no, first_name, middle_name, last_name, staff_type
            FROM staff
            WHERE school_id = :school_id
            ORDER BY first_name ASC, last_name ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':school_id' => $schoolId]);

    return $stmt->fetchAll() ?: [];
}

public function getClassSubjectsBySchool(int $schoolId, array $filters = []): array
{
    $sql = "SELECT cs.*,
                   s.name AS session_name,
                   cl.name AS class_level_name,
                   sub.name AS subject_name,
                   sub.code AS subject_code
            FROM class_subjects cs
            INNER JOIN academic_sessions s ON s.id = cs.academic_session_id
            INNER JOIN class_levels cl ON cl.id = cs.class_level_id
            INNER JOIN subjects sub ON sub.id = cs.subject_id
            WHERE cs.school_id = :school_id";

    $params = [':school_id' => $schoolId];

    if (!empty($filters['academic_session_id'])) {
        $sql .= " AND cs.academic_session_id = :academic_session_id";
        $params[':academic_session_id'] = (int) $filters['academic_session_id'];
    }

    if (!empty($filters['class_level_id'])) {
        $sql .= " AND cs.class_level_id = :class_level_id";
        $params[':class_level_id'] = (int) $filters['class_level_id'];
    }

    if (!empty($filters['subject_id'])) {
        $sql .= " AND cs.subject_id = :subject_id";
        $params[':subject_id'] = (int) $filters['subject_id'];
    }

    $sql .= " ORDER BY s.id DESC, cl.rank_order ASC, sub.name ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll() ?: [];
}

public function createClassSubject(array $data): int
{
    $sql = "INSERT INTO class_subjects (
                school_id,
                academic_session_id,
                class_level_id,
                subject_id,
                is_optional
            ) VALUES (
                :school_id,
                :academic_session_id,
                :class_level_id,
                :subject_id,
                :is_optional
            )";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':school_id' => $data['school_id'],
        ':academic_session_id' => $data['academic_session_id'],
        ':class_level_id' => $data['class_level_id'],
        ':subject_id' => $data['subject_id'],
        ':is_optional' => $data['is_optional'],
    ]);

    return (int) $this->db->lastInsertId();
}

public function getTeacherAssignmentsBySchool(int $schoolId, array $filters = []): array
{
    $sql = "SELECT ta.*,
                   s.name AS session_name,
                   t.name AS term_name,
                   st.staff_no,
                   st.first_name,
                   st.middle_name,
                   st.last_name,
                   cl.name AS class_level_name,
                   ca.name AS class_arm_name,
                   sub.name AS subject_name
            FROM teacher_assignments ta
            INNER JOIN academic_sessions s ON s.id = ta.academic_session_id
            LEFT JOIN terms t ON t.id = ta.term_id
            INNER JOIN staff st ON st.id = ta.staff_id
            INNER JOIN class_levels cl ON cl.id = ta.class_level_id
            LEFT JOIN class_arms ca ON ca.id = ta.class_arm_id
            INNER JOIN subjects sub ON sub.id = ta.subject_id
            WHERE ta.school_id = :school_id";

    $params = [':school_id' => $schoolId];

    if (!empty($filters['academic_session_id'])) {
        $sql .= " AND ta.academic_session_id = :academic_session_id";
        $params[':academic_session_id'] = (int) $filters['academic_session_id'];
    }

    if (!empty($filters['staff_id'])) {
        $sql .= " AND ta.staff_id = :staff_id";
        $params[':staff_id'] = (int) $filters['staff_id'];
    }

    if (!empty($filters['class_level_id'])) {
        $sql .= " AND ta.class_level_id = :class_level_id";
        $params[':class_level_id'] = (int) $filters['class_level_id'];
    }

    if (!empty($filters['subject_id'])) {
        $sql .= " AND ta.subject_id = :subject_id";
        $params[':subject_id'] = (int) $filters['subject_id'];
    }

    $sql .= " ORDER BY s.id DESC, st.first_name ASC, sub.name ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll() ?: [];
}

public function createTeacherAssignment(array $data): int
{
    $sql = "INSERT INTO teacher_assignments (
                school_id,
                academic_session_id,
                term_id,
                staff_id,
                class_level_id,
                class_arm_id,
                subject_id,
                is_class_teacher
            ) VALUES (
                :school_id,
                :academic_session_id,
                :term_id,
                :staff_id,
                :class_level_id,
                :class_arm_id,
                :subject_id,
                :is_class_teacher
            )";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':school_id' => $data['school_id'],
        ':academic_session_id' => $data['academic_session_id'],
        ':term_id' => $data['term_id'],
        ':staff_id' => $data['staff_id'],
        ':class_level_id' => $data['class_level_id'],
        ':class_arm_id' => $data['class_arm_id'],
        ':subject_id' => $data['subject_id'],
        ':is_class_teacher' => $data['is_class_teacher'],
    ]);

    return (int) $this->db->lastInsertId();
}

public function getTermsBySession(int $schoolId, int $sessionId): array
{
    $sql = "SELECT id, name
            FROM terms
            WHERE school_id = :school_id
              AND academic_session_id = :academic_session_id
            ORDER BY id ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':school_id' => $schoolId,
        ':academic_session_id' => $sessionId,
    ]);

    return $stmt->fetchAll() ?: [];
}

public function getAssessmentComponentsBySchool(int $schoolId, array $filters = []): array
{
    $sql = "SELECT *
            FROM assessment_components
            WHERE school_id = :school_id";

    $params = [':school_id' => $schoolId];

    if (!empty($filters['search'])) {
        $sql .= " AND (
                    name LIKE :search_name
                    OR code LIKE :search_code
                  )";

        $searchValue = '%' . $filters['search'] . '%';
        $params[':search_name'] = $searchValue;
        $params[':search_code'] = $searchValue;
    }

    if (array_key_exists('is_exam', $filters) && $filters['is_exam'] !== '' && $filters['is_exam'] !== null) {
        $sql .= " AND is_exam = :is_exam";
        $params[':is_exam'] = (int) $filters['is_exam'];
    }

    $sql .= " ORDER BY display_order ASC, name ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll() ?: [];
}

public function findAssessmentComponentById(int $id, int $schoolId): ?array
{
    $sql = "SELECT *
            FROM assessment_components
            WHERE id = :id
              AND school_id = :school_id
            LIMIT 1";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':id' => $id,
        ':school_id' => $schoolId,
    ]);

    $row = $stmt->fetch();
    return $row ?: null;
}

public function createAssessmentComponent(array $data): int
{
    $sql = "INSERT INTO assessment_components (
                school_id,
                name,
                code,
                max_score,
                display_order,
                is_exam
            ) VALUES (
                :school_id,
                :name,
                :code,
                :max_score,
                :display_order,
                :is_exam
            )";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':school_id' => $data['school_id'],
        ':name' => $data['name'],
        ':code' => $data['code'],
        ':max_score' => $data['max_score'],
        ':display_order' => $data['display_order'],
        ':is_exam' => $data['is_exam'],
    ]);

    return (int) $this->db->lastInsertId();
}

public function updateAssessmentComponent(int $id, int $schoolId, array $data): bool
{
    $sql = "UPDATE assessment_components
            SET name = :name,
                code = :code,
                max_score = :max_score,
                display_order = :display_order,
                is_exam = :is_exam
            WHERE id = :id
              AND school_id = :school_id";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        ':name' => $data['name'],
        ':code' => $data['code'],
        ':max_score' => $data['max_score'],
        ':display_order' => $data['display_order'],
        ':is_exam' => $data['is_exam'],
        ':id' => $id,
        ':school_id' => $schoolId,
    ]);
}

public function getTermAssessmentConfigsBySchool(int $schoolId, array $filters = []): array
{
    $sql = "SELECT tac.*,
                   s.name AS session_name,
                   t.name AS term_name,
                   cl.name AS class_level_name,
                   sub.name AS subject_name,
                   ac.name AS component_name,
                   ac.code AS component_code
            FROM term_assessment_configs tac
            INNER JOIN academic_sessions s ON s.id = tac.academic_session_id
            INNER JOIN terms t ON t.id = tac.term_id
            INNER JOIN class_levels cl ON cl.id = tac.class_level_id
            LEFT JOIN subjects sub ON sub.id = tac.subject_id
            INNER JOIN assessment_components ac ON ac.id = tac.assessment_component_id
            WHERE tac.school_id = :school_id";

    $params = [':school_id' => $schoolId];

    if (!empty($filters['academic_session_id'])) {
        $sql .= " AND tac.academic_session_id = :academic_session_id";
        $params[':academic_session_id'] = (int) $filters['academic_session_id'];
    }

    if (!empty($filters['term_id'])) {
        $sql .= " AND tac.term_id = :term_id";
        $params[':term_id'] = (int) $filters['term_id'];
    }

    if (!empty($filters['class_level_id'])) {
        $sql .= " AND tac.class_level_id = :class_level_id";
        $params[':class_level_id'] = (int) $filters['class_level_id'];
    }

    if (!empty($filters['subject_id'])) {
        $sql .= " AND tac.subject_id = :subject_id";
        $params[':subject_id'] = (int) $filters['subject_id'];
    }

    $sql .= " ORDER BY s.id DESC, t.id ASC, cl.rank_order ASC, ac.display_order ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll() ?: [];
}

public function createTermAssessmentConfig(array $data): int
{
    $sql = "INSERT INTO term_assessment_configs (
                school_id,
                academic_session_id,
                term_id,
                class_level_id,
                subject_id,
                assessment_component_id,
                max_score,
                display_order
            ) VALUES (
                :school_id,
                :academic_session_id,
                :term_id,
                :class_level_id,
                :subject_id,
                :assessment_component_id,
                :max_score,
                :display_order
            )";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':school_id' => $data['school_id'],
        ':academic_session_id' => $data['academic_session_id'],
        ':term_id' => $data['term_id'],
        ':class_level_id' => $data['class_level_id'],
        ':subject_id' => $data['subject_id'],
        ':assessment_component_id' => $data['assessment_component_id'],
        ':max_score' => $data['max_score'],
        ':display_order' => $data['display_order'],
    ]);

    return (int) $this->db->lastInsertId();
}

public function getStudentsByClassAndSession(
    int $schoolId,
    int $academicSessionId,
    int $classLevelId,
    ?int $classArmId = null
): array {
    $sql = "SELECT s.id,
                   s.admission_no,
                   s.first_name,
                   s.middle_name,
                   s.last_name,
                   se.class_level_id,
                   se.class_arm_id
            FROM student_enrollments se
            INNER JOIN students s ON s.id = se.student_id
            WHERE se.school_id = :enrollment_school_id
              AND se.academic_session_id = :academic_session_id
              AND se.class_level_id = :class_level_id
              AND s.school_id = :student_school_id
              AND s.status = :student_status";

    $params = [
        ':enrollment_school_id' => $schoolId,
        ':academic_session_id' => $academicSessionId,
        ':class_level_id' => $classLevelId,
        ':student_school_id' => $schoolId,
        ':student_status' => 'active',
    ];

    if (!empty($classArmId)) {
        $sql .= " AND se.class_arm_id = :class_arm_id";
        $params[':class_arm_id'] = $classArmId;
    }

    $sql .= " ORDER BY s.first_name ASC, s.last_name ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll() ?: [];
}

public function getClassSubjectsForClass(
    int $schoolId,
    int $academicSessionId,
    int $classLevelId
): array {
    $sql = "SELECT cs.id,
                   cs.subject_id,
                   cs.is_optional,
                   sub.name,
                   sub.code
            FROM class_subjects cs
            INNER JOIN subjects sub ON sub.id = cs.subject_id
            WHERE cs.school_id = :school_id
              AND cs.academic_session_id = :academic_session_id
              AND cs.class_level_id = :class_level_id
            ORDER BY sub.name ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':school_id' => $schoolId,
        ':academic_session_id' => $academicSessionId,
        ':class_level_id' => $classLevelId,
    ]);

    return $stmt->fetchAll() ?: [];
}

public function getStudentSubjectRegistrationsBySchool(int $schoolId, array $filters = []): array
{
    $sql = "SELECT ssr.*,
                   s.name AS session_name,
                   t.name AS term_name,
                   cl.name AS class_level_name,
                   sub.name AS subject_name,
                   st.admission_no,
                   st.first_name,
                   st.middle_name,
                   st.last_name
            FROM student_subject_registrations ssr
            INNER JOIN academic_sessions s ON s.id = ssr.academic_session_id
            INNER JOIN terms t ON t.id = ssr.term_id
            INNER JOIN class_levels cl ON cl.id = ssr.class_level_id
            INNER JOIN subjects sub ON sub.id = ssr.subject_id
            INNER JOIN students st ON st.id = ssr.student_id
            WHERE ssr.school_id = :school_id";

    $params = [':school_id' => $schoolId];

    if (!empty($filters['academic_session_id'])) {
        $sql .= " AND ssr.academic_session_id = :academic_session_id";
        $params[':academic_session_id'] = (int) $filters['academic_session_id'];
    }

    if (!empty($filters['term_id'])) {
        $sql .= " AND ssr.term_id = :term_id";
        $params[':term_id'] = (int) $filters['term_id'];
    }

    if (!empty($filters['class_level_id'])) {
        $sql .= " AND ssr.class_level_id = :class_level_id";
        $params[':class_level_id'] = (int) $filters['class_level_id'];
    }

    if (!empty($filters['student_id'])) {
        $sql .= " AND ssr.student_id = :student_id";
        $params[':student_id'] = (int) $filters['student_id'];
    }

    $sql .= " ORDER BY s.id DESC, t.id ASC, st.first_name ASC, sub.name ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll() ?: [];
}

public function registerStudentSubjects(
    int $schoolId,
    int $studentId,
    int $academicSessionId,
    int $termId,
    int $classLevelId,
    array $subjectIds
): void {
    foreach ($subjectIds as $subjectId) {
        $subjectId = (int) $subjectId;
        if ($subjectId < 1) {
            continue;
        }

        $checkSql = "SELECT id
                     FROM student_subject_registrations
                     WHERE school_id = :school_id
                       AND student_id = :student_id
                       AND academic_session_id = :academic_session_id
                       AND term_id = :term_id
                       AND subject_id = :subject_id
                     LIMIT 1";

        $checkStmt = $this->db->prepare($checkSql);
        $checkStmt->execute([
            ':school_id' => $schoolId,
            ':student_id' => $studentId,
            ':academic_session_id' => $academicSessionId,
            ':term_id' => $termId,
            ':subject_id' => $subjectId,
        ]);

        $existing = $checkStmt->fetch();

        if (!$existing) {
            $insertSql = "INSERT INTO student_subject_registrations (
                            school_id,
                            student_id,
                            academic_session_id,
                            term_id,
                            class_level_id,
                            subject_id
                          ) VALUES (
                            :school_id,
                            :student_id,
                            :academic_session_id,
                            :term_id,
                            :class_level_id,
                            :subject_id
                          )";

            $insertStmt = $this->db->prepare($insertSql);
            $insertStmt->execute([
                ':school_id' => $schoolId,
                ':student_id' => $studentId,
                ':academic_session_id' => $academicSessionId,
                ':term_id' => $termId,
                ':class_level_id' => $classLevelId,
                ':subject_id' => $subjectId,
            ]);
        }
    }
}

public function getTermAssessmentComponents(
    int $schoolId,
    int $academicSessionId,
    int $termId,
    int $classLevelId,
    ?int $subjectId = null
): array {
    $sql = "SELECT tac.*,
                   ac.name AS component_name,
                   ac.code AS component_code,
                   ac.is_exam
            FROM term_assessment_configs tac
            INNER JOIN assessment_components ac ON ac.id = tac.assessment_component_id
            WHERE tac.school_id = :school_id
              AND tac.academic_session_id = :academic_session_id
              AND tac.term_id = :term_id
              AND tac.class_level_id = :class_level_id";

    $params = [
        ':school_id' => $schoolId,
        ':academic_session_id' => $academicSessionId,
        ':term_id' => $termId,
        ':class_level_id' => $classLevelId,
    ];

    if (!empty($subjectId)) {
        $sql .= " AND (tac.subject_id = :subject_id OR tac.subject_id IS NULL)";
        $params[':subject_id'] = $subjectId;
    }

    $sql .= " ORDER BY tac.display_order ASC, ac.display_order ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll() ?: [];
}

public function getStudentRegistrationsForScoreEntry(
    int $schoolId,
    int $academicSessionId,
    int $termId,
    int $classLevelId,
    int $subjectId
): array {
    $sql = "SELECT DISTINCT
                   st.id AS student_id,
                   st.admission_no,
                   st.first_name,
                   st.middle_name,
                   st.last_name
            FROM student_subject_registrations ssr
            INNER JOIN students st ON st.id = ssr.student_id
            WHERE ssr.school_id = :school_id
              AND ssr.academic_session_id = :academic_session_id
              AND ssr.term_id = :term_id
              AND ssr.class_level_id = :class_level_id
              AND ssr.subject_id = :subject_id
            ORDER BY st.first_name ASC, st.last_name ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':school_id' => $schoolId,
        ':academic_session_id' => $academicSessionId,
        ':term_id' => $termId,
        ':class_level_id' => $classLevelId,
        ':subject_id' => $subjectId,
    ]);

    return $stmt->fetchAll() ?: [];
}

public function saveAssessmentScore(array $data): void
{
    $checkSql = "SELECT id
                 FROM assessment_scores
                 WHERE student_id = :student_id
                   AND academic_session_id = :academic_session_id
                   AND term_id = :term_id
                   AND subject_id = :subject_id
                   AND assessment_component_id = :assessment_component_id
                 LIMIT 1";

    $checkStmt = $this->db->prepare($checkSql);
    $checkStmt->execute([
        ':student_id' => $data['student_id'],
        ':academic_session_id' => $data['academic_session_id'],
        ':term_id' => $data['term_id'],
        ':subject_id' => $data['subject_id'],
        ':assessment_component_id' => $data['assessment_component_id'],
    ]);

    $existing = $checkStmt->fetch();

    if ($existing) {
        $updateSql = "UPDATE assessment_scores
                      SET class_level_id = :class_level_id,
                          class_arm_id = :class_arm_id,
                          teacher_assignment_id = :teacher_assignment_id,
                          score = :score,
                          entered_by = :entered_by
                      WHERE id = :id";

        $updateStmt = $this->db->prepare($updateSql);
        $updateStmt->execute([
            ':class_level_id' => $data['class_level_id'],
            ':class_arm_id' => $data['class_arm_id'],
            ':teacher_assignment_id' => $data['teacher_assignment_id'],
            ':score' => $data['score'],
            ':entered_by' => $data['entered_by'],
            ':id' => $existing['id'],
        ]);
    } else {
        $insertSql = "INSERT INTO assessment_scores (
                        school_id,
                        student_id,
                        academic_session_id,
                        term_id,
                        class_level_id,
                        class_arm_id,
                        subject_id,
                        assessment_component_id,
                        teacher_assignment_id,
                        score,
                        entered_by,
                        approved_by,
                        approved_at
                      ) VALUES (
                        :school_id,
                        :student_id,
                        :academic_session_id,
                        :term_id,
                        :class_level_id,
                        :class_arm_id,
                        :subject_id,
                        :assessment_component_id,
                        :teacher_assignment_id,
                        :score,
                        :entered_by,
                        NULL,
                        NULL
                      )";

        $insertStmt = $this->db->prepare($insertSql);
        $insertStmt->execute([
            ':school_id' => $data['school_id'],
            ':student_id' => $data['student_id'],
            ':academic_session_id' => $data['academic_session_id'],
            ':term_id' => $data['term_id'],
            ':class_level_id' => $data['class_level_id'],
            ':class_arm_id' => $data['class_arm_id'],
            ':subject_id' => $data['subject_id'],
            ':assessment_component_id' => $data['assessment_component_id'],
            ':teacher_assignment_id' => $data['teacher_assignment_id'],
            ':score' => $data['score'],
            ':entered_by' => $data['entered_by'],
        ]);
    }
}

public function getScoresBySchool(int $schoolId, array $filters = []): array
{
    $sql = "SELECT sc.*,
                   s.name AS session_name,
                   t.name AS term_name,
                   cl.name AS class_level_name,
                   ca.name AS class_arm_name,
                   sub.name AS subject_name,
                   ac.name AS component_name,
                   st.admission_no,
                   st.first_name,
                   st.middle_name,
                   st.last_name
            FROM assessment_scores sc
            INNER JOIN academic_sessions s ON s.id = sc.academic_session_id
            INNER JOIN terms t ON t.id = sc.term_id
            INNER JOIN class_levels cl ON cl.id = sc.class_level_id
            LEFT JOIN class_arms ca ON ca.id = sc.class_arm_id
            INNER JOIN subjects sub ON sub.id = sc.subject_id
            INNER JOIN assessment_components ac ON ac.id = sc.assessment_component_id
            INNER JOIN students st ON st.id = sc.student_id
            WHERE sc.school_id = :school_id";

    $params = [':school_id' => $schoolId];

    if (!empty($filters['academic_session_id'])) {
        $sql .= " AND sc.academic_session_id = :academic_session_id";
        $params[':academic_session_id'] = (int) $filters['academic_session_id'];
    }

    if (!empty($filters['term_id'])) {
        $sql .= " AND sc.term_id = :term_id";
        $params[':term_id'] = (int) $filters['term_id'];
    }

    if (!empty($filters['class_level_id'])) {
        $sql .= " AND sc.class_level_id = :class_level_id";
        $params[':class_level_id'] = (int) $filters['class_level_id'];
    }

    if (!empty($filters['subject_id'])) {
        $sql .= " AND sc.subject_id = :subject_id";
        $params[':subject_id'] = (int) $filters['subject_id'];
    }

    if (!empty($filters['assessment_component_id'])) {
        $sql .= " AND sc.assessment_component_id = :assessment_component_id";
        $params[':assessment_component_id'] = (int) $filters['assessment_component_id'];
    }

    $sql .= " ORDER BY s.id DESC, t.id ASC, st.first_name ASC, sub.name ASC, ac.name ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll() ?: [];
}

public function getTeacherAssignmentId(
    int $schoolId,
    int $academicSessionId,
    int $classLevelId,
    ?int $classArmId,
    int $subjectId
): ?int {
    $sql = "SELECT id
            FROM teacher_assignments
            WHERE school_id = :school_id
              AND academic_session_id = :academic_session_id
              AND class_level_id = :class_level_id
              AND subject_id = :subject_id";

    $params = [
        ':school_id' => $schoolId,
        ':academic_session_id' => $academicSessionId,
        ':class_level_id' => $classLevelId,
        ':subject_id' => $subjectId,
    ];

    if (!empty($classArmId)) {
        $sql .= " AND class_arm_id = :class_arm_id";
        $params[':class_arm_id'] = $classArmId;
    } else {
        $sql .= " AND class_arm_id IS NULL";
    }

    $sql .= " LIMIT 1";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    $row = $stmt->fetch();

    return $row ? (int) $row['id'] : null;
}


public function getRegisteredStudentsForResult(
    int $schoolId,
    int $academicSessionId,
    int $termId,
    int $classLevelId
): array {
    $sql = "SELECT DISTINCT
                   st.id AS student_id,
                   st.admission_no,
                   st.first_name,
                   st.middle_name,
                   st.last_name
            FROM student_subject_registrations ssr
            INNER JOIN students st ON st.id = ssr.student_id
            WHERE ssr.school_id = :registration_school_id
              AND ssr.academic_session_id = :academic_session_id
              AND ssr.term_id = :term_id
              AND ssr.class_level_id = :class_level_id
              AND st.school_id = :student_school_id
            ORDER BY st.first_name ASC, st.last_name ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':registration_school_id' => $schoolId,
        ':academic_session_id' => $academicSessionId,
        ':term_id' => $termId,
        ':class_level_id' => $classLevelId,
        ':student_school_id' => $schoolId,
    ]);

    return $stmt->fetchAll() ?: [];
}

public function getStudentSubjectsForResult(
    int $schoolId,
    int $studentId,
    int $academicSessionId,
    int $termId
): array {
    $sql = "SELECT ssr.subject_id,
                   sub.name AS subject_name,
                   sub.code AS subject_code
            FROM student_subject_registrations ssr
            INNER JOIN subjects sub ON sub.id = ssr.subject_id
            WHERE ssr.school_id = :school_id
              AND ssr.student_id = :student_id
              AND ssr.academic_session_id = :academic_session_id
              AND ssr.term_id = :term_id
            ORDER BY sub.name ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':school_id' => $schoolId,
        ':student_id' => $studentId,
        ':academic_session_id' => $academicSessionId,
        ':term_id' => $termId,
    ]);

    return $stmt->fetchAll() ?: [];
}

public function getStudentScoresBySubject(
    int $schoolId,
    int $studentId,
    int $academicSessionId,
    int $termId,
    int $subjectId
): array {
    $sql = "SELECT sc.score,
                   sc.assessment_component_id,
                   ac.name AS component_name,
                   ac.code AS component_code,
                   ac.is_exam
            FROM assessment_scores sc
            INNER JOIN assessment_components ac ON ac.id = sc.assessment_component_id
            WHERE sc.school_id = :school_id
              AND sc.student_id = :student_id
              AND sc.academic_session_id = :academic_session_id
              AND sc.term_id = :term_id
              AND sc.subject_id = :subject_id
            ORDER BY ac.display_order ASC, ac.name ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':school_id' => $schoolId,
        ':student_id' => $studentId,
        ':academic_session_id' => $academicSessionId,
        ':term_id' => $termId,
        ':subject_id' => $subjectId,
    ]);

    return $stmt->fetchAll() ?: [];
}

public function computeStudentResult(
    int $schoolId,
    int $studentId,
    int $academicSessionId,
    int $termId
): array {
    $subjects = $this->getStudentSubjectsForResult(
        $schoolId,
        $studentId,
        $academicSessionId,
        $termId
    );

    $rows = [];
    $grandTotal = 0;
    $subjectCount = 0;

    foreach ($subjects as $subject) {
        $scores = $this->getStudentScoresBySubject(
            $schoolId,
            $studentId,
            $academicSessionId,
            $termId,
            (int) $subject['subject_id']
        );

        $componentMap = [];
        $total = 0.0;

        foreach ($scores as $scoreRow) {
            $componentMap[$scoreRow['component_code']] = (float) $scoreRow['score'];
            $total += (float) $scoreRow['score'];
        }

        $gradeInfo = $this->gradeFromScore($total);

        $rows[] = [
            'subject_id' => (int) $subject['subject_id'],
            'subject_name' => $subject['subject_name'],
            'subject_code' => $subject['subject_code'],
            'components' => $componentMap,
            'total' => $total,
            'grade' => $gradeInfo['grade'],
            'remark' => $gradeInfo['remark'],
        ];

        $grandTotal += $total;
        $subjectCount++;
    }

    $average = $subjectCount > 0 ? $grandTotal / $subjectCount : 0;
    $overallGrade = $this->gradeFromScore($average);

    return [
        'subjects' => $rows,
        'grand_total' => $grandTotal,
        'subject_count' => $subjectCount,
        'average' => round($average, 2),
        'overall_grade' => $overallGrade['grade'],
        'overall_remark' => $overallGrade['remark'],
    ];
}

private function gradeFromScore(float $score): array
{
    if ($score >= 70) {
        return ['grade' => 'A', 'remark' => 'Excellent'];
    }

    if ($score >= 60) {
        return ['grade' => 'B', 'remark' => 'Very Good'];
    }

    if ($score >= 50) {
        return ['grade' => 'C', 'remark' => 'Good'];
    }

    if ($score >= 45) {
        return ['grade' => 'D', 'remark' => 'Fair'];
    }

    if ($score >= 40) {
        return ['grade' => 'E', 'remark' => 'Pass'];
    }

    return ['grade' => 'F', 'remark' => 'Fail'];
}

public function getStudentById(int $schoolId, int $studentId): ?array
{
    $sql = "SELECT s.*,
                   se.class_level_id,
                   se.class_arm_id,
                   cl.name AS class_level_name,
                   ca.name AS class_arm_name
            FROM students s
            LEFT JOIN student_enrollments se ON se.student_id = s.id
            LEFT JOIN class_levels cl ON cl.id = se.class_level_id
            LEFT JOIN class_arms ca ON ca.id = se.class_arm_id
            WHERE s.school_id = :school_id
              AND s.id = :student_id
            LIMIT 1";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':school_id' => $schoolId,
        ':student_id' => $studentId,
    ]);

    $row = $stmt->fetch();
    return $row ?: null;
}

public function getClassRanking(
    int $schoolId,
    int $academicSessionId,
    int $termId,
    int $classLevelId
): array {
    $students = $this->getRegisteredStudentsForResult(
        $schoolId,
        $academicSessionId,
        $termId,
        $classLevelId
    );

    $ranking = [];

    foreach ($students as $student) {
        $computed = $this->computeStudentResult(
            $schoolId,
            (int) $student['student_id'],
            $academicSessionId,
            $termId
        );

        $ranking[] = [
            'student_id' => (int) $student['student_id'],
            'student' => $student,
            'grand_total' => (float) ($computed['grand_total'] ?? 0),
            'average' => (float) ($computed['average'] ?? 0),
        ];
    }

    usort($ranking, function ($a, $b) {
        return $b['grand_total'] <=> $a['grand_total'];
    });

    $position = 1;
    foreach ($ranking as $index => $row) {
        $ranking[$index]['position'] = $position++;
    }

    return $ranking;
}

public function getStudentPosition(
    int $schoolId,
    int $studentId,
    int $academicSessionId,
    int $termId,
    int $classLevelId
): ?int {
    $ranking = $this->getClassRanking($schoolId, $academicSessionId, $termId, $classLevelId);

    foreach ($ranking as $row) {
        if ((int) $row['student_id'] === $studentId) {
            return (int) $row['position'];
        }
    }

    return null;
}

public function getBehaviorTraitsBySchool(int $schoolId): array
{
    $sql = "SELECT *
            FROM behavior_traits
            WHERE school_id = :school_id
            ORDER BY display_order ASC, name ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':school_id' => $schoolId]);

    return $stmt->fetchAll() ?: [];
}

public function getStudentBehaviorRatings(
    int $schoolId,
    int $studentId,
    int $academicSessionId,
    int $termId
): array {
    $sql = "SELECT sbr.*,
                   bt.name AS trait_name,
                   bt.code AS trait_code
            FROM student_behavior_ratings sbr
            INNER JOIN behavior_traits bt ON bt.id = sbr.behavior_trait_id
            WHERE sbr.school_id = :school_id
              AND sbr.student_id = :student_id
              AND sbr.academic_session_id = :academic_session_id
              AND sbr.term_id = :term_id
            ORDER BY bt.display_order ASC, bt.name ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':school_id' => $schoolId,
        ':student_id' => $studentId,
        ':academic_session_id' => $academicSessionId,
        ':term_id' => $termId,
    ]);

    return $stmt->fetchAll() ?: [];
}

public function saveBehaviorRating(array $data): void
{
    $checkSql = "SELECT id
                 FROM student_behavior_ratings
                 WHERE school_id = :school_id
                   AND student_id = :student_id
                   AND academic_session_id = :academic_session_id
                   AND term_id = :term_id
                   AND behavior_trait_id = :behavior_trait_id
                 LIMIT 1";

    $checkStmt = $this->db->prepare($checkSql);
    $checkStmt->execute([
        ':school_id' => $data['school_id'],
        ':student_id' => $data['student_id'],
        ':academic_session_id' => $data['academic_session_id'],
        ':term_id' => $data['term_id'],
        ':behavior_trait_id' => $data['behavior_trait_id'],
    ]);

    $existing = $checkStmt->fetch();

    if ($existing) {
        $updateSql = "UPDATE student_behavior_ratings
                      SET rating = :rating,
                          remark = :remark
                      WHERE id = :id";

        $updateStmt = $this->db->prepare($updateSql);
        $updateStmt->execute([
            ':rating' => $data['rating'],
            ':remark' => $data['remark'],
            ':id' => $existing['id'],
        ]);
    } else {
        $insertSql = "INSERT INTO student_behavior_ratings (
                        school_id,
                        student_id,
                        academic_session_id,
                        term_id,
                        behavior_trait_id,
                        rating,
                        remark
                      ) VALUES (
                        :school_id,
                        :student_id,
                        :academic_session_id,
                        :term_id,
                        :behavior_trait_id,
                        :rating,
                        :remark
                      )";

        $insertStmt = $this->db->prepare($insertSql);
        $insertStmt->execute([
            ':school_id' => $data['school_id'],
            ':student_id' => $data['student_id'],
            ':academic_session_id' => $data['academic_session_id'],
            ':term_id' => $data['term_id'],
            ':behavior_trait_id' => $data['behavior_trait_id'],
            ':rating' => $data['rating'],
            ':remark' => $data['remark'],
        ]);
    }
}

public function getReportComment(
    int $schoolId,
    int $studentId,
    int $academicSessionId,
    int $termId
): ?array {
    $sql = "SELECT *
            FROM report_comments
            WHERE school_id = :school_id
              AND student_id = :student_id
              AND academic_session_id = :academic_session_id
              AND term_id = :term_id
            LIMIT 1";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':school_id' => $schoolId,
        ':student_id' => $studentId,
        ':academic_session_id' => $academicSessionId,
        ':term_id' => $termId,
    ]);

    $row = $stmt->fetch();
    return $row ?: null;
}

public function saveReportComment(array $data): void
{
    $existing = $this->getReportComment(
        $data['school_id'],
        $data['student_id'],
        $data['academic_session_id'],
        $data['term_id']
    );

    if ($existing) {
        $sql = "UPDATE report_comments
                SET teacher_comment = :teacher_comment,
                    principal_comment = :principal_comment,
                    attendance_summary = :attendance_summary
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':teacher_comment' => $data['teacher_comment'],
            ':principal_comment' => $data['principal_comment'],
            ':attendance_summary' => $data['attendance_summary'],
            ':id' => $existing['id'],
        ]);
    } else {
        $sql = "INSERT INTO report_comments (
                    school_id,
                    student_id,
                    academic_session_id,
                    term_id,
                    class_level_id,
                    class_arm_id,
                    teacher_comment,
                    principal_comment,
                    attendance_summary
                ) VALUES (
                    :school_id,
                    :student_id,
                    :academic_session_id,
                    :term_id,
                    :class_level_id,
                    :class_arm_id,
                    :teacher_comment,
                    :principal_comment,
                    :attendance_summary
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':school_id' => $data['school_id'],
            ':student_id' => $data['student_id'],
            ':academic_session_id' => $data['academic_session_id'],
            ':term_id' => $data['term_id'],
            ':class_level_id' => $data['class_level_id'],
            ':class_arm_id' => $data['class_arm_id'],
            ':teacher_comment' => $data['teacher_comment'],
            ':principal_comment' => $data['principal_comment'],
            ':attendance_summary' => $data['attendance_summary'],
        ]);
    }
}

    
}