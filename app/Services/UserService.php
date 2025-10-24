<?php

namespace App\Services;

use App\DTOs\UserDTO;
use App\Http\Resources\UserResource;
use App\Repositories\UserRepository;

class UserService
{
    protected $userRepo;

    public function __construct(UserRepository $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    public function getAllUsers()
    {
        $x= UserResource::collection($this->userRepo->all());

        return $x;
    }

    public function getUser($id)
    {
       return new UserResource($this->userRepo->find($id));
    }

    public function createUser(UserDTO $data)
    {
        return $this->userRepo->create($data);
    }

    public function updateUser($id, array $data)
    {
        return $this->userRepo->update($id, $data);
    }

    public function deleteUser($id)
    {
        return $this->userRepo->delete($id);
    }
}
