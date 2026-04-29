<?php

namespace App\Controller;

use camilord\utilus\String\DateTimeUtil;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


class DefaultController extends BaseController
{
    #[Route('/', name: 'default_index')]
    public function indexAction(): JsonResponse
    {
        return $this->json([
            'message' => 'Hello World!',
            'timestamp' => DateTimeUtil::now(),
        ]);
    }
}