<?php
require_once 'Database.php';

class Student extends Database {
    protected $table = 'students';

    public function addStudent($name, $email) {
        return $this->create($this->table, ['name' => $name, 'email' => $email]);
    }

    public function getStudents() {
        return $this->read($this->table);
    }

    public function updateStudent($id, $name, $email) {
        return $this->update($this->table, ['name' => $name, 'email' => $email], "id = $id");
    }

    public function deleteStudent($id) {
        return $this->delete($this->table, "id = $id");
    }
}
?>