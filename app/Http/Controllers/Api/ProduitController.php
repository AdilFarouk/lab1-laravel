<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProduitService;
use Illuminate\Http\JsonResponse;

class ProduitController extends Controller
{
    public function __construct(
        private ProduitService $produitService
    ) {}

    public function index()
    {
        $produits = $this->produitService->getAll();
        return response()->json($produits, 200);
    }

    public function show(int $id): JsonResponse
    {
        $produit = $this->produitService->getById($id);
        return response()->json($produit, 200);
    }
}
