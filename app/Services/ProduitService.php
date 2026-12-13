<?php

namespace App\Services;

use App\DTOs\Produit\CreateProduitDTO;
use App\Models\Produit;

class ProduitService
{
    public function getAll()
    {
        return Produit::all();
    }

    public function getById(int $id): Produit
    {
        return Produit::findOrFail($id);
    }

    public function create(CreateProduitDTO $dto): Produit
    {
        return Produit::create($dto->toArray());
    }
}
