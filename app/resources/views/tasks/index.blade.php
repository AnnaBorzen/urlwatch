@extends('layouts.app')

@section('title', 'Задачи — Collector')

@section('content')
    <h1>Новая задача</h1>

    <form method="POST" action="{{ route('tasks.store') }}" class="card">
        @csrf

        <label for="urls">URL (по одному в строке)</label>
        <textarea id="urls" name="urls" placeholder="https://example.com/page-1&#10;https://example.com/page-2" required>{{ old('urls') }}</textarea>

        @error('parsed_urls')
            <p class="error">{{ $message }}</p>
        @enderror

        @foreach ($errors->keys() as $key)
            @continue(! str_starts_with($key, 'parsed_urls.'))

            <p class="error">
                Строка {{ (int) substr($key, strlen('parsed_urls.')) + 1 }}: {{ $errors->first($key) }}
            </p>
        @endforeach

        <button type="submit" class="button">Создать задачу</button>
    </form>

    <h2>Мои задачи</h2>

    @forelse ($tasks as $task)
        <div class="card task-row">
            <a href="{{ route('tasks.show', $task) }}">Задача #{{ $task->id }}</a>
            <span class="badge">{{ $task->status->label() }}</span>
            <span>{{ $task->done_urls }} / {{ $task->total_urls }} URL</span>
            <span class="muted">{{ $task->created_at?->format('d.m.Y H:i') }}</span>
        </div>
    @empty
        <p class="muted">Задач пока нет — добавьте первую через форму выше.</p>
    @endforelse

    <div class="pagination">
        {{ $tasks->links('pagination::simple-default') }}
    </div>
@endsection
