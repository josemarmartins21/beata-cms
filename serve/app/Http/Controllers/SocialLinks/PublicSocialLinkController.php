<?php

namespace App\Http\Controllers\SocialLinks;

use App\Http\Controllers\Controller;
use App\Http\Resources\Public\SocialLinks\PublicSocialLinkResource;
use App\Services\SocialLinks\Contracts\SocialLinkInterface;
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
