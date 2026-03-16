<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function getActivePersonnel()
    {
        return User::select('id', 'name')->get();
    }

    public function find(int $id)
    {
        return User::findOrFail($id);
    }
}
