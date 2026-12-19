<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'last_name',
    'first_names',
    'sex',
    'date_of_birth',
    'birth_place',
    'nationality',
    'phone',
    'email',
    'address',
    'academic_year',
    'establishment',
    'program',
    'level',
    'class_name',
    'status',
    'guardian_name',
    'guardian_phone',
    'guardian_profession',
    'guardian_address',
    'photo_path',
    'administrative_documents',
])]
class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'administrative_documents' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Student $student): void {
            $student->forceFill([
                'matricule' => \sprintf('ETU-%s-%06d', now()->format('Y'), $student->getKey()),
            ])->saveQuietly();
        });
    }

    public function fullName(): string
    {
        return trim($this->first_names.' '.$this->last_name);
    }
}
