<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSocialLinkRequest;
use App\Http\Requests\UpdateSocialLinkRequest;
use App\Http\Resources\Admin\SocialLinkResource;
use App\Models\SocialLink;
use App\Services\Contracts\SocialLinkInterface;
use App\Traits\HttpResponse;

class SocialLinkController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly SocialLinkInterface $socialLinkService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return $this->success(SocialLinkResource::collection($this->socialLinkService->index()));
        } catch (\Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSocialLinkRequest $request)
    {
        try {
            $socialLink = $this->socialLinkService->store($request->validated());

            return $this->success(new SocialLinkResource($socialLink), 'Link de rede social criado com sucesso.', 201);
        } catch (\Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSocialLinkRequest $request, SocialLink $socialLink)
    {
        try {
            $socialLink = $this->socialLinkService->update($request->validated(), $socialLink);

            return $this->success(new SocialLinkResource($socialLink), 'Link de rede social actualizado com sucesso.');
        } catch (\Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SocialLink $socialLink)
    {
        try {
            $this->socialLinkService->delete($socialLink);

            return $this->success([], 'Link de rede social excluído com sucesso.');
        } catch (\Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }
}
