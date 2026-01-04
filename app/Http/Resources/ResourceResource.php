<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResourceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'nom_materiel' => $this->name,
        'categorie' => $this->category->name ?? 'N/A',
        'statut' => $this->status, // available, busy, etc.
        'ajoute_le' => $this->created_at->format('d/m/Y'),
    ];
}
}
