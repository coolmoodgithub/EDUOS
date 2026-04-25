<?php

namespace App\Models;

class ParentModel extends BaseModel
{
    public function getAllBySchool(int $schoolId, array $filters = []): array
    {
        $sql = "SELECT *
                FROM parents
                WHERE school_id = :school_id";

        $params = [
            ':school_id' => $schoolId,
        ];

        if (!empty($filters['search'])) {
            $sql .= " AND (
                        parent_no LIKE :search_parent_no
                        OR first_name LIKE :search_first_name
                        OR last_name LIKE :search_last_name
                        OR email LIKE :search_email
                        OR phone LIKE :search_phone
                        OR alternate_phone LIKE :search_alt_phone
                      )";

            $searchValue = '%' . $filters['search'] . '%';

            $params[':search_parent_no'] = $searchValue;
            $params[':search_first_name'] = $searchValue;
            $params[':search_last_name'] = $searchValue;
            $params[':search_email'] = $searchValue;
            $params[':search_phone'] = $searchValue;
            $params[':search_alt_phone'] = $searchValue;
        }

        if (!empty($filters['status'])) {
            $sql .= " AND status = :status";
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['relationship_type'])) {
            $sql .= " AND relationship_type = :relationship_type";
            $params[':relationship_type'] = $filters['relationship_type'];
        }

        $sql .= " ORDER BY id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll() ?: [];
    }

    public function findById(int $id, int $schoolId): ?array
    {
        $sql = "SELECT *
                FROM parents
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
        $sql = "INSERT INTO parents (
                    school_id,
                    user_id,
                    parent_no,
                    title,
                    first_name,
                    last_name,
                    relationship_type,
                    email,
                    phone,
                    alternate_phone,
                    address,
                    occupation,
                    employer,
                    photo_path,
                    status
                ) VALUES (
                    :school_id,
                    NULL,
                    :parent_no,
                    :title,
                    :first_name,
                    :last_name,
                    :relationship_type,
                    :email,
                    :phone,
                    :alternate_phone,
                    :address,
                    :occupation,
                    :employer,
                    :photo_path,
                    :status
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':school_id' => $data['school_id'],
            ':parent_no' => $data['parent_no'],
            ':title' => $data['title'],
            ':first_name' => $data['first_name'],
            ':last_name' => $data['last_name'],
            ':relationship_type' => $data['relationship_type'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':alternate_phone' => $data['alternate_phone'],
            ':address' => $data['address'],
            ':occupation' => $data['occupation'],
            ':employer' => $data['employer'],
            ':photo_path' => $data['photo_path'],
            ':status' => $data['status'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateById(int $id, int $schoolId, array $data): bool
    {
        $sql = "UPDATE parents
                SET parent_no = :parent_no,
                    title = :title,
                    first_name = :first_name,
                    last_name = :last_name,
                    relationship_type = :relationship_type,
                    email = :email,
                    phone = :phone,
                    alternate_phone = :alternate_phone,
                    address = :address,
                    occupation = :occupation,
                    employer = :employer,
                    photo_path = :photo_path,
                    status = :status
                WHERE id = :id
                  AND school_id = :school_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':parent_no' => $data['parent_no'],
            ':title' => $data['title'],
            ':first_name' => $data['first_name'],
            ':last_name' => $data['last_name'],
            ':relationship_type' => $data['relationship_type'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':alternate_phone' => $data['alternate_phone'],
            ':address' => $data['address'],
            ':occupation' => $data['occupation'],
            ':employer' => $data['employer'],
            ':photo_path' => $data['photo_path'],
            ':status' => $data['status'],
            ':id' => $id,
            ':school_id' => $schoolId,
        ]);
    }
}