<?php

namespace App\Livewire\Task;

use App\Interfaces\TaskRepositoryInterface;
use App\Repositories\TaskRepository;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    #[Validate('required|min:3|max:255')]
    public $title = '';

    #[Validate('nullable|string|max:1000')]
    public $description = '';

    // 1. Add the boolean property, default to false
    #[Validate('boolean')]
    public $completed = false;

    public int $formKey = 0;

    public ?int $editingTaskId = null;

    protected TaskRepository $taskRepo;

    public function boot(TaskRepositoryInterface $taskRepo)
    {
        $this->taskRepo = $taskRepo;
    }

    public function render(): View
    {
        return view('livewire.task.index');
    }

    #[Computed]
    public function tasks()
    {
        return $this->taskRepo->paginate(10, $this->search ?: null);
    }

    public function isEditing()
    {
        return $this->editingTaskId !== null;
    }

    public function save()
    {
        if ($this->isEditing()) {
            $this->update();
        } else {
            $this->store();
        }
    }

    public function store()
    {
        $this->validate();

        $this->taskRepo->create([
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->completed ? 'completed' : 'draft',
            'author_id' => auth()->id(),
        ]);

        $this->reset(['title', 'description', 'completed']);
        $this->resetValidation();
        $this->resetErrorBag();
        $this->formKey++;
        $this->resetPage();

        $this->dispatch('task-saved', message: 'Task has been successfully saved.');
    }

    public function edit(int $id)
    {
        $this->reset(['title', 'description', 'completed']);
        $this->resetValidation();
        $this->resetErrorBag();

        $task = $this->taskRepo->find($id);

        $this->formKey++;

        $this->fill([
            'editingTaskId' => $task->id,
            'title' => $task->title,
            'description' => $task->description,
            'completed' => $task->status->value === 'completed' ? true : false,
        ]);
    }

    public function update()
    {
        $rules = [
            'title' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:3|max:255',
        ];

        $this->validate($rules);

        $data = [
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->completed ? 'completed' : 'draft',
        ];

        $this->taskRepo->updateById($this->editingTaskId, $data);

        $this->reset(['title', 'description', 'completed']);
        $this->resetValidation();
        $this->resetErrorBag();
        $this->formKey++;
        $this->dispatch('task-saved', message: 'Task has been successfully updated.');
        $this->resetPage();

    }

    public function cancelEdit()
    {
        $this->reset(['title', 'description', 'completed', 'editingTaskId']);
        $this->resetValidation();
        $this->resetErrorBag();
        $this->formKey++;
    }

    public function delete(int $id)
    {
        $this->taskRepo->deleteById($id);
        $this->dispatch('task-saved', message: 'Task has been successfully deleted.');
    }
}
