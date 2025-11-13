<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(): Response
    {
        // Données simulées de posts
        $posts = [
            [
                'id' => 1,
                'author' => 'Zak',
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400',
                'title' => 'Magnifique paysage de montagne',
                'likes' => 42
            ],
            [
                'id' => 2,
                'author' => 'Youness',
                'image' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=400',
                'title' => 'Nature sauvage',
                'likes' => 38
            ],
            [
                'id' => 3,
                'author' => 'Zak',
                'image' => 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=400',
                'title' => 'Coucher de soleil',
                'likes' => 67
            ],
            [
                'id' => 4,
                'author' => 'Youness',
                'image' => 'https://images.unsplash.com/photo-1472214103451-9374bd1c798e?w=400',
                'title' => 'Forêt mystique',
                'likes' => 54
            ],
            [
                'id' => 5,
                'author' => 'Zak',
                'image' => 'https://images.unsplash.com/photo-1475924156734-496f6cac6ec1?w=400',
                'title' => 'Plage paradisiaque',
                'likes' => 89
            ],
            [
                'id' => 6,
                'author' => 'Youness',
                'image' => 'https://images.unsplash.com/photo-1518837695005-2083093ee35b?w=400',
                'title' => 'Océan bleu',
                'likes' => 73
            ]
        ];

        return $this->render('home/index.html.twig', [
            'posts' => $posts,
        ]);
    }
}