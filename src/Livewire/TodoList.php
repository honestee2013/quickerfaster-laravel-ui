<?php

namespace QuickerFaster\LaravelUI\Livewire;

use Livewire\Component;

class TodoList extends Component
{
    public $todos = [];
    public $newTodo = '';
    public $nextId = 1;

    public function mount()
    {
        // Initialize with some sample todos
        $this->todos = [
            ['id' => 1, 'text' => 'Install QuickerFaster UI', 'completed' => true],
            ['id' => 2, 'text' => 'Learn Livewire', 'completed' => false],
            ['id' => 3, 'text' => 'Build amazing apps', 'completed' => false],
        ];
        $this->nextId = 4;
    }

    public function addTodo()
    {
        if (trim($this->newTodo) === '') {
            return;
        }

        $this->todos[] = [
            'id' => $this->nextId++,
            'text' => $this->newTodo,
            'completed' => false
        ];

        $this->newTodo = '';
    }

    public function toggleTodo($id)
    {
        foreach ($this->todos as $index => $todo) {
            if ($todo['id'] === $id) {
                $this->todos[$index]['completed'] = !$this->todos[$index]['completed'];
                break;
            }
        }
    }

    public function removeTodo($id)
    {
        $this->todos = array_filter($this->todos, function ($todo) use ($id) {
            return $todo['id'] !== $id;
        });
    }

    public function getCompletedCount()
    {
        return count(array_filter($this->todos, function ($todo) {
            return $todo['completed'];
        }));
    }

    public function render()
    {
        return view('quickerfaster::livewire.todo-list');
    }
}