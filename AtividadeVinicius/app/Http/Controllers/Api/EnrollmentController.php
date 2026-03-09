<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\EnrollmentService;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly EnrollmentService $enrollments,
    ) {
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer'],
            'course_id' => ['required', 'integer'],
        ]);

        $result = $this->enrollments->enrollUserInCourse(
            $data['user_id'],
            $data['course_id'],
        );

        if (! $result['success']) {
            return $this->errorResponse($result['message'], $result['status'], $result['enrollment']);
        }

        return $this->successResponse($result['enrollment'], $result['message'], $result['status']);
    }
}

