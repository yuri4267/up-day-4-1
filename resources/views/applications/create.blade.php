@extends('layout')
@section('title', 'Оформление заявки')
@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card">
                <div class="card-body p-4">
                    <h1 class="mb-4">Оформление заявки</h1>
                    <form method="post" action="{{ route('applications.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="course_id" class="form-label">Курс</label>
                            <select class="form-select" id="course_id" name="course_id" required>
                                <option value="">Выберите курс</option>
                                @foreach($courses as $course)
                                    <option
                                        value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="start_date" class="form-label">Дата начала обучения</label>
                            <input type="date" class="form-control" id="start_date" name="start_date"
                                   min="{{ now()->toDateString() }}" value="{{ old('start_date') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Способ оплаты</label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option value="">Выберите способ оплаты</option>
                                @foreach($payments as $payment)
                                    <option @selected(old('payment_method') === $payment)>{{ $payment }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn btn-primary" type="submit">Отправить заявку</button>
                        <a class="btn btn-secondary" href="{{ route('applications.index') }}">Назад</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
