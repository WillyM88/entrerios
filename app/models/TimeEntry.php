<?php
class TimeEntry extends Model
{
    public function getOpenEntryByEmployee($employeeId)
    {
        $sql = "SELECT * FROM time_entries 
                WHERE employee_id = ? AND check_out IS NULL
                ORDER BY check_in DESC
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $employeeId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function createCheckIn($employeeId, $note = null)
    {
        $sql = "INSERT INTO time_entries (employee_id, check_in, note)
                VALUES (?, NOW(), ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('is', $employeeId, $note);
        return $stmt->execute();
    }

    public function closeOpenEntry($entryId)
    {
        $sql = "UPDATE time_entries
                SET check_out = NOW()
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $entryId);
        return $stmt->execute();
    }

    public function getCurrentlyInside()
    {
        $sql = "SELECT e.full_name, t.check_in
                FROM employees e
                JOIN time_entries t ON t.employee_id = e.id
                WHERE t.check_out IS NULL
                ORDER BY t.check_in";
        return $this->db->query($sql);
    }

    public function getTodayCompletedSessions()
    {
        $sql = "SELECT 
                    e.full_name,
                    t.check_in,
                    t.check_out,
                    TIMESTAMPDIFF(MINUTE, t.check_in, t.check_out) / 60 AS hours_worked
                FROM employees e
                JOIN time_entries t ON t.employee_id = e.id
                WHERE DATE(t.check_in) = CURDATE()
                  AND t.check_out IS NOT NULL
                ORDER BY e.full_name, t.check_in";
        return $this->db->query($sql);
    }
}
