<div class="flex gap-5 items-start">
    <div class="w-1/2 p-6 bg-white rounded-lg shadow-md mt-10">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800">Create a New Task</h2>

        @if (session('status'))
            <div class="mb-6 p-4 bg-green-50 text-green-700 border border-green-200 rounded-md">
                {{ session('status') }}
            </div>
        @endif

        <form wire:submit="save" class="space-y-6" wire:key="form-{{ $formKey }}">

            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Task Title</label>
                <input type="text" id="title" wire:model="title"
                    class="block w-full rounded-md border-gray-300 border p-2.5 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    placeholder="e.g., Update database schema">
                <div>
                    @error('title')
                        <span class="text-sm text-red-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea id="description" wire:model="description" rows="4"
                    class="block w-full rounded-md border-gray-300 border p-2.5 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    placeholder="Provide task details..."></textarea>
                <div>
                    @error('description')
                        <span class="text-sm text-red-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" wire:model="completed"
                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 h-4 w-4">
                    <span class="text-sm font-medium text-gray-700 select-none">Completed</span>
                </label>
                <div>
                    @error('completed')
                        <span class="text-sm text-red-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-2">
                @if ($this->editingTaskId)
                    <button type="button" wire:click="update"
                        class="px-5 py-2.5 bg-cyan-500 text-white rounded-md hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 cursor-pointer transition-colors font-medium">
                        Update Task
                    </button>
                    <button type="button" wire:click="cancelEdit"
                        class="px-5 py-2.5 bg-red-500 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 cursor-pointer transition-colors font-medium">
                        Cancel
                    </button>
                @else
                    <button type="submit"
                        class="px-5 py-2.5 bg-indigo-600 text-white cursor-pointer rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors font-medium">
                        Save Task
                    </button>
                @endif
            </div>
        </form>
    </div>

    <div class="overflow-x-auto w-1/2 bg-white py-5 px-2 space-y-3 rounded-lg shadow-md mt-6">
        <div class="flex gap-2 items-center">
            <div><svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" class="size-7" viewBox="0 0 50 50">
                    <path
                        d="M 21 3 C 11.622998 3 4 10.623005 4 20 C 4 29.376995 11.622998 37 21 37 C 24.712383 37 28.139151 35.791079 30.9375 33.765625 L 44.085938 46.914062 L 46.914062 44.085938 L 33.886719 31.058594 C 36.443536 28.083 38 24.223631 38 20 C 38 10.623005 30.377002 3 21 3 z M 21 5 C 29.296122 5 36 11.703883 36 20 C 36 28.296117 29.296122 35 21 35 C 12.703878 35 6 28.296117 6 20 C 6 11.703883 12.703878 5 21 5 z">
                    </path>
                </svg></div>
            <input type="text" name="search" id="search" class="rounded-lg w-full "
                wire:model.live.debounce.500ms="search">
        </div>
        <table class="w-full text-left text-sm border border-gray-800 rounded-lg text-gray-600">
            <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-700">
                <tr>
                    <th scope="col" class="px-6 py-4 font-semibold">Title</th>
                    <th scope="col" class="px-6 py-4 font-semibold">Description</th>
                    <th scope="col" class="px-6 py-4 font-semibold">Is Completed</th>
                    <th scope="col" class="px-6 py-4 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($this->tasks as $task)
                    <tr wire:key="{{ $task->id }}" class="hover:bg-gray-50 transition-colors">

                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $task->title }}
                        </td>

                        <td class="px-6 py-4 max-w-xs truncate">
                            {{ substr($task->description, 0, 10) . '...' }}
                        </td>

                        <td class="px-6 py-4">
                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" @checked($task->status->value === 'completed') disabled
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 h-4 w-4">
                                <span class="text-sm font-medium text-gray-700 select-none">Completed</span>
                            </label>
                        </td>

                        <td class="px-6 py-4 text-right space-x-3">
                            <button wire:click="edit({{ $task->id }})"
                                class="text-white bg-blue-600 px-2 py-1 hover:bg-blue-900 hover:cursor-pointer  font-medium focus:outline-none rounded-md">
                                Edit
                            </button>

                            <button wire:click="delete({{ $task->id }})"
                                wire:confirm="Are you sure you want to delete this task? This cannot be undone."
                                class="rounded-md  text-white bg-red-600 hover:bg-red-900 px-2 py-1 font-medium focus:outline-none hover:cursor-pointer">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            No tasks found. Create one to get started!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-2 cursor-pointer">{{ $this->tasks->links() }}</div>
    </div>
</div>
