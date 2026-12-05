<?php

namespace App\Http\Controllers\SocialLinks;

use App\Http\Controllers\Controller;
use App\Http\Requests\SocialLinks\StoreSocialLinkRequest;
use App\Http\Requests\SocialLinks\UpdateSocialLinkRequest;
use App\Http\Resources\Admin\SocialLinks\SocialLinkResource;
use App\Models\SocialLink;
use App\Services\SocialLinks\Contracts\SocialLinkInterface;
use App\Traits\HttpResponse;
use App\Traits\PermissionChecker;
use Exception;

class SocialLinkController extends Controller
{
    use HttpResponse, PermissionChecker;

    public function __construct(private readonly SocialLinkInterface $socialLinkService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $this->checkPermission('viewAny', SocialLink::class);

            return $this->success(SocialLinkResource::collection($this->socialLinkService->index()));
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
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
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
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
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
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
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
