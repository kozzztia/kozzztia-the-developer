<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', ['settings' => Setting::values()]);
    }

    public function update(SettingRequest $request): RedirectResponse
    {
        Setting::store($request->validated());

        return redirect()->route('admin.settings.edit')->with('status', 'Зміни збережено.');
    }
}
