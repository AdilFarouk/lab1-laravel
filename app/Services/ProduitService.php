<?php

namespace App\Services;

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
}
