<?php


namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserService
{
    public function getUsers(): LengthAwarePaginator
    {
        return User::with('movies')->paginate(10);
    }

    public function getUserById(string $id): ?User
    {
        return User::with('movies')->findOrFail($id);
    }
}
