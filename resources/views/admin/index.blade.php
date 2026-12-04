@extends('layout')
@section('title', 'Панель администратора')
@section('content')
    <h1 class="mb-4">Панель администратора</h1>
    <h2>Все заявки</h2>
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead>
            <tr>
                <th scope="col">№</th>
                <th scope="col">Пользователь</th>
                <th scope="col">Курс</th>
                <th scope="col">Дата начала</th>
                <th scope="col">Оплата</th>
                <th scope="col">Статус</th>
                <th scope="col">Отзыв</th>
            </tr>
            </thead>
            <tbody>
            @forelse($applications as $application)
                <tr>
                    <th scope="row">{{ $application->id }}</th>
                    <td>
                        {{ $application->user->full_name }}<br>
                        <small>{{ $application->user->login }}<br>{{ $application->user->phone }}
                            <br>{{ $application->user->email }}</small>
                    </td>
                    <td>{{ $application->course->name }}</td>
                    <td>{{ $application->start_date->format('d.m.Y') }}</td>
                    <td>{{ $application->payment_method }}</td>
                    <td>
                        <form method="post" action="{{ route('admin.update', $application) }}">
                            @csrf
                            @method('PATCH')
                            <select class="form-select form-select-sm mb-2" name="status"
                                    aria-label="Статус заявки №{{ $application->id }}" required>
                                @foreach($statuses as $status)
                                    <option @selected($application->status === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-primary btn-sm" type="submit">Сохранить</button>
                        </form>
                    </td>
                    <td>{{ $application->review?->text ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Заявок пока нет.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
