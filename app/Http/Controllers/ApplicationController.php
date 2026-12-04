<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApplicationController
{
    public function index(Request $request)
    {
        $applications = $request->user()->applications()->with(['course', 'review'])->latest()->get();
        return view('applications.index', compact('applications'));
    }

    public function create()
    {
        return view('applications.create', ['courses' => Course::all(), 'payments' => Application::PAYMENTS]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'payment_method' => ['required', Rule::in(Application::PAYMENTS)],
        ]);
        $request->user()->applications()->create($data + ['status' => Application::NEW]);
        return redirect()->route('applications.index')->with('success', 'Заявка отправлена администратору.');
    }

    public function review(Request $request, Application $application)
    {
        abort_unless($application->user_id === $request->user()->id, 403);
        abort_unless($application->status === Application::COMPLETED, 403);
        $data = $request->validate(['text' => ['required', 'string']]);
        $application->review()->updateOrCreate([], $data);
        return back()->with('success', 'Отзыв сохранен.');
    }
}
