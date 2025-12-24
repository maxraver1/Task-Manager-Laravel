@extends('layout')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8 flex items-center justify-between">
        <h2 class="text-3xl font-bold text-white">Create New Task</h2>
        <a href="{{ route('tasks.index') }}" class="text-slate-400 hover:text-white transition-colors font-medium">Cancel</a>
    </div>

    <div class="bg-slate-800/50 backdrop-blur-xl rounded-2xl p-8 border border-white/10 shadow-2xl">
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <label for="title" class="block text-sm font-bold text-slate-300 mb-2 uppercase tracking-wider">Title <span class="text-blue-400">*</span></label>
                <input type="text" name="title" id="title" class="w-full bg-slate-900/50 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 transition-all @error('title') border-red-500 @enderror" value="{{ old('title') }}" placeholder="What needs to be done?">
                @error('title')
                    <p class="mt-2 text-sm text-red-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="description" class="block text-sm font-bold text-slate-300 mb-2 uppercase tracking-wider">Description</label>
                <textarea name="description" id="description" rows="4" class="w-full bg-slate-900/50 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 transition-all" placeholder="Add more context here...">{{ old('description') }}</textarea>
            </div>

            <div class="mb-8">
                <label for="due_at" class="block text-sm font-bold text-slate-300 mb-2 uppercase tracking-wider">Schedule Time</label>
                <input type="datetime-local" name="due_at" id="due_at" class="w-full bg-slate-900/50 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 transition-all" value="{{ old('due_at') }}">
                @error('due_at')
                    <p class="mt-2 text-sm text-red-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('tasks.index') }}" class="px-6 py-3 rounded-xl border border-white/10 text-slate-300 font-bold hover:bg-white/5 transition-all">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-3 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-500 shadow-lg shadow-blue-900/20 transition-all transform hover:scale-[1.02] active:scale-[0.98]">
                    Create Task
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
