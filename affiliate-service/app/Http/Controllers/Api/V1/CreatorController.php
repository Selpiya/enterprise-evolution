<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanCreatorRequest;
use App\Http\Requests\PerbaruiCreatorRequest;
use App\Http\Resources\CreatorResource;
use App\Events\CreatorIdentityTerdaftar;
use App\Models\Creator;
use App\Models\CreatorIdentityMapping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CreatorController extends Controller
{
    // Menampilkan daftar Creator.
    public function index(Request $request)
    {
        $filter = $request->validate([
            'status' => [
                'sometimes',
                'string',
                'max:20',
            ],
        ]);

        $query = Creator::query()
            ->with('identityMapping')
            ->orderBy('name');

        if (isset($filter['status'])) {
            $query->where('status', $filter['status']);
        }

        $perPage = min(
            max((int) $request->query('per_page', 15), 1),
            100
        );

        return CreatorResource::collection(
            $query->paginate($perPage)
        );
    }

    // Mendaftarkan Creator dan identity mapping.
    public function store(SimpanCreatorRequest $request)
    {
        $validated = $request->validated();

        $keycloakSub = $validated['keycloak_sub'];

        unset($validated['keycloak_sub']);

        $creator = DB::transaction(function () use (
            $validated,
            $keycloakSub
        ) {
            $creator = Creator::create($validated);

            CreatorIdentityMapping::create([
                'keycloak_sub' => $keycloakSub,
                'creator_id' => $creator->creator_id,
            ]);

            return $creator;
        });

        // Mengirim identitas Creator ke Monitoring Service.
        CreatorIdentityTerdaftar::dispatch(
            $keycloakSub,
            $creator->creator_id
        );

        return (new CreatorResource(
            $creator->load('identityMapping')
        ))
            ->response()
            ->setStatusCode(201);
    }

    // Menampilkan detail Creator.
    public function show(Creator $creator)
    {
        return new CreatorResource(
            $creator->load('identityMapping')
        );
    }

    // Memperbarui data Creator.
    public function update(
        PerbaruiCreatorRequest $request,
        Creator $creator
    ) {
        $creator->update(
            $request->validated()
        );

        return new CreatorResource(
            $creator->refresh()->load('identityMapping')
        );
    }
}
