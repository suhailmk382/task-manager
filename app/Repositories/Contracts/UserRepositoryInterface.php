<?php

namespace App\Repositories\Contracts;

interface UserRepositoryInterface
{
    public function getActivePersonnel();
    public function find(int $id);
}
