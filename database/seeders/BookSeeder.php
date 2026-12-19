<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Replaces all books with a catalog of real titles.
 * Years are the year of first publication (reference books: the listed edition).
 * Safe to re-run: it only touches books (and their loans), never users.
 */
class BookSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        Loan::query()->delete();
        Book::query()->delete();

        $catalog = [
            'Filipiniana' => [
                ['Noli Me Tangere', 'José Rizal', 1887],
                ['El Filibusterismo', 'José Rizal', 1891],
                ['Florante at Laura', 'Francisco Balagtas', 1838],
                ['Banaag at Sikat', 'Lope K. Santos', 1906],
                ['The Woman Who Had Two Navels', 'Nick Joaquin', 1961],
                ['The Pretenders', 'F. Sionil José', 1962],
                ['Po-on', 'F. Sionil José', 1984],
                ['Dekada \'70', 'Lualhati Bautista', 1983],
                ['Bata, Bata... Pa\'no Ka Ginawa?', 'Lualhati Bautista', 1983],
                ['Gapô', 'Lualhati Bautista', 1988],
                ['State of War', 'Ninotchka Rosca', 1988],
                ['Dogeaters', 'Jessica Hagedorn', 1990],
                ['Smaller and Smaller Circles', 'F.H. Batacan', 2002],
                ['Ilustrado', 'Miguel Syjuco', 2010],
            ],
            'Fiction' => [
                ['To Kill a Mockingbird', 'Harper Lee', 1960],
                ['1984', 'George Orwell', 1949],
                ['Animal Farm', 'George Orwell', 1945],
                ['The Great Gatsby', 'F. Scott Fitzgerald', 1925],
                ['Pride and Prejudice', 'Jane Austen', 1813],
                ['The Catcher in the Rye', 'J.D. Salinger', 1951],
                ['The Hobbit', 'J.R.R. Tolkien', 1937],
                ['Harry Potter and the Philosopher\'s Stone', 'J.K. Rowling', 1997],
                ['The Alchemist', 'Paulo Coelho', 1988],
                ['One Hundred Years of Solitude', 'Gabriel García Márquez', 1967],
                ['Brave New World', 'Aldous Huxley', 1932],
                ['The Little Prince', 'Antoine de Saint-Exupéry', 1943],
                ['Crime and Punishment', 'Fyodor Dostoevsky', 1866],
                ['Jane Eyre', 'Charlotte Brontë', 1847],
                ['Don Quixote', 'Miguel de Cervantes', 1605],
                ['The Kite Runner', 'Khaled Hosseini', 2003],
                ['Life of Pi', 'Yann Martel', 2001],
                ['Fahrenheit 451', 'Ray Bradbury', 1953],
                ['Lord of the Flies', 'William Golding', 1954],
                ['The Old Man and the Sea', 'Ernest Hemingway', 1952],
            ],
            'Science' => [
                ['A Brief History of Time', 'Stephen Hawking', 1988],
                ['The Selfish Gene', 'Richard Dawkins', 1976],
                ['Cosmos', 'Carl Sagan', 1980],
                ['On the Origin of Species', 'Charles Darwin', 1859],
                ['Silent Spring', 'Rachel Carson', 1962],
                ['The Immortal Life of Henrietta Lacks', 'Rebecca Skloot', 2010],
            ],
            'History' => [
                ['Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 2011],
                ['Guns, Germs, and Steel', 'Jared Diamond', 1997],
                ['The Diary of a Young Girl', 'Anne Frank', 1947],
                ['A People\'s History of the United States', 'Howard Zinn', 1980],
            ],
            'Technology' => [
                ['Clean Code', 'Robert C. Martin', 2008],
                ['The Pragmatic Programmer', 'Andrew Hunt and David Thomas', 1999],
                ['Code Complete', 'Steve McConnell', 1993],
                ['Introduction to Algorithms', 'Thomas H. Cormen, Charles E. Leiserson, Ronald L. Rivest, Clifford Stein', 1990],
                ['Design Patterns', 'Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides', 1994],
                ['Refactoring', 'Martin Fowler', 1999],
                ['Eloquent JavaScript', 'Marijn Haverbeke', 2011],
            ],
            'Self-Help' => [
                ['Atomic Habits', 'James Clear', 2018],
                ['The 7 Habits of Highly Effective People', 'Stephen R. Covey', 1989],
                ['How to Win Friends and Influence People', 'Dale Carnegie', 1936],
                ['Rich Dad Poor Dad', 'Robert T. Kiyosaki', 1997],
                ['Thinking, Fast and Slow', 'Daniel Kahneman', 2011],
                ['Deep Work', 'Cal Newport', 2016],
            ],
            'Reference' => [
                ['Merriam-Webster\'s Collegiate Dictionary (11th Edition)', 'Merriam-Webster', 2003],
                ['The Chicago Manual of Style (17th Edition)', 'University of Chicago Press', 2017],
                ['Publication Manual of the American Psychological Association (7th Edition)', 'American Psychological Association', 2019],
                ['The Elements of Style', 'William Strunk Jr. and E.B. White', 1959],
                ['Roget\'s Thesaurus', 'Peter Mark Roget', 1852],
            ],
        ];

        foreach ($catalog as $categoryName => $books) {
            $categoryId = Category::where('name', $categoryName)->value('id');

            foreach ($books as [$title, $author, $year]) {
                Book::create([
                    'title' => $title,
                    'author' => $author,
                    'year' => $year,
                    'category_id' => $categoryId,
                    'cover' => 'auto-covers/' . Str::slug($title) . '.svg',
                ]);
            }
        }
    }
}
