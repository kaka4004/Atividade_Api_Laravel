<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CourseService;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly CourseService $courses,
    ) {
    }

    public function index()
    {
        $courses = $this->courses->listCourses();

        return $this->successResponse($courses, 'Lista de cursos retornada com sucesso.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'workload' => ['required', 'integer', 'min:1'],
        ]);

        $course = $this->courses->createCourse($data);

        return $this->successResponse($course, 'Curso criado com sucesso.', 201);
    }

    public function show(int $id)
    {
        $course = $this->courses->getCourse($id);

        if (! $course) {
            return $this->errorResponse('Curso não encontrado.', 404);
        }

        return $this->successResponse($course, 'Curso encontrado.');
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'workload' => ['sometimes', 'required', 'integer', 'min:1'],
        ]);

        $course = $this->courses->updateCourse($id, $data);

        if (! $course) {
            return $this->errorResponse('Curso não encontrado.', 404);
        }

        return $this->successResponse($course, 'Curso atualizado com sucesso.');
    }

    public function destroy(int $id)
    {
        $deleted = $this->courses->deleteCourse($id);

        if (! $deleted) {
            return $this->errorResponse('Curso não encontrado.', 404);
        }

        return $this->successResponse(null, 'Curso excluído com sucesso.', 204);
    }
}

