@extends('layout')

@section('content')
<!-- Page Header -->
<div class="mb-8 animate-fade-in">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div>
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-2">Your Tasks</h2>
            <p class="text-white/50 text-sm">Manage and track your daily activities</p>
        </div>
        
        <!-- Filter Tabs -->
        <div class="flex bg-ultra-dark-card/80 backdrop-blur-glass p-1.5 rounded-xl border border-charcoal shadow-xl">
            <a href="{{ route('tasks.index') }}" class="px-5 py-2.5 rounded-lg text-sm font-bold transition-all duration-300 {{ !request('filter') ? 'bg-electric-lime-500 text-ultra-dark shadow-lg shadow-electric-lime-500/20' : 'text-white/50 hover:text-white hover:bg-charcoal/30' }}">
                All
            </a>
            <a href="{{ route('tasks.index', ['filter' => 'pending']) }}" class="px-5 py-2.5 rounded-lg text-sm font-bold transition-all duration-300 {{ request('filter') == 'pending' ? 'bg-electric-lime-500 text-ultra-dark shadow-lg shadow-electric-lime-500/20' : 'text-white/50 hover:text-white hover:bg-charcoal/30' }}">
                Pending
            </a>
            <a href="{{ route('tasks.index', ['filter' => 'completed']) }}" class="px-5 py-2.5 rounded-lg text-sm font-bold transition-all duration-300 {{ request('filter') == 'completed' ? 'bg-electric-lime-500 text-ultra-dark shadow-lg shadow-electric-lime-500/20' : 'text-white/50 hover:text-white hover:bg-charcoal/30' }}">
                Completed
            </a>
        </div>
    </div>
</div>

<!-- Tasks Grid -->
<div class="space-y-4">
    @if($tasks->count() > 0)
        @foreach($tasks as $task)
            <div class="glass-card-hover p-6 group relative overflow-hidden animate-slide-up" style="animation-delay: {{ $loop->index * 50 }}ms">
                <!-- Hover Gradient Effect -->
                <div class="absolute inset-0 bg-gradient-to-r from-electric-lime-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                
                <div class="flex items-start gap-4 relative z-10">
                    <!-- Checkbox -->
                    <form action="{{ route('tasks.update', $task->id) }}" method="POST" id="toggle-form-{{ $task->id }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="title" value="{{ $task->title }}">
                        <div class="relative mt-1">
                            <input 
                                type="checkbox" 
                                name="is_completed" 
                                value="1" 
                                onchange="document.getElementById('toggle-form-{{ $task->id }}').submit()" 
                                {{ $task->is_completed ? 'checked' : '' }} 
                                class="peer h-6 w-6 cursor-pointer appearance-none rounded-lg border-2 border-charcoal bg-ultra-dark-card checked:bg-electric-lime-500 checked:border-electric-lime-500 transition-all duration-300 hover:border-electric-lime-500/50"
                            >
                            <svg class="absolute h-4 w-4 text-ultra-dark top-1 left-1 opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </form>

                    <!-- Task Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-4 mb-3">
                            <div class="flex-1 min-w-0">
                                <h3 class="text-xl font-bold text-white mb-2 {{ $task->is_completed ? 'line-through opacity-40' : '' }}">
                                    {{ $task->title }}
                                </h3>
                                
                                <!-- Status Pills -->
                                <div class="flex flex-wrap items-center gap-2">
                                    @if($task->is_completed)
                                        <span class="status-pill-completed">
                                            <span class="status-dot bg-emerald-400"></span>
                                            Completed
                                        </span>
                                    @else
                                        @if($task->due_at && $task->due_at->isPast())
                                            <span class="status-pill-overdue">
                                                <span class="status-dot bg-rose-400"></span>
                                                Overdue
                                            </span>
                                        @else
                                            <span class="status-pill-pending">
                                                <span class="status-dot bg-amber-400"></span>
                                                Pending
                                            </span>
                                        @endif
                                    @endif

                                    {{-- Priority Badge (Eisenhower Matrix) --}}
                                    @php
                                        $priority = $task->getPriorityQuadrant();
                                        $priorityClass = match($priority['name']) {
                                            'urgent_important' => 'priority-do-first',
                                            'not_urgent_important' => 'priority-schedule',
                                            'urgent_not_important' => 'priority-delegate',
                                            default => 'priority-eliminate'
                                        };
                                    @endphp
                                    <span class="{{ $priorityClass }}" title="{{ $priority['description'] }}">
                                        <span>{{ $priority['icon'] }}</span>
                                        <span>{{ $priority['label'] }}</span>
                                    </span>

                                    @if($task->due_at)
                                        <div class="flex items-center gap-1.5 text-xs font-semibold {{ $task->due_at->isPast() && !$task->is_completed ? 'text-rose-400' : 'text-white/40' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                            </svg>
                                            <span>{{ $task->due_at->format('M d, Y • h:i A') }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-x-2 group-hover:translate-x-0">
                                <a href="{{ route('tasks.edit', $task->id) }}" class="p-2.5 rounded-xl bg-charcoal/50 text-white/60 hover:text-electric-lime-200 hover:bg-charcoal border border-charcoal-light transition-all" title="Edit Task">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </a>
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this task?')" class="p-2.5 rounded-xl bg-charcoal/50 text-white/60 hover:text-rose-400 hover:bg-rose-500/10 border border-charcoal-light transition-all" title="Delete Task">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Description -->
                        @if($task->description)
                            <p class="text-white/60 text-sm leading-relaxed {{ $task->is_completed ? 'opacity-40' : '' }}">
                                {{ $task->description }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
        
        <!-- Pagination -->
        @if($tasks instanceof \Illuminate\Pagination\LengthAwarePaginator && $tasks->hasPages())
            <div class="mt-8 px-6 py-4">
                {{ $tasks->links() }}
            </div>
        @endif
        
    @else
        <!-- Empty State -->
        <div class="text-center py-20 px-6 glass-card rounded-3xl animate-scale-in">
            <div class="bg-electric-lime-500/10 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-6 border-2 border-electric-lime-500/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-electric-lime-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-white mb-3">No tasks found</h3>
            <p class="text-white/50 mb-8 max-w-sm mx-auto">
                @if(request('filter'))
                    No {{ request('filter') }} tasks at the moment. Try a different filter or create a new task.
                @else
                    Your task list is empty. Time to add something new to your schedule!
                @endif
            </p>
            <a href="{{ route('tasks.create') }}" class="btn-primary inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Create Your First Task
            </a>
        </div>
    @endif
</div>
@endsection
