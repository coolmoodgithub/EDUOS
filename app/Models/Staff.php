<?php

namespace App\Models;

class Staff extends BaseModel
{
    public function getAllBySchool(int $schoolId, array $filters = []): array
    {
        $sql = "SELECT *
                FROM staff
                WHERE school_id = :school_id";

        $params = [
            ':school_id' => $schoolId,
        ];

        if (!empty($filters['search'])) {
            $sql .= " AND (
                        staff_no LIKE :search_staff_no
                        OR first_name LIKE :search_first_name
                        OR middle_name LIKE :search_middle_name
                        OR last_name LIKE :search_last_name
                        OR email LIKE :search_email
                        OR phone LIKE :search_phone
                      )";

            $searchValue = '%' . $filters['search'] . '%';

            $params[':search_staff_no'] = $searchValue;
            $params[':search_first_name'] = $searchValue;
            $params[':search_middle_name'] = $searchValue;
            $params[':search_last_name'] = $searchValue;
            $params[':search_email'] = $searchValue;
            $params[':search_phone'] = $searchValue;
        }

        if (!empty($filters['status'])) {
            $sql .= " AND status = :status";
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['staff_type'])) {
            $sql .= " AND staff_type = :staff_type";
            $params[':staff_type'] = $filters['staff_type'];
        }

        $sql .= " ORDER BY id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll() ?: [];
    }

    public function findById(int $id, int $schoolId): ?array
    {
        $sql = "SELECT *
                FROM staff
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

    public function create(array $data): int
    {
        $sql = "INSERT INTO staff (
                    school_id,
                    user_id,
                    staff_no,
                    title,
                    first_name,
                    middle_name,
                    last_name,
                    gender,
                    date_of_birth,
                    email,
                    phone,
                    address,
                    employment_date,
                    staff_type,
                    department,
                    designation,
                    photo_path,
                    status
                ) VALUES (
                    :school_id,
                    NULL,
                    :staff_no,
                    :title,
                    :first_name,
                    :middle_name,
                    :last_name,
                    :gender,
                    :date_of_birth,
                    :email,
                    :phone,
                    :address,
                    :employment_date,
                    :staff_type,
                    :department,
                    :designation,
                    :photo_path,
                    :status
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':school_id' => $data['school_id'],
            ':staff_no' => $data['staff_no'],
            ':title' => $data['title'],
            ':first_name' => $data['first_name'],
            ':middle_name' => $data['middle_name'],
            ':last_name' => $data['last_name'],
            ':gender' => $data['gender'],
            ':date_of_birth' => $data['date_of_birth'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':address' => $data['address'],
            ':employment_date' => $data['employment_date'],
            ':staff_type' => $data['staff_type'],
            ':department' => $data['department'],
            ':designation' => $data['designation'],
            ':photo_path' => $data['photo_path'],
            ':status' => $data['status'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateById(int $id, int $schoolId, array $data): bool
    {
        $sql = "UPDATE staff
                SET staff_no = :staff_no,
                    title = :title,
                    first_name = :first_name,
                    middle_name = :middle_name,
                    last_name = :last_name,
                    gender = :gender,
                    date_of_birth = :date_of_birth,
                    email = :email,
                    phone = :phone,
                    address = :address,
                    employment_date = :employment_date,
                    staff_type = :staff_type,
                    department = :department,
                    designation = :designation,
                    photo_path = :photo_path,
                    status = :status
                WHERE id = :id
                  AND school_id = :school_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':staff_no' => $data['staff_no'],
            ':title' => $data['title'],
            ':first_name' => $data['first_name'],
            ':middle_name' => $data['middle_name'],
            ':last_name' => $data['last_name'],
            ':gender' => $data['gender'],
            ':date_of_birth' => $data['date_of_birth'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':address' => $data['address'],
            ':employment_date' => $data['employment_date'],
            ':staff_type' => $data['staff_type'],
            ':department' => $data['department'],
            ':designation' => $data['designation'],
            ':photo_path' => $data['photo_path'],
            ':status' => $data['status'],
            ':id' => $id,
            ':school_id' => $schoolId,
        ]);
    }
}