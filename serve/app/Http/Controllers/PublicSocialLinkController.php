<?php

namespace App\Http\Controllers;

use App\Http\Resources\Public\PublicSocialLinkResource;
use App\Models\SocialLink;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PublicSocialLinkController extends Controller
{
    use HttpResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        try {
            return $this->success(PublicSocialLinkResource::collection(
                SocialLink::select('platform', 'url')->where('is_active', true)
                    ->get())
            );
        } catch (\Throwable $exception) {
            Log::error('PublicSocialLinkController - __invoke method failed', [
                'message' => $exception->getMessage(),
            ]);

            return $this->error('Erro ao recuperar links de redes sociais. Tente novamente.');
        }
    }
}
