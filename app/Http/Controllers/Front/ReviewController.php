<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Front\ReviewSubmitRequest;
use App\Services\Front\ReviewService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ReviewController extends Controller
{
    protected ReviewService $service;

    public function __construct(ReviewService $service)
    {
        $this->service = $service;
    }

    // En tu ReviewController
    public function store(ReviewSubmitRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        Log::info('Review submission data:', $data); // Agrega este log

        $result = $this->service->addReview($data);

        Log::info('Review submission result:', $result); // Y este

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($result, $result['status'] === 'success' ? 200 : 422);
        }

        return back()->with($result['status'] . '_message', $result['message']);
    }
}
