<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchByName;
use App\Http\Resources\OrganizationResource;
use App\Services\OrganizationSearchService;
use Illuminate\Http\Request;

class Organization extends Controller
{
    public function __construct(private OrganizationSearchService $organizationSearchSrvice){}

    public function getByBuilding(int $buildingId)
    {  
        $organizations = $this->organizationSearchSrvice->getByBuilding($buildingId);

        return $organizations->toResourceCollection();
    }

    public function getByActivitySubtree($activityId)
    {
        $organizations = $this->organizationSearchSrvice->getByActivitySubtree($activityId);

         return $organizations->toResourceCollection();
    }

    public function searchByName (SearchByName $request)
    {
        $organization = $this->organizationSearchSrvice->searchByName(name: $request->search);

        return $organization->toResource();
    }

    public function show (int $id)
    {
        $organization = $this->organizationSearchSrvice->getById($id);

        return OrganizationResource::make($organization);
    }

    public function getByRadius(Request $request)
    {
        $organizations = $this->organizationSearchSrvice->getByRadius(inputLat: $request->inputLat, inputLng: $request->inputLng, radiusKm: $request->radiusKm);

        return $organizations->toResourceCollection();
    }
}
