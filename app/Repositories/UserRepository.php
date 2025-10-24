<?php

namespace App\Repositories;

use App\DTOs\UserDTO;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserRepository
{
    public function all()
    {
        return User::paginate(2);
    }

    public function find($id)
    {
        return User::findOrFail($id);
    }

    public function create(UserDTO $data)
    {
        DB::beginTransaction();
        try {
            $user = User::create($data->toArray());
            $user->roles()->attach(1);

            DB::commit();

            return $user;
        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }
        return User::create($data->toArray());
    }

    public function update($id, array $data)
    {
        $user = User::findOrFail($id);
        $user->update($data);
        return $user;
    }

    public function delete($id)
    {
        return User::destroy($id);
    }
}
