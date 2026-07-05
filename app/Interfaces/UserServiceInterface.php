<?php

namespace App\Interfaces;

interface UserServiceInterface
{
    public function getAllUsers();
    public function getUser(int $id);
    public function login(string $login, string $password);
}
