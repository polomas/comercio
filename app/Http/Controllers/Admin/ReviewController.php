<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ColumnPreference;
use App\Models\Review;
use App\Services\Admin\ReviewService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ReviewController extends Controller
{
    protected ReviewService $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    /**
     * Display a listing of the reviews.
     */
    public function index()
    {
        Session::put('page', 'reviews');

        $result = $this->reviewService->review();
        if ($result['status'] === 'error') {
            return redirect('admin/dashboard')->with('error_message', $result['message']);
        }

        $reviews = $result['reviews'];
        $reviewsModule = $result['permissions'];

        $columnPrefs = ColumnPreference::where('admin_id', Auth::guard('admin')->id())
            ->where('table_name', 'reviews')->first();

        $reviewsSavedOrder = $columnPrefs ? json_decode($columnPrefs->column_order, true) : null;
        $reviewsHiddenCols = $columnPrefs ? json_decode($columnPrefs->hidden_columns, true) : [];

        return view('admin.reviews.index')->with(compact(
            'reviews',
            'reviewsModule',
            'reviewsSavedOrder',
            'reviewsHiddenCols'
        ));
    }

    /**
     * Show the form for creating a new review manually.
     */
    public function create()
    {
        $title = 'Add Review';
        $review = new Review();
        return view('admin.reviews.add_edit_review', compact('title', 'reviw'));
    }

    /**
     * Store a newly created review.
     */
    public function store(Request $request)
    {
        $message = $this->reviewService->addEditReview($request);
        return redirect()->route('admin.reviews.index')->with('success_message', $message);
    }

    /**
     * Show the form for editing the specified review.
     */
    public function edit(string $id)
    {
        $title = 'Add Review';
        $review = Review::findOrFail($id);
        return view('admin.reviews.add_edit_review', compact('title', 'review'));
    }

    /**
     * Update the specified review.
     */
    public function update(Request $request, $id)
    {
        $request->merge(['id' => $id]);
        $message = $this->reviewService->addEditReview($request);
        return redirect()->route('reviews.index')->with('success_message', $message);
    }

    /**
     * Remove the specified review.
     */
    public function destroy(string $id)
    {
        $result = $this->reviewService->deleteReview($id);

        // Para peticiones AJAX, devolver JSON
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => $result['status'] === 'success',
                'message' => $result['message']
            ]);
        }

        // Para peticiones normales, redireccionar
        return redirect()->route('admin.reviews.index')->with($result['status'] . '_message', $result['message']);
    }

    /**
     * Toggle review status via AJAX.
     */
    public function updateReviewStatus(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            $status = $this->reviewService->updateReviewStatus($data);
            return response()->json([
                'success' => true,
                'status' => $status,
                'review_id' => $data['review_id']
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Solicitud no válida']);
    }
}
