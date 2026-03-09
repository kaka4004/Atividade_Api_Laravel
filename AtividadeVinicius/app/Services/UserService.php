<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class UserService
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
    ) {
    }

    public function listUsers(): Collection
    {
        return $this->users->all();
    }

    public function createUser(array $data): User
    {
        return $this->users->create($data);
    }

    public function getUser(int $id): ?User
    {
        return $this->users->find($id);
    }

    public function updateUser(int $id, array $data): ?User
    {
        $user = $this->users->find($id);

        if (! $user) {
            return null;
        }

        return $this->users->update($user, $data);
    }

    public function deleteUser(int $id): bool
    {
        $user = $this->users->find($id);

        if (! $user) {
            return false;
        }

        $this->users->delete($user);

        return true;
    }
}

