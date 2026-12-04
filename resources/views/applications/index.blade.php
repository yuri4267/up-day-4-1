@php use App\Models\Application; @endphp
@extends('layout')
@section('title', 'Личный кабинет')
@section('content')
    <h1>Личный кабинет</h1>
    <p>{{ auth()->user()->full_name }}</p>
    <a class="btn btn-primary mb-4" href="{{ route('applications.create') }}">Оформить заявку</a>
    <h2 class="mb-3">История заявок</h2>
    @forelse($applications as $application)
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-2">
                    <h3 class="card-title mb-0">{{ $application->course->name }}</h3>
                    @php
                        $color = match($application->status) {
                            Application::NEW => 'secondary',
                            Application::STUDYING => 'primary',
                            Application::COMPLETED => 'success',
                            default => 'secondary',
                        };
                    @endphp
                    <span class="badge text-bg-{{ $color }}">{{ $application->status }}</span>

                </div>
                <p class="card-text mb-1">Дата начала: {{ $application->start_date->format('d.m.Y') }}</p>
                <p class="card-text mb-1">Способ оплаты: {{ $application->payment_method }}</p>
                <p class="card-text mb-0"><small class="text-body-secondary">Заявка №{{ $application->id }}
                        от {{ $application->created_at->format('d.m.Y H:i') }}</small></p>
                @if($application->status === Application::COMPLETED)
                    <hr>
                    <form method="post" action="{{ route('applications.review', $application) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="review-{{ $application->id }}">Отзыв</label>
                            <textarea class="form-control" id="review-{{ $application->id }}" name="text" rows="3"
                                      required>{{ $application->review?->text }}</textarea>
                        </div>
                        <button class="btn btn-primary"
                                type="submit">{{ $application->review ? 'Обновить отзыв' : 'Оставить отзыв' }}</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-info">У вас пока нет заявок.</div>
    @endforelse
@endsection
