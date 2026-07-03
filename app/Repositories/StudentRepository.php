<?php

namespace App\Repositories;

use App\Models\Student;
use Illuminate\Support\Collection;

class StudentRepository
{
    public function getAllForUser(int $userId): Collection
    {
        return Student::where('user_id', $userId)->get();
    }

    public function create(array $data, int $userId): Student
    {
        return Student::create(array_merge($data, ['user_id' => $userId]));
    }

    public function find(int $id): ?Student
    {
        return Student::find($id);
    }

    public function update(Student $student, array $data): Student
    {
        $student->update($data);
        return $student;
    }

    public function delete(Student $student): void
    {
        $student->delete();
    }
}