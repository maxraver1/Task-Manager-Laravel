@extends('layout')

@section('content')
<div class="max-w-3xl mx-auto animate-fade-in">
    <!-- Page Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-2">Edit Task</h2>
            <p class="text-white/50 text-sm">Update task details and status</p>
        </div>
        <a href="{{ route('tasks.index') }}" class="btn-ghost">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </a>
    </div>

    <!-- Form Card -->
    <div class="glass-card p-8 lg:p-10 animate-slide-up">
        <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Title Input -->
            <div>
                <label for="title" class="block text-sm font-bold text-white mb-3 uppercase tracking-wider">
                    Task Title <span class="text-electric-lime-200">*</span>
                </label>
                <input 
                    type="text" 
                    name="title" 
                    id="title" 
                    class="input-mevolut @error('title') border-rose-500 @enderror" 
                    value="{{ old('title', $task->title) }}"
                    autofocus
                >
                @error('title')
                    <p class="mt-2 text-sm text-rose-400 font-medium flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Description Textarea -->
            <div>
                <label for="description" class="block text-sm font-bold text-white mb-3 uppercase tracking-wider">
                    Description
                </label>
                <textarea 
                    name="description" 
                    id="description" 
                    rows="5" 
                    class="input-mevolut resize-none" 
                    placeholder="Add more context about this task..."
                >{{ old('description', $task->description) }}</textarea>
                <p class="mt-2 text-xs text-white/30">Optional: Provide additional details about the task</p>
            </div>

            <!-- Due Date Input -->
            <div>
                <label for="due_at" class="block text-sm font-bold text-white mb-3 uppercase tracking-wider">
                    Due Date & Time
                </label>
                <div class="relative">
                    <input 
                        type="datetime-local" 
                        name="due_at" 
                        id="due_at" 
                        class="input-mevolut @error('due_at') border-rose-500 @enderror" 
                        value="{{ old('due_at', $task->due_at?->format('Y-m-d\TH:i')) }}"
                    >
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white/30" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                @error('due_at')
                    <p class="mt-2 text-sm text-rose-400 font-medium flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
                <p class="mt-2 text-xs text-white/30">Optional: Set a deadline for this task</p>
            </div>

            <!-- Completion Status Toggle -->
            <div class="glass-card p-5 bg-ultra-dark-lighter/30">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <input 
                                type="checkbox" 
                                name="is_completed" 
                                id="is_completed" 
                                value="1" 
                                class="peer h-7 w-7 cursor-pointer appearance-none rounded-lg border-2 border-charcoal bg-ultra-dark-card checked:bg-electric-lime-500 checked:border-electric-lime-500 transition-all duration-300 hover:border-electric-lime-500/50" 
                                {{ old('is_completed', $task->is_completed) ? 'checked' : '' }}
                            >
                            <svg class="absolute h-5 w-5 text-ultra-dark top-1 left-1 opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <label for="is_completed" class="cursor-pointer">
                            <p class="text-sm font-bold text-white uppercase tracking-wider">Mark as Completed</p>
                            <p class="text-xs text-white/40 mt-0.5">Toggle task completion status</p>
                        </label>
                    </div>
                    @if($task->is_completed)
                        <span class="status-pill-completed">
                            <span class="status-dot bg-emerald-400"></span>
                            Done
                        </span>
                    @else
                        <span class="status-pill-pending">
                            <span class="status-dot bg-amber-400"></span>
                            Pending
                        </span>
                    @endif
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-4 pt-6 border-t border-charcoal">
                <a href="{{ route('tasks.index') }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Update Task
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
