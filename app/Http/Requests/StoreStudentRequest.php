<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:students,email',
            'course' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'   => 'Student name is required',
            'email.required'  => 'Email is required',
            'email.email'     => 'Please provide a valid email address',
            'email.unique'    => 'This email is already registered',
            'course.required' => 'Course is required',
        ];
    }
}