<?php

namespace App\Services;

use App\Models\Student;
use App\Events\StudentCreated;
use App\Jobs\SendWelcomeEmail;
use App\Repositories\StudentRepository;
use Illuminate\Support\Collection;

class StudentService
{
    public function __construct(
        private StudentRepository $repository
    ) {}

    public function getAllForUser(int $userId): Collection
    {
        return $this->repository->getAllForUser($userId);
    }

    public function create(array $data, int $userId): Student
    {
        $student = $this->repository->create($data, $userId);

        StudentCreated::dispatch($student);
        SendWelcomeEmail::dispatch($student);

        return $student;
    }

    public function update(Student $student, array $data): Student
    {
        return $this->repository->update($student, $data);
    }

    public function delete(Student $student): void
    {
        $this->repository->delete($student);
    }
}