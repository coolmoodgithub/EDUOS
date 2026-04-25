<?php

namespace App\Models;

class User extends BaseModel
{
    public function findByLogin(string $login): ?array
    {
        $sql = "SELECT * FROM users
                WHERE email = :email
                   OR username = :username
                   OR phone = :phone
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':email' => $login,
            ':username' => $login,
            ':phone' => $login,
        ]);

        $user = $stmt->fetch();

        return $user ?: null;
    }
}