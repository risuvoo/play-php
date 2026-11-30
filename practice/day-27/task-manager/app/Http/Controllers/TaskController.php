<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
     public function index(){
        $tasks = [
            ['id'=> 1, 'title'=> 'Learn PHP'],
            ['id'=> 2, 'title'=> 'Learn Laravel'],
            ['id'=> 3, 'title'=> 'Build API']
        ];
        return view('tasks.index', compact('tasks'));
    }
    public function create()
    {
        return view('tasks.create');
    }
    public function store(Request $request)
    {
       $title = $request->input('title');
       return $title;
    }
    public function show(string|int $id)
    {
        return view('tasks.show', compact('id'));
    }   
    public function edit(string|int $id, string $title)
    {
        $task = ['id'=>$id, 'title'=>$title];
        return view('tasks.edit', compact('task'));
    }
    public function update(string|int $id)
    {
        return redirect()
        ->route('tasks.index')
        ->with('success', 'Task update successfully!');
    }
}
