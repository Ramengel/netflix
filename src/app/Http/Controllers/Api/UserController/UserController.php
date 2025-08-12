<?php

namespace App\Http\Controllers\Api\UserController;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserController extends ApiController
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        $users = $this->userService->getUsers();
        return UserResource::collection($users);
    }

    public function show($id)
    {
        try {
            $user = $this->userService->getUserById($id);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'User not found'], 404);
        }
        return new UserResource($user);
    }

}
