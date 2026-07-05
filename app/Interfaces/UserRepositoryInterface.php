<?php

namespace App\Interfaces;

interface UserRepositoryInterface
{
    public function getAll();
    public function getById(int $id);
    public function getByLogin(string $login);
}
