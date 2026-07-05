<?php

namespace App\Http\Controllers;

use App\Interfaces\UserServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function __construct(
        protected UserServiceInterface $userService
    ) {}

    public function show($id): JsonResponse
    {
        $user = $this->userService->getUser($id);

        if (!$user) {
            return response()->json([
                'result' => false,
                'message' => 'Usuario no encontrado'
            ], 404);
        }

        return response()->json([
            'result' => true,
            'message' => 'Usuario encontrado',
            'data' => $user
        ], 200);
    }
}
