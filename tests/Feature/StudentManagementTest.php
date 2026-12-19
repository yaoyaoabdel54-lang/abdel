<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_records_are_available_only_to_authenticated_users(): void
    {
        $this->get(route('students.index'))
            ->assertRedirect(route('login'));
    }

    public function test_it_registers_a_student_with_a_generated_matricule_and_private_documents(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('students.store'), [
                ...$this->validStudentData(),
                'photo' => UploadedFile::fake()->image('awa-kouassi.jpg'),
                'documents' => [
                    UploadedFile::fake()->create('acte-de-naissance.pdf', 120, 'application/pdf'),
                ],
            ])
            ->assertRedirect(route('students.index').'#students-list');

        $this->assertDatabaseCount('students', 1);

        $student = Student::query()->firstOrFail();

        $this->assertSame(
            sprintf('ETU-%s-%06d', now()->format('Y'), $student->getKey()),
            $student->matricule
        );
        $this->assertSame('Awa Kouassi', $student->fullName());
        $this->assertCount(1, $student->administrative_documents);
        Storage::disk('local')->assertExists($student->photo_path);
        Storage::disk('local')->assertExists($student->administrative_documents[0]['path']);

        $this->actingAs($user)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee($student->fullName())
            ->assertSee($student->matricule);

        $this->get(route('students.photo', $student))->assertOk();

        $this->get(route('students.documents.download', [
            $student,
            $student->administrative_documents[0]['id'],
        ]))->assertDownload('acte-de-naissance.pdf');
    }

    public function test_duplicate_identity_is_rejected_without_creating_another_record(): void
    {
        $user = User::factory()->create();
        $attributes = $this->validStudentData();

        Student::factory()->create([
            'last_name' => $attributes['last_name'],
            'first_names' => $attributes['first_names'],
            'date_of_birth' => $attributes['date_of_birth'],
        ]);

        $this->actingAs($user)
            ->from(route('students.index'))
            ->post(route('students.store'), [
                ...$attributes,
                'email' => 'different-address@example.test',
            ])
            ->assertSessionHasErrors('last_name');

        $this->assertDatabaseCount('students', 1);
    }

    public function test_required_student_and_guardian_information_is_validated(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('students.index'))
            ->post(route('students.store'), [])
            ->assertSessionHasErrors([
                'last_name',
                'first_names',
                'date_of_birth',
                'academic_year',
                'guardian_name',
                'guardian_phone',
            ]);

        $this->assertDatabaseCount('students', 0);
    }

    public function test_an_existing_student_can_be_viewed_updated_and_deleted(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $documentPath = 'students/documents/student-record.pdf';
        $photoPath = 'students/photos/student.jpg';
        Storage::disk('local')->put($documentPath, 'private document');
        Storage::disk('local')->put($photoPath, 'private photo');
        $document = [
            'id' => (string) Str::uuid(),
            'name' => 'Dossier administratif.pdf',
            'path' => $documentPath,
        ];
        $student = Student::factory()->create([
            'administrative_documents' => [$document],
            'photo_path' => $photoPath,
        ]);

        $this->actingAs($user)
            ->get(route('students.show', $student))
            ->assertOk()
            ->assertSee($student->fullName())
            ->assertSee($document['name']);

        $this->get(route('students.print', $student))
            ->assertOk()
            ->assertSee($student->matricule);

        $this->put(route('students.update', $student), $this->validStudentData([
            'last_name' => $student->last_name,
            'first_names' => $student->first_names,
            'date_of_birth' => $student->date_of_birth->format('Y-m-d'),
            'email' => $student->email,
            'status' => 'Suspendu',
        ]))
            ->assertRedirect(route('students.index').'#students-list');

        $this->assertDatabaseHas('students', [
            'id' => $student->getKey(),
            'status' => 'Suspendu',
        ]);

        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', ['id' => $student->getKey()]);
        Storage::disk('local')->assertMissing($documentPath);
        Storage::disk('local')->assertMissing($photoPath);
    }

    public function test_search_only_returns_matching_students(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create([
            'last_name' => 'Kouassi',
            'first_names' => 'Awa',
        ]);
        Student::factory()->create([
            'last_name' => 'Traore',
            'first_names' => 'Issa',
        ]);

        $this->actingAs($user)
            ->get(route('students.index', ['search' => 'Kouassi']))
            ->assertOk()
            ->assertSee($student->fullName())
            ->assertDontSee('Issa Traore');
    }

    public function test_a_private_document_can_be_removed_from_a_student_record(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $path = 'students/documents/old-report.pdf';
        Storage::disk('local')->put($path, 'private document');
        $document = [
            'id' => (string) Str::uuid(),
            'name' => 'Ancien bulletin.pdf',
            'path' => $path,
        ];
        $student = Student::factory()->create([
            'administrative_documents' => [$document],
        ]);

        $this->actingAs($user)
            ->delete(route('students.documents.destroy', [$student, $document['id']]))
            ->assertRedirect();

        $this->assertSame([], $student->fresh()->administrative_documents);
        Storage::disk('local')->assertMissing($path);
    }

    private function validStudentData(array $overrides = []): array
    {
        return array_replace([
            'last_name' => 'Kouassi',
            'first_names' => 'Awa',
            'sex' => 'Femme',
            'date_of_birth' => '2007-04-15',
            'birth_place' => 'Abidjan',
            'nationality' => 'Ivoirienne',
            'phone' => '+225 07 00 00 00 00',
            'email' => 'awa.kouassi@example.test',
            'address' => 'Cocody, Abidjan',
            'academic_year' => '2026/2027',
            'establishment' => 'Université Félix Houphouët-Boigny',
            'program' => 'Informatique',
            'level' => 'Licence 1',
            'class_name' => 'Groupe A',
            'status' => 'Actif',
            'guardian_name' => 'Mariam Kouassi',
            'guardian_phone' => '+225 05 00 00 00 00',
            'guardian_profession' => 'Enseignante',
            'guardian_address' => 'Cocody, Abidjan',
        ], $overrides);
    }
}
