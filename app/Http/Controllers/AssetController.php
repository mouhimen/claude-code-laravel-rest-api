<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssetRequest;
use App\Http\Requests\UpdateAssetRequest;
use App\Http\Resources\AssetResource;
use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class AssetController extends Controller
{
    /**
     * List the signed-in user's assets.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        return AssetResource::collection(
            $request->user()->assets()->latest()->paginate(20)
        );
    }

    public function store(StoreAssetRequest $request): AssetResource
    {
        $asset = $request->user()->assets()->create($request->validated());

        return new AssetResource($asset);
    }

    public function show(Asset $asset): AssetResource
    {
        Gate::authorize('view', $asset);

        return new AssetResource($asset);
    }

    public function update(UpdateAssetRequest $request, Asset $asset): AssetResource
    {
        Gate::authorize('update', $asset);

        $asset->update($request->validated());

        return new AssetResource($asset);
    }

    public function destroy(Asset $asset): Response
    {
        Gate::authorize('delete', $asset);

        $asset->delete();

        return response()->noContent();
    }
}
