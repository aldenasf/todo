<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::all();
        return view('todo.index', ['todos' => $todos]);
    }

    public function create(Request $request)
    {
        return view('todo.create', ['status' => $request->query('status')]);
    }

    public function add(Request $request)
    {
        $item = new Todo();
        $item->title = $request->title;
        $item->description = $request->description;
        $item->status = $request->status;
        $item->save();

        return back(201);
    }

    public function delete($id)
    {
        // $item = Todo::where('id', $id)->first();
        // $item->delete();

        Todo::destroy($id);

        return back();
    }

    public function edit($id)
    {
        $item = Todo::where('id', $id)->first();
        return view('todo.edit', ['todo' => $item]);
    }

    public function update(Request $request)
    {
        $item = Todo::where('id', $request->id)->first();
        $item->title = $request->title;
        $item->description = $request->description;
        $item->status = $request->status;
        $item->save();

        return redirect('/');
    }
}
