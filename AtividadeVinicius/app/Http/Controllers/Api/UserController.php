<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly UserService $users,
    ) {
    }

    public function index()
    {
        $users = $this->users->listUsers();

        return $this->successResponse($users, 'Lista de usuários retornada com sucesso.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ]);

        $user = $this->users->createUser($data);

        return $this->successResponse($user, 'Usuário criado com sucesso.', 201);
    }

    public function show(int $id)
    {
        $user = $this->users->getUser($id);

        if (! $user) {
            return $this->errorResponse('Usuário não encontrado.', 404);
        }

        return $this->successResponse($user, 'Usuário encontrado.');
    }

    public function update(Request $request, int $id)
    {
        /** @var User|null $user */
        $user = $this->users->getUser($id);

        if (! $user) {
            return $this->errorResponse('Usuário não encontrado.', 404);
        }

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $updated = $this->users->updateUser($id, $data);

        return $this->successResponse($updated, 'Usuário atualizado com sucesso.');
    }

    public function destroy(int $id)
    {
        $deleted = $this->users->deleteUser($id);

        if (! $deleted) {
            return $this->errorResponse('Usuário não encontrado.', 404);
        }

        return $this->successResponse(null, 'Usuário excluído com sucesso.', 204);
    }

    public function courses(int $id)
    {
        $user = User::with('courses')->find($id);

        if (! $user) {
            return $this->errorResponse('Usuário não encontrado.', 404);
        }

        return $this->successResponse([
            'user' => $user->only(['id', 'name', 'email', 'created_at']),
            'courses' => $user->courses,
        ], 'Cursos do usuário retornados com sucesso.');
    }
}

