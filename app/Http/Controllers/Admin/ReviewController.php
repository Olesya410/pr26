<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review; // Предполагается, что у вас есть модель Review

class ReviewController extends Controller
{
    // Список отзывов
    public function index()
    {
        $reviews = Review::all(); // Или с пагинацией: Review::paginate(10);
        return view('admin.reviews.index', compact('reviews'));
    }

    // Просмотр конкретного отзыва
    public function show($id)
    {
        $review = Review::findOrFail($id);
        return view('admin.reviews.show', compact('review'));
    }

    public function approve($id)
    {

        $review = Review::findOrFail($id);
       $review->update(['is_approved' => 1]);
        $review->save();
        return redirect()->back()->with('success', 'Отзыв успешно одобрен.');
    }

    // В вашем контроллере, который вызывает этот шаблон
        public function showApproveForm($id)
        {
            $review = Review::findOrFail($id);
            return view('approve', compact('review'));
        }
}