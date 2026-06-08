<?php

namespace App\Controller\User;

use App\Repository\UserDataRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class GetPublicUserBords extends AbstractController
{
    public function __construct(
        private readonly UserDataRepository $userDataRepository,
    ) {}

    #[Route('/api/public/user/{id}/bords', name: 'api_public_user_bords', methods: ['GET'])]
    public function __invoke(int $id): JsonResponse
    {
        $userData = $this->userDataRepository->find($id);

        if (!$userData) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }

        return new JsonResponse([]);
    }
}
