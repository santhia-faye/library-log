<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $books = Book::take(10)->get();

        foreach ($books as $index => $book) {

            if ($index < 4) {
                $borrowedAt = now()->subDays(10);
                $dueDate = now()->subDays(3);
                $returnedAt = now()->subDays(2);
            } elseif ($index < 7) {
                $borrowedAt = now();
                $dueDate = now()->addDays(7);
                $returnedAt = null;
            } else {
                $borrowedAt = now()->subDays(14);
                $dueDate = now()->subDays(7);
                $returnedAt = null;
            }

            $book->borrowings()->create([
                'borrower_name' => $faker->name(),
                'borrower_id_number' => $faker->numerify('########'),
                'borrowed_at' => $borrowedAt->toDateString(),
                'due_date' => $dueDate->toDateString(),
                'returned_at' => $returnedAt?->toDateString(),
            ]);

            if ($returnedAt === null) {
                $book->decrement('copies_available');
            }
        }
    }
}
