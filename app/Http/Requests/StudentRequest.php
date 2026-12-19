<?php

namespace App\Http\Requests;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $student = $this->route('student');

        return [
            'last_name' => ['required', 'string', 'max:100'],
            'first_names' => ['required', 'string', 'max:150'],
            'sex' => ['required', Rule::in(['Femme', 'Homme'])],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'birth_place' => ['required', 'string', 'max:150'],
            'nationality' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student instanceof Student ? $student->getKey() : null),
            ],
            'address' => ['required', 'string', 'max:2000'],
            'academic_year' => ['required', 'string', 'max:20'],
            'establishment' => ['required', 'string', 'max:255'],
            'program' => ['required', 'string', 'max:255'],
            'level' => ['required', 'string', 'max:80'],
            'class_name' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['Actif', 'En attente', 'Suspendu', 'Diplômé'])],
            'guardian_name' => ['required', 'string', 'max:255'],
            'guardian_phone' => ['required', 'string', 'max:40'],
            'guardian_profession' => ['required', 'string', 'max:255'],
            'guardian_address' => ['required', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'documents' => ['nullable', 'array', 'max:8'],
            'documents.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'remove_documents' => ['nullable', 'array'],
            'remove_documents.*' => ['required', 'uuid'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $duplicate = Student::query()
                    ->whereRaw('LOWER(last_name) = ?', [mb_strtolower($this->input('last_name'))])
                    ->whereRaw('LOWER(first_names) = ?', [mb_strtolower($this->input('first_names'))])
                    ->whereDate('date_of_birth', $this->input('date_of_birth'));

                $student = $this->route('student');

                if ($student instanceof Student) {
                    $duplicate->where('id', '<>', $student->getKey());
                }

                if ($duplicate->exists()) {
                    $validator->errors()->add(
                        'last_name',
                        'Un étudiant portant déjà ce nom, ces prénoms et cette date de naissance est enregistré.'
                    );
                }
            },
        ];
    }
}
