<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use Illuminate\Support\Carbon;

class EnrollmentService
{
    public function __construct(
        private readonly EnrollmentRepositoryInterface $enrollments,
    ) {
    }

    public function enrollUserInCourse(int $userId, int $courseId): array
    {
        $existing = $this->enrollments->findByUserAndCourse($userId, $courseId);

        if ($existing) {
            return [
                'success' => false,
                'status' => 409,
                'message' => 'Usuário já está matriculado neste curso.',
                'enrollment' => $existing,
            ];
        }

        if (! User::whereKey($userId)->exists()) {
            return [
                'success' => false,
                'status' => 404,
                'message' => 'Usuário não encontrado.',
                'enrollment' => null,
            ];
        }

        if (! Course::whereKey($courseId)->exists()) {
            return [
                'success' => false,
                'status' => 404,
                'message' => 'Curso não encontrado.',
                'enrollment' => null,
            ];
        }

        $enrollment = $this->enrollments->create([
            'user_id' => $userId,
            'course_id' => $courseId,
            'enrolled_at' => Carbon::now(),
        ]);

        return [
            'success' => true,
            'status' => 201,
            'message' => 'Matrícula criada com sucesso.',
            'enrollment' => $enrollment,
        ];
    }
}

