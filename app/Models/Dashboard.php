<?php

namespace App\Models;

class Dashboard extends BaseModel
{
    public function getStatsBySchool(int $schoolId): array
    {
        $students = $this->countTable('students', $schoolId);
        $staff = $this->countTable('staff', $schoolId);
        $parents = $this->countTable('parents', $schoolId);
        $subjects = $this->countTable('subjects', $schoolId);
        $activeSession = $this->getActiveSession($schoolId);

        return [
            'total_students' => $students,
            'total_staff' => $staff,
            'total_parents' => $parents,
            'total_subjects' => $subjects,
            'active_session' => $activeSession,
        ];
    }

    private function countTable(string $table, int $schoolId): int
    {
        $allowedTables = ['students', 'staff', 'parents', 'subjects'];

        if (!in_array($table, $allowedTables, true)) {
            return 0;
        }

        $sql = "SELECT COUNT(*) AS total FROM {$table} WHERE school_id = :school_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['school_id' => $schoolId]);

        $row = $stmt->fetch();

        return (int) ($row['total'] ?? 0);
    }

    private function getActiveSession(int $schoolId): ?array
    {
        $sql = "SELECT id, name, start_date, end_date, is_current, status
                FROM academic_sessions
                WHERE school_id = :school_id
                  AND is_current = 1
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['school_id' => $schoolId]);

        $session = $stmt->fetch();

        return $session ?: null;
    }
}