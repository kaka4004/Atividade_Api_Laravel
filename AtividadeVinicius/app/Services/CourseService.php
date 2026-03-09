<?php

namespace App\Services;

use App\Models\Course;
use App\Repositories\Contracts\CourseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CourseService
{
    public function __construct(
        private readonly CourseRepositoryInterface $courses,
    ) {
    }

    public function listCourses(): Collection
    {
        return $this->courses->all();
    }

    public function createCourse(array $data): Course
    {
        return $this->courses->create($data);
    }

    public function getCourse(int $id): ?Course
    {
        return $this->courses->find($id);
    }

    public function updateCourse(int $id, array $data): ?Course
    {
        $course = $this->courses->find($id);

        if (! $course) {
            return null;
        }

        return $this->courses->update($course, $data);
    }

    public function deleteCourse(int $id): bool
    {
        $course = $this->courses->find($id);

        if (! $course) {
            return false;
        }

        $this->courses->delete($course);

        return true;
    }
}

