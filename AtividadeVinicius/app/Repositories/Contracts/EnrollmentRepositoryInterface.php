<?php

namespace App\Repositories\Contracts;

use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Collection;

interface EnrollmentRepositoryInterface
{
    public function create(array $data): Enrollment;

    public function findByUserAndCourse(int $userId, int $courseId): ?Enrollment;

    public function findByUser(int $userId): Collection;
}

