<?php

namespace App\Http\Controllers;

use App\Models\Dojo;
use App\Models\Ninja;
use Illuminate\Http\Request;

class NinjaController extends Controller
{
    public function index() {
        //gets all ninjas in descending order ie from newest entry
        $ninjas = Ninja::with('dojo')->orderBy('created_at', 'desc')->paginate(10);

        return view('premium.index', ['ninjas' => $ninjas]);
    }

    public function show(Ninja $ninja) {
        $ninja->load('dojo');
        return view('premium.show', ['ninja' => $ninja]);
    }

    public function create() {
        $dojos = Dojo::all();
        return view('premium.create', ['dojos' => $dojos]);
    }

    public function store(Request $request) {
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'skill' => 'required|integer|min:0|max:100',
            'bio' => 'required|string|min:20|max:1000',
            'dojo_id' => 'required|exists:dojos,id'
        ]);
         
       
        Ninja::create($validated);
        
        return redirect()->route('premium.index')->with('success', 'Ninja created successfully!');
    }
    
    public function destroy(Ninja $ninja) {
        $ninja->delete();
        return redirect()->route('premium.index')->with('success', 'Ninja deleted successfully!');
    }
}
