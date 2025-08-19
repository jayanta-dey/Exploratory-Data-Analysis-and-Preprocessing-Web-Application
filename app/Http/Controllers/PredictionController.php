<?php

namespace App\Http\Controllers;

use App\Services\PredictionService;
use Illuminate\Http\Request;

class PredictionController extends Controller
{
    public function __construct(private PredictionService $service)
    {
    }

    public function predict(Request $request)
    {
        $data = $request->validate([
            'text' => ['required','string','min:3'],
        ]);

        $result = $this->service->predict($data['text']);
        return response()->json($result);
    }
}
