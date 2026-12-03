<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\GetLibreSpeedSpeedtestServers;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LibreSpeedController extends ApiController
{
    /**
     * GET /api/v1/librespeed/list-servers
     * List available LibreSpeed speedtest servers.
     */
    public function __invoke(Request $request)
    {
        if ($request->user()->tokenCant('ookla:list-servers')) {
            return $this->sendResponse(
                data: null,
                message: 'You do not have permission to view speedtest servers.',
                code: Response::HTTP_FORBIDDEN,
            );
        }

        $servers = GetLibreSpeedSpeedtestServers::forApi();

        return $this->sendResponse(
            data: $servers,
            message: 'Speedtest servers fetched successfully.'
        );
    }
}
