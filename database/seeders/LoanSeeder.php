<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Loan;


class LoanSeeder extends Seeder
{
    public function run(): void
    {
        $book = Book::first();

        if ($book != null && $book->available_copies > 0) {
            Loan::create([
                'book_id' => $book->id,
                'borrower_name' => 'Kumalalala Savesta'
            ]);
            $book->decrement('available_copies');
        }
        Loan::factory()->count(3)->create();
    }
}
