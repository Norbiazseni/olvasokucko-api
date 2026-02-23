<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /*GET /api/books – Listázza az összes könyvet.
           */


    public function index()
    {
        $books = Book::all();
        return response()->json($books, 200);
    }

     /*GET /api/books/{query} – Listázza a query-nek megfelelő íróval vagy címmel
     rendelkező könyveket!*/
    /**
     * Store a newly created resource in storage.
     */
    public function search($query)
    {
        $books = Book::where('title', 'like', "%$query%")
            ->orWhere('author', 'like', "%$query%")
            ->get();

        return response()->json($books, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        //
    }
}
