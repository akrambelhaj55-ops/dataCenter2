<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Http\Resources\ResourceResource;

class ResourceApiController extends Controller
{
    public function index()
    {
        // On récupère tout le matériel et on le passe par la Resource de sérialisation
        $resources = Resource::with('category')->get();
        return ResourceResource::collection($resources);
    }
}
