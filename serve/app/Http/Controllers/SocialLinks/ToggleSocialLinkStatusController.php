<?php

namespace App\Http\Controllers\SocialLinks;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\SocialLinks\SocialLinkResource;
use App\Models\SocialLink;
use App\Services\SocialLinks\Contracts\SocialLinkInterface;
use App\Traits\HttpResponse;
use Exception;

class ToggleSocialLinkStatusController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly SocialLinkInterface $socialLinkService) {}

    public function __invoke(SocialLink $socialLink)
    {
        try {
            $updatedSocialLink = $this->socialLinkService->toggle($socialLink);

            $message = $updatedSocialLink->is_active
                ? 'Link de rede social activado com sucesso.'
                : 'Link de rede social desactivado com sucesso.';

            return $this->success(
                new SocialLinkResource($updatedSocialLink),
                $message
            );
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
