<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    #[Route('/api/products', name: 'app_api_products', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $products = [
            ['id' => 1, 'name' => 'Produit A', 'price' => 19.99, 'in_stock' => true,  'description' => 'Produit de test A'],
            ['id' => 2, 'name' => 'Produit B', 'price' => 29.99, 'in_stock' => false, 'description' => 'Produit de test B'],
            ['id' => 3, 'name' => 'Produit C', 'price' => 9.99,  'in_stock' => true,  'description' => 'Produit de test C'],
        ];

        return $this->json([
            'success' => true,
            'count' => count($products),
            'data' => $products,
        ]);
    }
}