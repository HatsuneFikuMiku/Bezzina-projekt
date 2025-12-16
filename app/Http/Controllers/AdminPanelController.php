<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class AdminPanelController extends Controller
{
    // login
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        if ($request->token === 'admin') {
            session(['admin_token' => 'admin']);
            return redirect()->route('admin.index');
        }

        return back()->withErrors(['token' => 'Nieprawidłowy token']);
    }    
    
    public function logout(Request $request)
    {
        // zapomina token
        $request->session()->forget('admin_token');

        // Generuje nowy id sesji id sesji, wg chata jest to ważne bo:
        //
        // Session fixation attack, czyli atakujący zna stare id sesji
        // i może go używac do uwierzytelniania się, jeśli się id nie zmieni
        //
        // regenerate powoduje że stare id przestaje być aktywne, i generuje nowe dla usera
        $request->session()->regenerate();

        return redirect('/');
    }

    // panel admina main

    /*
    // Z czata
    // standard w laravelu
    //
    C – pokaż formularz	GET	create()
    C – zapisz nowy	POST	store()
    R – lista	GET	index()
    R – szczegóły	GET	show()
    U – pokaż edycję	GET	edit()
    U – zapisz zmiany	PUT/PATCH	update()
    D – usuń	DELETE	destroy()
    */

    // R - wyświetl wszystkie quizy i opis
    public function index()
    {
        $quizzes = Quiz::all();

        return view('admin.index', compact('quizzes'));
    }

    // C - dodaj nowy, bez pytań tylko quiz_name i desc
    public function create()
    {
        return view('admin.quizzes.create');
    }

    // C - zapis
    public function store(Request $request)
    {
        // z czata
        //
        // string zamiast text w walidacji ('desc')
        // text jest spoko w migracjach, ale walidacja sprawdza typ php a nie sqlowy

        $data = $request->validate([
            'quiz_name' => ['required', 'string'],
            'desc' => ['nullable', 'string']
        ]);

        Quiz::create($data);

        return redirect()->route('admin.index');
    }

    // U - edycja 
    public function edit(Quiz $quiz)
    {
        return view('admin.quizzes.edit', compact('quiz'));
    }


    // D - usuwanie po id

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();

        return redirect()->route('admin.index');
    }
}
