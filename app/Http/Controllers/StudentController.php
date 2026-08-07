<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\StudentService;
use Illuminate\Http\Request;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Helpers\ApiResponse;

class StudentController extends Controller
{
    public function __construct(
        private StudentService $service
    ) {}

    public function index(Request $request)
    {
        $students = $this->service->getAllForUser($request->user()->id);
        return StudentResource::collection($students);
    }

    public function store(StoreStudentRequest $request)
    {
        $student = $this->service->create(
            $request->validated(),
            $request->user()->id
        );
        return new StudentResource($student);
    }

    public function show(Student $student)
    {
        return new StudentResource($student);
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student = $this->service->update($student, $request->validated());
        return new StudentResource($student);
    }

    public function destroy(Student $student)
    {
        $this->service->delete($student);
        return ApiResponse::success(null, 'Student deleted successfully');
    }
}