<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['status' => ['nullable', Rule::in(Review::STATUSES)], 'rating' => 'nullable|integer|between:1,5', 'name' => 'nullable|string|max:60']);
        $counts = Review::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $reviews = Review::when($request->status, fn ($q, $value) => $q->where('status', $value))
            ->when($request->rating, fn ($q, $value) => $q->where('rating', $value))
            ->when($request->name, fn ($q, $value) => $q->where('display_name', 'like', '%'.$value.'%'))
            ->latest('id')->paginate(15)->withQueryString();

        return view('admin.reviews', compact('counts', 'reviews'));
    }

    public function moderate(Request $request, Review $review, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate(['action' => 'required|in:approved,rejected,hidden,delete', 'revision' => 'required|integer']);
        DB::transaction(function () use ($request, $review, $audit, $data) {
            $row = Review::lockForUpdate()->findOrFail($review->id);
            abort_if($row->revision !== (int) $data['revision'], 409);
            $old = $row->status;
            $action = $data['action'];
            if ($action === 'delete') {
                $row->delete();
            } else {
                abort_unless(in_array($action, $row->actions(), true), 422);
                $row->status = $action;
                $row->reviewed_by = $request->user()->id;
                $row->reviewed_at = now();
                $row->revision++;
                $row->save();
            }
            $audit->log('review.'.$action, $request->user(), $row, ['status' => $old], ['status' => $action], $request);
        });

        return back()->with('review_updated', true);
    }
}
