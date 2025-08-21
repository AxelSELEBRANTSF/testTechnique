<?php
namespace App\Controller;

use App\Entity\Users;
use App\Repository\UsersRepository;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

#[Route('/api/auth')]
class AuthController extends AbstractController
{
    private UsersRepository $userRepository;

    public function __construct(UsersRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    #[Route('/register', name: 'register', methods: ['POST'])]
    public function register(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!$data['email'] || !$data['password']) {
            return $this->json(['error' => 'Email and password required'], 400);
        }

        $user = new Users();
        $user->setEmail($data['email']);
        $user->setPassword(password_hash($data['password'], PASSWORD_BCRYPT));

        $this->userRepository->save($user, true);

        return $this->json(['message' => 'User created'], 201);
    }

    #[Route('/login', name: 'login', methods: ['POST'])]
    public function login(Request $request, JWTEncoderInterface $jwtEncoder): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $user = $this->userRepository->findByEmail($data['email']);

        if (!$user || !password_verify($data['password'], $user->getPassword())) {
            return $this->json(['error' => 'Invalid credentials'], 401);
        }

        $token = $jwtEncoder->encode(['id' => $user->getId(), 'email' => $user->getEmail()]);

        return $this->json(['token' => $token]);
    }
}
