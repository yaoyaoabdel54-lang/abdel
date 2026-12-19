<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class StudentController extends Controller
{
    private const STATUSES = ['Actif', 'En attente', 'Suspendu', 'Diplômé'];

    public function index(Request $request): View
    {
        return $this->renderIndex($request);
    }

    public function create(Request $request): View
    {
        return $this->renderIndex($request);
    }

    public function store(StudentRequest $request): RedirectResponse
    {
        $student = $this->persistStudent($request);

        return redirect()->to(route('students.index').'#students-list')
            ->with('success', 'Le dossier de '.$student->fullName().' a bien été créé.');
    }

    public function show(Student $student): View
    {
        return view('students.show', ['student' => $student]);
    }

    public function edit(Request $request, Student $student): View
    {
        return $this->renderIndex($request, $student);
    }

    public function update(StudentRequest $request, Student $student): RedirectResponse
    {
        $student = $this->persistStudent($request, $student);

        return redirect()->to(route('students.index').'#students-list')
            ->with('success', 'Le dossier de '.$student->fullName().' a bien été mis à jour.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $paths = collect($student->administrative_documents ?? [])
            ->pluck('path')
            ->push($student->photo_path)
            ->filter()
            ->all();

        $student->delete();
        Storage::disk('local')->delete($paths);

        return redirect()->route('students.index')
            ->with('success', 'Le dossier étudiant a été supprimé.');
    }

    public function print(Student $student): View
    {
        return view('students.print', ['student' => $student]);
    }

    public function photo(Student $student): BinaryFileResponse
    {
        abort_unless($student->photo_path && Storage::disk('local')->exists($student->photo_path), 404);

        return response()->file(Storage::disk('local')->path($student->photo_path));
    }

    public function downloadDocument(Student $student, string $document): BinaryFileResponse
    {
        $file = collect($student->administrative_documents ?? [])
            ->firstWhere('id', $document);

        abort_unless(
            \is_array($file) && Storage::disk('local')->exists($file['path']),
            404
        );

        return response()->download(Storage::disk('local')->path($file['path']), $file['name']);
    }

    public function destroyDocument(Student $student, string $document): RedirectResponse
    {
        $documents = $student->administrative_documents ?? [];
        $file = collect($documents)->firstWhere('id', $document);

        abort_unless(\is_array($file), 404);

        $student->update([
            'administrative_documents' => array_values(array_filter(
                $documents,
                fn (array $item): bool => $item['id'] !== $document
            )),
        ]);

        Storage::disk('local')->delete($file['path']);

        return back()->with('success', 'Le document a été supprimé.');
    }

    private function renderIndex(Request $request, ?Student $student = null): View
    {
        $search = trim($request->string('search')->toString());
        $status = $request->string('status')->toString();

        $students = Student::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('matricule', 'like', '%'.$search.'%')
                        ->orWhere('last_name', 'like', '%'.$search.'%')
                        ->orWhere('first_names', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('program', 'like', '%'.$search.'%')
                        ->orWhere('class_name', 'like', '%'.$search.'%');
                });
            })
            ->when(\in_array($status, self::STATUSES, true), fn (Builder $query): Builder => $query->where('status', $status))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'student' => $student,
            'statuses' => self::STATUSES,
            'stats' => [
                'total' => Student::count(),
                'active' => Student::where('status', 'Actif')->count(),
                'pending' => Student::where('status', 'En attente')->count(),
                'new_this_month' => Student::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->count(),
            ],
        ]);
    }

    private function persistStudent(StudentRequest $request, ?Student $student = null): Student
    {
        $data = $request->safe()->except(['photo', 'documents', 'remove_documents']);
        $documents = $student?->administrative_documents ?? [];
        $removeIds = $request->validated('remove_documents', []);
        $removedPaths = [];
        $newPaths = [];
        $oldPhotoPath = $student?->photo_path;

        $documents = array_values(array_filter(
            $documents,
            function (array $document) use ($removeIds, &$removedPaths): bool {
                if (\in_array($document['id'], $removeIds, true)) {
                    $removedPaths[] = $document['path'];

                    return false;
                }

                return true;
            }
        ));

        try {
            if ($request->hasFile('photo')) {
                $data['photo_path'] = $request->file('photo')->store('students/photos', 'local');
                $newPaths[] = $data['photo_path'];
            }

            foreach ($request->file('documents', []) as $file) {
                $path = $file->store('students/documents', 'local');
                $newPaths[] = $path;

                $name = trim(str_replace(["\r", "\n"], '', $file->getClientOriginalName()));

                $documents[] = [
                    'id' => (string) Str::uuid(),
                    'name' => mb_substr($name !== '' ? $name : 'Document', 0, 180),
                    'path' => $path,
                ];
            }

            $data['administrative_documents'] = $documents;

            $student = DB::transaction(function () use ($data, $student): Student {
                if ($student) {
                    $student->update($data);

                    return $student->refresh();
                }

                return Student::create($data);
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($newPaths);

            throw $exception;
        }

        if ($request->hasFile('photo') && $oldPhotoPath) {
            $removedPaths[] = $oldPhotoPath;
        }

        Storage::disk('local')->delete($removedPaths);

        return $student;
    }
}
