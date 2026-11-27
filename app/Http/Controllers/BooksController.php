<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class BooksController extends Controller
{

     public function booksList()
    {
        $books = Book::all();
        return view('books.books', ['books' => $books]);
    }


    public function create(){
        return view('books.create');
    }

    public function store(BookRequest $request){
        $book = Book::create([
        'title' => $request->title,
        'author' => $request->author,
        'year' => $request->year,
        'plot' => $request->plot,
        'img' => $request->file('img')->store('images', 'public'),
        ]);

        return redirect()->route('homepage')->with('successMessage', 'Hai correttamente inserito il tuo libro');
    }
}
