<?php

namespace App\Services;

use Illuminate\Support\Collection;
use App\Models\Organization;

class OrganizationSearchService
{

    public function getByBuilding(int $buildingId): Collection
    {
        return Organization::where('building_id', $buildingId)->get();
    }

    public function getByActivitySubtree(int $activityId)
    {

        $organizations = Organization::query()->whereHas('activities', function ($query) use ($activityId) {
            $query->where('id', $activityId);
        })->with('activities', function ($query) {
            $query->with([
                'children',
                'parent',
            ]);
        })->get();

        return $organizations;
    }

    public function getByRadius(float $inputLat, float $inputLng, int $radiusKm): Collection
    {
        $orgs = Organization::query()
            ->join('buildings', 'organizations.building_id', '=', 'buildings.id')
            ->select('organizations.*')
            ->selectRaw("
                6371 * acos(
                cos(radians(?)) *
                cos(radians(buildings.latitude)) *
                cos(radians(buildings.longitude) - radians(?)) +
                sin(radians(?)) *
                sin(radians(buildings.latitude))) AS distance_km", [$inputLat, $inputLng, $inputLat])
            ->having('distance_km', '<', $radiusKm)
            ->orderBy('distance_km')
            ->get();

        return $orgs;
    }

    public function getById(int $id): Organization
    {
        return Organization::query()->findOrFail($id);
    }


    public function searchByName(string $name): ?Organization
    {
        return Organization::query()->where('name', $name)->firstOrFail();
    }
}
