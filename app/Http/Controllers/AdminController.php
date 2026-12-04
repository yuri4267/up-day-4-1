<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController
{
    public function index()
    {
        $applications = Application::with(['user', 'course', 'review'])->latest()->get();
        return view('admin.index', ['applications' => $applications, 'statuses' => Application::STATUSES]);
    }

    public function update(Request $request, Application $application)
    {
        $data = $request->validate(['status' => ['required', Rule::in(Application::STATUSES)]]);
        $application->update($data);
        return back()->with('success', 'Статус заявки обновлен.');
    }
}
