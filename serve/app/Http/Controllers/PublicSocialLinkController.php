<?php

namespace App\Http\Controllers;

use App\Http\Resources\Public\PublicSocialLinkResource;
use App\Services\Contracts\SocialLinkInterface;
use App\Traits\HttpResponse;
use Exception;
use Illuminate\Http\Request;

class PublicSocialLinkController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly SocialLinkInterface $socialLinkService) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        try {
            return $this->success(PublicSocialLinkResource::collection(
                $this->socialLinkService->publicIndex()
            ));
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
