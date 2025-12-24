@extends('layout')

@section('content')
<div class="mb-8 flex flex-wrap items-center justify-between gap-4">
    <div class="flex bg-slate-800/50 backdrop-blur-md p-1 rounded-xl border border-white/10 shadow-lg">
        <a href="{{ route('tasks.index') }}" class="px-4 py-2 rounded-lg text-sm font-bold transition-all {{ !request('filter') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-400 hover:text-white' }}">All</a>
        <a href="{{ route('tasks.index', ['filter' => 'pending']) }}" class="px-4 py-2 rounded-lg text-sm font-bold transition-all {{ request('filter') == 'pending' ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-400 hover:text-white' }}">Pending</a>
        <a href="{{ route('tasks.index', ['filter' => 'completed']) }}" class="px-4 py-2 rounded-lg text-sm font-bold transition-all {{ request('filter') == 'completed' ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-400 hover:text-white' }}">Completed</a>
    </div>
</div>

<div class="space-y-4">
    @if($tasks->count() > 0)
        @foreach($tasks as $task)
            <div class="bg-blue-900/10 backdrop-blur-md rounded-2xl p-6 border border-blue-400/10 hover:border-blue-400/30 transition-all duration-500 flex items-center justify-between group shadow-xl relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                
                <div class="flex items-start gap-4 flex-1 relative z-10">
                    <form action="{{ route('tasks.update', $task->id) }}" method="POST" id="toggle-form-{{ $task->id }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="title" value="{{ $task->title }}">
                        <input type="checkbox" name="is_completed" value="1" onchange="document.getElementById('toggle-form-{{ $task->id }}').submit()" {{ $task->is_completed ? 'checked' : '' }} class="mt-1.5 h-5 w-5 cursor-pointer appearance-none rounded-md border border-white/10 bg-slate-900/50 checked:bg-blue-500 checked:border-blue-500 transition-all">
                    </form>

                    <div class="flex-1 pr-4">
                        <div class="flex items-center gap-3 mb-2">
                            <h2 class="text-xl font-bold text-white {{ $task->is_completed ? 'line-through opacity-40' : '' }}">
                                {{ $task->title }}
                            </h2>
                            @if($task->is_completed)
                                <span class="bg-emerald-500/20 text-emerald-400 text-[10px] uppercase tracking-widest font-black px-2 py-0.5 rounded-md border border-emerald-500/20">
                                    Done
                                </span>
                            @endif
                        </div>
                        <p class="text-slate-400 text-sm leading-relaxed mb-3 {{ $task->is_completed ? 'opacity-30' : '' }}">
                            {{ $task->description }}
                        </p>
                        
                        @if($task->due_at)
                        <div class="flex items-center gap-2 text-xs font-bold tracking-wide {{ $task->due_at->isPast() && !$task->is_completed ? 'text-rose-400' : 'text-blue-400/80' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ $task->due_at->format('M d • h:i A') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-x-2 group-hover:translate-x-0 relative z-10">
                    <a href="{{ route('tasks.edit', $task->id) }}" class="p-2.5 rounded-xl bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 border border-white/5 transition-all shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                    </a>
                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')" class="p-2.5 rounded-xl bg-white/5 text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 border border-white/5 transition-all shadow-inner">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
        
        @if($tasks instanceof \Illuminate\Pagination\LengthAwarePaginator && $tasks->hasPages())
            <div class="mt-8 px-6 py-4">
                {{ $tasks->links() }}
            </div>
        @endif
        
    @else
        <div class="text-center py-20 px-6 bg-slate-800/20 rounded-3xl border border-white/5 backdrop-blur-sm">
            <div class="bg-blue-500/10 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6 border border-blue-500/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-white mb-3">No tasks found</h3>
            <p class="text-slate-400 mb-8 max-w-sm mx-auto">It looks like this list is empty. Time to add something new to your schedule!</p>
            <a href="{{ route('tasks.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-300">
                Create a Task
            </a>
        </div>
    @endif
</div>
@endsection
