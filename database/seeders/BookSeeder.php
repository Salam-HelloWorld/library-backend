<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void

    {

        $novels = Category::where('name', 'Novels')->first();
        $programming = Category::where('name', 'Programming')->first();
        $selfDev = Category::where('name', 'Self Development')->first();
        $history = Category::where('name', 'History & Thought')->first();
        $science = Category::where('name', 'Science')->first();
        $religious = Category::where('name', 'Religious')->first();

        $books = [
            // --- Novels (7 books) ---
            [
                'category_id' => $novels->id,
                'title' => 'Land of Zikola',
                'author' => 'Amr Abdel Hamid',
                'description' => 'A fantasy novel set in a land where people trade using units of intelligence instead of money.',
                'quantity' => 7,
                'price' => 8.00,
            ],
            [
                'category_id' => $novels->id,
                'title' => 'Crime and Punishment',
                'author' => 'Fyodor Dostoevsky',
                'description' => 'A socio-psychological and socio-philosophical novel within the crime genre.',
                'quantity' => 6,
                'price' => 5.00,
            ],
            [
                'category_id' => $novels->id,
                'title' => 'Utopia',
                'author' => 'Ahmed Khaled Tawfik',
                'description' => 'A dystopian novel exploring the sharp social divide in a futuristic society.',
                'quantity' => 5,
                'price' => 7.50,
            ],
            [
                'category_id' => $novels->id,
                'title' => 'The Forty Rules of Love',
                'author' => 'Elif Shafak',
                'description' => 'A novel weaving together the modern day with the story of Rumi and Shams of Tabriz.',
                'quantity' => 6,
                'price' => 10.00,
            ],
            [
                'category_id' => $novels->id,
                'title' => 'Granada Trilogy',
                'author' => 'Radwa Ashour',
                'description' => 'An epic literary work chronicling the fall of Andalusia through a Granadan family.',
                'quantity' => 4,
                'price' => 12.00,
            ],
            [
                'category_id' => $novels->id,
                'title' => 'Pulse',
                'author' => 'Adham Sharqawi',
                'description' => 'A love story that blossoms in the heart of war, where letters and dialogues intertwine with questions of existence, politics, and death.',
                'quantity' => 5,
                'price' => 14.00,
            ],
            [
                'category_id' => $novels->id,
                'title' => 'Shatter Me',
                'author' => 'Tahereh Mafi',
                'description' => 'Juliette Ferrars, an isolated girl who possesses a lethal touch—one capable of shattering the strongest of beings or ending the life of anyone she touches.',
                'quantity' => 6,
                'price' => 15.50,
            ],
            // --- Programming (5 books) ---
            [
                'category_id' => $programming->id,
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'description' => 'A practical guide to writing clean, readable, and maintainable code.',
                'quantity' => 5,
                'price' => 15.00,
            ],
            [
                'category_id' => $programming->id,
                'title' => 'Laravel: Up & Running',
                'author' => 'Matt Stauffer',
                'description' => 'A comprehensive reference for building web applications and APIs with Laravel.',
                'quantity' => 3,
                'price' => 14.00,
            ],
            [
                'category_id' => $programming->id,
                'title' => 'Grokking Algorithms',
                'author' => 'Aditya Bhargava',
                'description' => 'An illustrated and easy-to-follow guide to essential algorithms and data structures.',
                'quantity' => 0, // Out of stock for testing
                'price' => 13.00,
            ],
            [
                'category_id' => $programming->id,
                'title' => 'Design Patterns',
                'author' => 'Erich Gamma',
                'description' => 'Standard engineering solutions to recurring problems in object-oriented software design.',
                'quantity' => 4,
                'price' => 16.50,
            ],
            [
                'category_id' => $programming->id,
                'title' => 'Refactoring ',
                'author' => 'Martin Fowler',
                'description' => 'It explains, in practical terms, how to improve the structure of existing code and reorganize it without changing its behavior.',
                'quantity' => 3,
                'price' => 10.80,
            ],
            // --- Self Development (6 books) ---
            [
                'category_id' => $selfDev->id,
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'description' => 'A practical and proven way to build good habits and break bad ones.',
                'quantity' => 10,
                'price' => 9.50,
            ],
            [
                'category_id' => $selfDev->id,
                'title' => 'Rich Dad Poor Dad',
                'author' => 'Robert Kiyosaki',
                'description' => 'Core ideas about financial literacy, investing, and money management.',
                'quantity' => 8,
                'price' => 9.00,
            ],
            [
                'category_id' => $selfDev->id,
                'title' => 'The Pistachio Theory',
                'author' => 'Fahad Amer Al-Ahmadi',
                'description' => 'A collection of articles on self-development, thinking patterns, and human behavior.',
                'quantity' => 6,
                'price' => 8.50,
            ],
            [
                'category_id' => $selfDev->id,
                'title' => 'Deep Work',
                'author' => 'Cal Newport',
                'description' => 'Rules for focused success in a distracted world.',
                'quantity' => 4,
                'price' => 11.00,
            ],
            [
                'category_id' => $selfDev->id,
                'title' => 'Men Are from Mars, Women Are from Venus',
                'author' => 'John Gray',
                'description' => 'A well-known book on self-development and marital relationships',
                'quantity' => 6,
                'price' => 12.00,
            ],
            [
                'category_id' => $selfDev->id,
                'title' => 'The Seven Habits',
                'author' => 'Stephen Covey',
                'description' => 'Self-Leadership and Building Principles',
                'quantity' => 2,
                'price' => 9.00,
            ],
            // --- History & Thought (6 books) ---
            [
                'category_id' => $history->id,
                'title' => 'The Muqaddimah',
                'author' => 'Ibn Khaldun',
                'description' => 'A foundational work in sociology, history, and the philosophy of civilization.',
                'quantity' => 5,
                'price' => 14.00,
            ],
            [
                'category_id' => $history->id,
                'title' => 'The Travels of Ibn Battuta',
                'author' => 'Ibn Battuta',
                'description' => 'A historical and geographical account of Ibn Battuta’s journeys across the old world.',
                'quantity' => 3,
                'price' => 12.50,
            ],
            [
                'category_id' => $history->id,
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'description' => 'A brief history of humankind from the Stone Age to the modern era.',
                'quantity' => 4,
                'price' => 13.50,
            ],
            [
                'category_id' => $history->id,
                'title' => 'The Art of War',
                'author' => 'Sun Tzu',
                'description' => 'A classic treatise on strategy, planning, and leadership.',
                'quantity' => 7,
                'price' => 6.00,
            ],
            [
                'category_id' => $history->id,
                'title' => 'The Beginning and the End',
                'author' => 'Ibn Katheer',
                'description' => 'A major historical encyclopedia that combines religious history, the biographies of the prophets, and political events up to the author’s own era.',
                'quantity' => 4,
                'price' => 12.00,
            ],
            [
                'category_id' => $history->id,
                'title' => 'The Complete History',
                'author' => 'Ibn al-Athir',
                'description' => 'It covers the Islamic world up to the seventh century AH, including the Crusades and the Mongol invasion.',
                'quantity' => 2,
                'price' => 14.00,
            ],
            // --- Science ( 6 books) ---
            [
                'category_id' => $science->id,
                'title' => 'A Brief History of Time',
                'author' => 'Stephen Hawking',
                'description' => 'A simplified explanation of black holes, time, and the origins of the universe.',
                'quantity' => 6,
                'price' => 10.50,
            ],
            [
                'category_id' => $science->id,
                'title' => 'Cosmos',
                'author' => 'Carl Sagan',
                'description' => 'A scientific journey exploring space, galaxies, and humanity’s place in the universe.',
                'quantity' => 4,
                'price' => 11.50,
            ],
            [
                'category_id' => $science->id,
                'title' => 'Astrophysics for People in a Hurry',
                'author' => 'Neil deGrasse Tyson',
                'description' => 'A quick and accessible introduction to space, time, and cosmic physics.',
                'quantity' => 0, // Out of stock for testing
                'price' => 9.50,
            ],
            [
                'category_id' => $science->id,
                'title' => 'The Mystery of Life',
                'author' => 'Mustafa Mahmoud',
                'description' => 'Simplified scientific and philosophical reflections on life and natural sciences.',
                'quantity' => 5,
                'price' => 7.00,
            ],
            [
                'category_id' => $science->id,
                'title' => 'A Brief History of Time',
                'author' => 'Stephen Hawking',
                'description' => 'A popular and accessible introduction to relativity, black holes, and the origin of the universe.',
                'quantity' => 7,
                'price' => 8.00,
            ],
            [
                'category_id' => $science->id,
                'title' => 'The Structure of Scientific Revolutions',
                'author' => 'Thomas Kuhn',
                'description' => 'How science shifts from one "paradigm" to another through crises, rather than through simple, linear accumulation.',
                'quantity' => 3,
                'price' => 9.00,
            ],
            //religious (6 books)

            [
                'category_id' => $religious->id,
                'title' => 'Show yourself; let me look at you.',
                'author' => 'Khawla Hamdi.',
                'description' => 'A social and philosophical novel, exploring the tension between faith and doubt, and the quest for meaning.',
                'quantity' => 5,
                'price' => 10.00,
            ],
            [
                'category_id' => $religious->id,
                'title' => 'You Are Also a Companion',
                'author' => 'Adham Sharkawy',
                'description' => 'Literary reflections and inspiring stories highlighting the lives, strength, and faith of female companions.',
                'quantity' => 12,
                'price' => 8.50,
            ],
            [
                'category_id' => $religious->id,
                'title' => 'Be a Companion',
                'author' => 'Hanan Lashin',
                'description' => 'A warm, narrative-driven book connecting the timeless values and morals of female companions to modern life.',
                'quantity' => 15,
                'price' => 9.00,
            ],
            [
                'category_id' => $religious->id,
                'title' => 'Because You Are Allah',
                'author' => 'Ali bin Jaber Al-Faifi',
                'description' => 'Spiritual and linguistic reflections on the Beautiful Names of Allah and their comforting impact on daily life.',
                'quantity' => 6,
                'price' => 7.50,
            ],
            [
                'category_id' => $religious->id,
                'title' => 'I Missed a Prayer',
                'author' => 'Islam Jamal',
                'description' => 'A practical and spiritual guide exploring the habits of consistent worshippers and how to maintain daily prayers.',
                'quantity' => 5,
                'price' => 8.00,
            ],
            [
                'category_id' => $religious->id,
                'title' => 'The Sealed Nectar',
                'author' => 'Safiur Rahman Mubarakpuri',
                'description' => 'A comprehensive and chronologically structured biography detailing the life and legacy of Prophet Muhammad.',
                'quantity' => 10,
                'price' => 14.00,
            ],


        ];



        foreach ($books as $book) {
            Book::firstOrCreate(
                ['title' => $book['title']],
                $book
            );
        }
    }
}
