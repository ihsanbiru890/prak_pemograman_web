@extends('layouts.todo')

@section('content')
    <h2 class="text-base font-bold text-slate-800 mb-4">Edit Tugas</h2>

    @if ($errors->any())
        <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-700 font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('tasks.update', $task) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block text-xs font-semibold text-slate-600 mb-1.5">
                Judul Tugas
            </label>

            <input type="text"
                   id="title"
                   name="title"
                   value="{{ old('title', $task->title) }}"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
        </div>

        <div>
            <label for="description" class="block text-xs font-semibold text-slate-600 mb-1.5">
                Keterangan (opsional)
            </label>

            <textarea id="description"
                      name="description"
                      rows="3"
                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-500 focus:outline-none">{{ old('description', $task->description) }}</textarea>
        </div>

        <div class="flex items-center gap-2 pt-1">
            <button type="submit"
                    class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold transition">
                Simpan Perubahan
            </button>

            <a href="{{ route('tasks.index') }}"
               class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                Batal
            </a>
        </div>
    </form>
@endsection
