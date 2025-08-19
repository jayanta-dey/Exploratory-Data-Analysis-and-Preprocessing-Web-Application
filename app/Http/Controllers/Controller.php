<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}

class PredictionController extends Controller
{
    public function __construct(private PredictionService $service) {}

    public function predict(Request $request)
    {
        $data = $request->validate([
            'text' => ['required','string','min:3'],
        ]);

        $result = $this->service->predict($data['text']);
        return response()->json($result);
    }
}
