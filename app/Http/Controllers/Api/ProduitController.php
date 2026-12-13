<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\DTOs\Produit\UpdateProduitDTO;
use App\Http\Requests\Produit\UpdateProduitRequest;

class ProduitController extends Controller
{
    public function index(): JsonResponse
    {
        $produits = Produit::all();

        return response()->json($produits, 200);
    }

    public function show(int $id): JsonResponse
    {
        $produit = Produit::findOrFail($id);

        return response()->json($produit, 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:0',
        ]);

        $produit = Produit::create($validated);

        return response()->json($produit, 201);
    }
    public function update(
UpdateProduitRequest $request, int $id
): JsonResponse
{
$data = $request->validated();
$dto = new UpdateProduitDTO(
nom: $data['nom'] ?? null,
prix: isset($data['prix']) ? (float) $data['prix'] : null,
quantite: isset($data['quantite'])
? (int) $data['quantite'] : null
);
$produit = $this->produitService->update($id, $dto);
return (new ProduitResource($produit))->response();
}

}
