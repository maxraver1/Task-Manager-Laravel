@extends('layout')

@section('content')
<div class="max-w-3xl mx-auto animate-fade-in">
    <!-- Page Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-2">Create New Task</h2>
            <p class="text-white/50 text-sm">Add a new task to your schedule</p>
        </div>
        <a href="{{ route('tasks.index') }}" class="btn-ghost">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </a>
    </div>

    <!-- Form Card -->
    <div class="glass-card p-8 lg:p-10 animate-slide-up">
        <form action="{{ route('tasks.store') }}" method="POST" class="space-y-6">
            @csrf
            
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
                    value="{{ old('title') }}" 
                    placeholder="What needs to be done?"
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
                >{{ old('description') }}</textarea>
                <p class="mt-2 text-xs text-white/30">Optional: Provide additional details about the task</p>
            </div>

            <!-- Priority Selector (Eisenhower Matrix) -->
            <div>
                <label class="block text-sm font-bold text-white mb-3 uppercase tracking-wider">
                    Priority (Eisenhower Matrix)
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <!-- Urgent & Important -->
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="priority" value="urgent_important" class="peer sr-only" {{ old('priority') == 'urgent_important' ? 'checked' : '' }}>
                        <div class="glass-card p-4 peer-checked:border-electric-lime-500 peer-checked:bg-electric-lime-500/10 hover:border-electric-lime-500/50 transition-all">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-2xl">🔥</span>
                                <span class="font-bold text-white text-sm">Do First</span>
                            </div>
                            <p class="text-xs text-white/50">Urgent & Important</p>
                        </div>
                    </label>

                    <!-- Not Urgent & Important -->
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="priority" value="not_urgent_important" class="peer sr-only" {{ old('priority') == 'not_urgent_important' ? 'checked' : '' }}>
                        <div class="glass-card p-4 peer-checked:border-blue-500 peer-checked:bg-blue-500/10 hover:border-blue-500/50 transition-all">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-2xl">📅</span>
                                <span class="font-bold text-white text-sm">Schedule</span>
                            </div>
                            <p class="text-xs text-white/50">Important & Not Urgent</p>
                        </div>
                    </label>

                    <!-- Urgent & Not Important -->
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="priority" value="urgent_not_important" class="peer sr-only" {{ old('priority') == 'urgent_not_important' ? 'checked' : '' }}>
                        <div class="glass-card p-4 peer-checked:border-amber-500 peer-checked:bg-amber-500/10 hover:border-amber-500/50 transition-all">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-2xl">⚡</span>
                                <span class="font-bold text-white text-sm">Delegate</span>
                            </div>
                            <p class="text-xs text-white/50">Urgent & Not Important</p>
                        </div>
                    </label>

                    <!-- Not Urgent & Not Important -->
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="priority" value="not_urgent_not_important" class="peer sr-only" {{ old('priority') == 'not_urgent_not_important' ? 'checked' : '' }} checked>
                        <div class="glass-card p-4 peer-checked:border-white/20 peer-checked:bg-white/5 hover:border-white/30 transition-all">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-2xl">📋</span>
                                <span class="font-bold text-white text-sm">Eliminate</span>
                            </div>
                            <p class="text-xs text-white/50">Not Urgent & Not Important</p>
                        </div>
                    </label>
                </div>
                <p class="mt-3 text-xs text-white/30">Select the priority quadrant for this task</p>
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
                        value="{{ old('due_at') }}"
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

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-4 pt-6 border-t border-charcoal">
                <a href="{{ route('tasks.index') }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Create Task
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
