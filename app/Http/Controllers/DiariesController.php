<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Diary;

class DiariesController extends Controller
{
    Public function index()
    {
        $diaries = Diary::all();
        return view("diaries.index", compact("diaries"));
    }
    public function show(Diary $diary) {
        return view("diaries.show", compact("diary"));
    }
    public function create() {
        return view("diaries.create");
    }
    public function store(Request $request){
        $validated = $request->validate([
            "title" => ["required", "max:255"],
            "content" => ["required", "max:255"],
            "date" => ["required", "date"]
        ]);
        Diary::create([
            "title" => $request->title,
            "content" => $request->content,
            "date" => $request->date
        ]);
        return redirect("/diaries");
    }
}
