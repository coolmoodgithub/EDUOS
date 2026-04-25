<?php

namespace App\Models;

class Student extends BaseModel
{
public function getAllBySchool(int $schoolId, array $filters = []): array
{
    $sql = "SELECT s.*,
                   se.class_level_id,
                   se.class_arm_id,
                   se.boarding_status,
                   se.roll_no,
                   cl.name AS class_name,
                   ca.name AS arm_name
            FROM students s
            LEFT JOIN student_enrollments se
                ON se.student_id = s.id
            LEFT JOIN class_levels cl
                ON cl.id = se.class_level_id
            LEFT JOIN class_arms ca
                ON ca.id = se.class_arm_id
            WHERE s.school_id = :school_id";

    $params = [
        ':school_id' => $schoolId,
    ];

    if (!empty($filters['search'])) {
        $sql .= " AND (
                    s.admission_no LIKE :search_admission_no
                    OR s.first_name LIKE :search_first_name
                    OR s.middle_name LIKE :search_middle_name
                    OR s.last_name LIKE :search_last_name
                  )";

        $searchValue = '%' . $filters['search'] . '%';

        $params[':search_admission_no'] = $searchValue;
        $params[':search_first_name'] = $searchValue;
        $params[':search_middle_name'] = $searchValue;
        $params[':search_last_name'] = $searchValue;
    }

    if (!empty($filters['status'])) {
        $sql .= " AND s.status = :status";
        $params[':status'] = $filters['status'];
    }

    if (!empty($filters['class_level_id'])) {
        $sql .= " AND se.class_level_id = :class_level_id";
        $params[':class_level_id'] = (int) $filters['class_level_id'];
    }

    $sql .= " ORDER BY s.id DESC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll() ?: [];
}

    public function findById(int $id, int $schoolId): ?array
    {
        $sql = "SELECT s.*,
                       se.id AS enrollment_id,
                       se.academic_session_id,
                       se.class_level_id,
                       se.class_arm_id,
                       se.roll_no,
                       se.boarding_status,
                       se.enrollment_status,
                       cl.name AS class_name,
                       ca.name AS arm_name
                FROM students s
                LEFT JOIN student_enrollments se
                    ON se.student_id = s.id
                LEFT JOIN class_levels cl
                    ON cl.id = se.class_level_id
                LEFT JOIN class_arms ca
                    ON ca.id = se.class_arm_id
                WHERE s.id = :id
                  AND s.school_id = :school_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':school_id' => $schoolId,
        ]);

        $student = $stmt->fetch();

        return $student ?: null;
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO students (
                    school_id,
                    user_id,
                    admission_no,
                    first_name,
                    middle_name,
                    last_name,
                    gender,
                    date_of_birth,
                    email,
                    phone,
                    blood_group,
                    genotype,
                    religion,
                    nationality,
                    state_of_origin,
                    lga,
                    home_address,
                    admission_date,
                    photo_path,
                    status
                ) VALUES (
                    :school_id,
                    NULL,
                    :admission_no,
                    :first_name,
                    :middle_name,
                    :last_name,
                    :gender,
                    :date_of_birth,
                    :email,
                    :phone,
                    :blood_group,
                    :genotype,
                    :religion,
                    :nationality,
                    :state_of_origin,
                    :lga,
                    :home_address,
                    :admission_date,
                    :photo_path,
                    :status
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':school_id' => $data['school_id'],
            ':admission_no' => $data['admission_no'],
            ':first_name' => $data['first_name'],
            ':middle_name' => $data['middle_name'],
            ':last_name' => $data['last_name'],
            ':gender' => $data['gender'],
            ':date_of_birth' => $data['date_of_birth'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':blood_group' => $data['blood_group'],
            ':genotype' => $data['genotype'],
            ':religion' => $data['religion'],
            ':nationality' => $data['nationality'],
            ':state_of_origin' => $data['state_of_origin'],
            ':lga' => $data['lga'],
            ':home_address' => $data['home_address'],
            ':admission_date' => $data['admission_date'],
            ':photo_path' => $data['photo_path'],
            ':status' => $data['status'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateById(int $id, int $schoolId, array $data): bool
    {
        $sql = "UPDATE students
                SET admission_no = :admission_no,
                    first_name = :first_name,
                    middle_name = :middle_name,
                    last_name = :last_name,
                    gender = :gender,
                    date_of_birth = :date_of_birth,
                    email = :email,
                    phone = :phone,
                    blood_group = :blood_group,
                    genotype = :genotype,
                    religion = :religion,
                    nationality = :nationality,
                    state_of_origin = :state_of_origin,
                    lga = :lga,
                    home_address = :home_address,
                    admission_date = :admission_date,
                    photo_path = :photo_path,
                    status = :status
                WHERE id = :id
                  AND school_id = :school_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':admission_no' => $data['admission_no'],
            ':first_name' => $data['first_name'],
            ':middle_name' => $data['middle_name'],
            ':last_name' => $data['last_name'],
            ':gender' => $data['gender'],
            ':date_of_birth' => $data['date_of_birth'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':blood_group' => $data['blood_group'],
            ':genotype' => $data['genotype'],
            ':religion' => $data['religion'],
            ':nationality' => $data['nationality'],
            ':state_of_origin' => $data['state_of_origin'],
            ':lga' => $data['lga'],
            ':home_address' => $data['home_address'],
            ':admission_date' => $data['admission_date'],
            ':photo_path' => $data['photo_path'],
            ':status' => $data['status'],
            ':id' => $id,
            ':school_id' => $schoolId,
        ]);
    }

    public function createEnrollment(array $data): void
    {
        $sql = "INSERT INTO student_enrollments (
                    school_id,
                    student_id,
                    academic_session_id,
                    term_id,
                    class_level_id,
                    class_arm_id,
                    enrollment_date,
                    roll_no,
                    boarding_status,
                    enrollment_status
                ) VALUES (
                    :school_id,
                    :student_id,
                    :academic_session_id,
                    NULL,
                    :class_level_id,
                    :class_arm_id,
                    :enrollment_date,
                    :roll_no,
                    :boarding_status,
                    :enrollment_status
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':school_id' => $data['school_id'],
            ':student_id' => $data['student_id'],
            ':academic_session_id' => $data['academic_session_id'],
            ':class_level_id' => $data['class_level_id'],
            ':class_arm_id' => $data['class_arm_id'] ?: null,
            ':enrollment_date' => $data['enrollment_date'],
            ':roll_no' => $data['roll_no'] ?: null,
            ':boarding_status' => $data['boarding_status'] ?: null,
            ':enrollment_status' => $data['enrollment_status'],
        ]);
    }

    public function updateEnrollment(int $studentId, int $schoolId, array $data): void
    {
        $checkSql = "SELECT id
                     FROM student_enrollments
                     WHERE student_id = :student_id
                     AND school_id = :school_id
                     LIMIT 1";

        $checkStmt = $this->db->prepare($checkSql);
        $checkStmt->execute([
            ':student_id' => $studentId,
            ':school_id' => $schoolId,
        ]);

        $existing = $checkStmt->fetch();

        if ($existing) {
            $sql = "UPDATE student_enrollments
                    SET academic_session_id = :academic_session_id,
                        class_level_id = :class_level_id,
                        class_arm_id = :class_arm_id,
                        enrollment_date = :enrollment_date,
                        roll_no = :roll_no,
                        boarding_status = :boarding_status,
                        enrollment_status = :enrollment_status
                    WHERE id = :id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':academic_session_id' => $data['academic_session_id'],
                ':class_level_id' => $data['class_level_id'],
                ':class_arm_id' => $data['class_arm_id'] ?: null,
                ':enrollment_date' => $data['enrollment_date'],
                ':roll_no' => $data['roll_no'] ?: null,
                ':boarding_status' => $data['boarding_status'] ?: null,
                ':enrollment_status' => $data['enrollment_status'],
                ':id' => $existing['id'],
            ]);
        } else {
            $data['student_id'] = $studentId;
            $data['school_id'] = $schoolId;
            $this->createEnrollment($data);
        }
    }

    public function getClassLevelsBySchool(int $schoolId): array
    {
        $sql = "SELECT id, name
                FROM class_levels
                WHERE school_id = :school_id
                ORDER BY rank_order ASC, name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':school_id' => $schoolId]);

        return $stmt->fetchAll() ?: [];
    }

    public function getClassArmsBySchool(int $schoolId): array
    {
        $sql = "SELECT id, class_level_id, name
                FROM class_arms
                WHERE school_id = :school_id
                ORDER BY name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':school_id' => $schoolId]);

        return $stmt->fetchAll() ?: [];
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
}