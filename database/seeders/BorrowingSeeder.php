<?php

namespace Database\Seeders;


use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = Book::all();

        // 4 returned, 3 borrowed (not yet due), 3 overdue
        $records = [
            ['returned', 'Ana Reyes', '2024-0001'],
            ['returned', 'Ben Cruz', '2024-0002'],
            ['returned', 'Carla Santos', '2024-0003'],
            ['returned', 'Dan Lopez', '2024-0004'],
            ['borrowed', 'Ella Garcia', '2024-0005'],
            ['borrowed', 'Faith Ramos', '2024-0006'],
            ['borrowed', 'Gio Mendoza', '2024-0007'],
            ['overdue', 'Hana Torres', '2024-0008'],
            ['overdue', 'Ian Flores', '2024-0009'],
            ['overdue', 'Jade Villanueva', '2024-0010'],
        ];

        foreach ($records as $i => [$status, $name, $idNumber]) {
            $book = $books[$i];

            $data = [
                'book_id' => $book->id,
                'borrower_name' => $name,
                'borrower_id_number' => $idNumber,
            ];

            if ($status === 'returned') {
                $data += [
                    'borrowed_at' => today()->subDays(20),
                    'due_date' => today()->subDays(6),
                    'returned_at' => today()->subDays(8),
                ];
            } elseif ($status === 'borrowed') {
                $data += [
                    'borrowed_at' => today()->subDays(2),
                    'due_date' => today()->addDays(5),
                ];
            } else {
                $data += [
                    'borrowed_at' => today()->subDays(20),
                    'due_date' => today()->subDays(5),
                ];
            }

            Borrowing::create($data);

            if ($status !== 'returned') {
                $book->decrement('copies_available');
            }
        }
    }
}
