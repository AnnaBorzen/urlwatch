@extends('layouts.app')

@section('title', 'Задача #'.$task->id.' — Collector')

@section('content')
    <p><a href="{{ route('tasks.index') }}">← К списку задач</a></p>

    <h1>Задача #{{ $task->id }}</h1>

    <dl class="card meta">
        <dt>Статус</dt>
        <dd><span class="badge">{{ $task->status->label() }}</span></dd>

        <dt>Обработано URL</dt>
        <dd>{{ $task->done_urls }} / {{ $task->total_urls }}</dd>

        <dt>Создана</dt>
        <dd>{{ $task->created_at?->format('d.m.Y H:i') ?? '—' }}</dd>
    </dl>

    @if ($task->urls->isEmpty())
        <p class="muted">В задаче нет URL.</p>
    @else
        <table class="table">
            <thead>
            <tr>
                <th>#</th>
                <th>URL</th>
                <th>Статус</th>
                <th>HTTP</th>
                <th>Заголовок</th>
                <th>Размер</th>
                <th>Ошибка</th>
                <th>Получено</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($task->urls as $index => $taskUrl)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="url">{{ $taskUrl->url }}</td>
                    <td>{{ $taskUrl->status->label() }}</td>
                    <td>{{ $taskUrl->http_status ?? '—' }}</td>
                    <td>{{ $taskUrl->title ?? '—' }}</td>
                    <td>{{ $taskUrl->size_bytes !== null ? $taskUrl->size_bytes.' Б' : '—' }}</td>
                    <td>{{ $taskUrl->error ?? '—' }}</td>
                    <td>{{ $taskUrl->fetched_at?->format('d.m.Y H:i:s') ?? '—' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
