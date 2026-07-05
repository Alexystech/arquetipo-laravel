<?php

namespace App\Services;

use App\Interfaces\UserRepositoryInterface;
use App\Interfaces\UserServiceInterface;
use Illuminate\Support\Facades\Auth;

class UserService implements UserServiceInterface
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {
    }

    public function getAllUsers()
    {
        // Aquí iría tu lógica de negocio antes de acceder a base de datos
        return $this->userRepository->getAll();
    }

    public function getUser(int $id)
    {
        return $this->userRepository->getById($id);
    }

    public function login(string $login, string $password)
    {
        $user = $this->userRepository->getByLogin($login);

        if (!$user || !\Illuminate\Support\Facades\Hash::check($password, $user->password)) {
            return null;
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }
}
