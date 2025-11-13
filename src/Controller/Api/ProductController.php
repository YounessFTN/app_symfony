<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/products')]
final class ProductController extends AbstractController
{
    // Simule une base de données en mémoire
    private static array $products = [
        1 => ['id' => 1, 'name' => 'Produit A', 'price' => 19.99, 'in_stock' => true, 'description' => 'Produit de test A'],
        2 => ['id' => 2, 'name' => 'Produit B', 'price' => 29.99, 'in_stock' => false, 'description' => 'Produit de test B'],
        3 => ['id' => 3, 'name' => 'Produit C', 'price' => 9.99, 'in_stock' => true, 'description' => 'Produit de test C'],
    ];
    
    private static int $nextId = 4;

    // GET - Liste tous les produits
    #[Route('', name: 'app_api_products_list', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return $this->json([
            'success' => true,
            'count' => count(self::$products),
            'data' => array_values(self::$products),
        ]);
    }

    // GET - Récupère un produit par ID
    #[Route('/{id}', name: 'app_api_products_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        if (!isset(self::$products[$id])) {
            return $this->json([
                'success' => false,
                'message' => 'Produit non trouvé',
            ], 404);
        }

        return $this->json([
            'success' => true,
            'data' => self::$products[$id],
        ]);
    }

    // POST - Crée un nouveau produit
    #[Route('', name: 'app_api_products_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        // Validation simple
        if (empty($data['name']) || !isset($data['price'])) {
            return $this->json([
                'success' => false,
                'message' => 'Le nom et le prix sont requis',
            ], 400);
        }

        $product = [
            'id' => self::$nextId,
            'name' => $data['name'],
            'price' => (float) $data['price'],
            'in_stock' => $data['in_stock'] ?? true,
            'description' => $data['description'] ?? '',
        ];

        self::$products[self::$nextId] = $product;
        self::$nextId++;

        return $this->json([
            'success' => true,
            'message' => 'Produit créé avec succès',
            'data' => $product,
        ], 201);
    }

    // PUT - Met à jour complètement un produit
    #[Route('/{id}', name: 'app_api_products_update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        if (!isset(self::$products[$id])) {
            return $this->json([
                'success' => false,
                'message' => 'Produit non trouvé',
            ], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (empty($data['name']) || !isset($data['price'])) {
            return $this->json([
                'success' => false,
                'message' => 'Le nom et le prix sont requis',
            ], 400);
        }

        self::$products[$id] = [
            'id' => $id,
            'name' => $data['name'],
            'price' => (float) $data['price'],
            'in_stock' => $data['in_stock'] ?? true,
            'description' => $data['description'] ?? '',
        ];

        return $this->json([
            'success' => true,
            'message' => 'Produit mis à jour avec succès',
            'data' => self::$products[$id],
        ]);
    }

    // PATCH - Met à jour partiellement un produit
    #[Route('/{id}', name: 'app_api_products_patch', methods: ['PATCH'])]
    public function patch(int $id, Request $request): JsonResponse
    {
        if (!isset(self::$products[$id])) {
            return $this->json([
                'success' => false,
                'message' => 'Produit non trouvé',
            ], 404);
        }

        $data = json_decode($request->getContent(), true);

        // Met à jour uniquement les champs fournis
        foreach (['name', 'price', 'in_stock', 'description'] as $field) {
            if (isset($data[$field])) {
                self::$products[$id][$field] = $field === 'price' 
                    ? (float) $data[$field] 
                    : $data[$field];
            }
        }

        return $this->json([
            'success' => true,
            'message' => 'Produit partiellement mis à jour',
            'data' => self::$products[$id],
        ]);
    }

    // DELETE - Supprime un produit
    #[Route('/{id}', name: 'app_api_products_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        if (!isset(self::$products[$id])) {
            return $this->json([
                'success' => false,
                'message' => 'Produit non trouvé',
            ], 404);
        }

        $product = self::$products[$id];
        unset(self::$products[$id]);

        return $this->json([
            'success' => true,
            'message' => 'Produit supprimé avec succès',
            'data' => $product,
        ]);
    }

    // Route bonus - Recherche de produits
    #[Route('/search', name: 'app_api_products_search', methods: ['GET'])]
    public function search(Request $request): JsonResponse
    {
        $query = $request->query->get('q', '');
        $inStock = $request->query->get('in_stock');

        $results = array_filter(self::$products, function($product) use ($query, $inStock) {
            $matchQuery = empty($query) || 
                stripos($product['name'], $query) !== false || 
                stripos($product['description'], $query) !== false;
            
            $matchStock = $inStock === null || 
                $product['in_stock'] === filter_var($inStock, FILTER_VALIDATE_BOOLEAN);
            
            return $matchQuery && $matchStock;
        });

        return $this->json([
            'success' => true,
            'count' => count($results),
            'data' => array_values($results),
        ]);
    }
}