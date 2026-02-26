<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use App\Models\Book;

class LoanController extends Controller
{
    public function index()
    {
        return response()->json(Loan::with('book')->get(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255'
        ]);

        $book = Book::findOrFail($validated['book_id']);
        if ($book->available_copies < 1) {
            return response()->json(['message' => 'No available copies of this book.'], 400);
        }

        $loan = Loan::create($validated);
        $book->decrement('available_copies');

        return response()->json($loan, 201);
    }


    public function update($id)
    {
        $loan = Loan::findorfail($id);
        if ($loan->returned_at !== null) {
            return response()->json(['message' => 'Már vissza lett hozva.'], 400);
        }

        $loan->update(['returned_at' => now()]);
        $loan->book->increment('available_copies');
        return response()->json(['message' => 'Sikeresen visszahozva.', 'loan'], 200);
    }
}
