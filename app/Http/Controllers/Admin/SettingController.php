<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Settings\Settings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class SettingController extends Controller
{
    public function edit(Settings $settings): View
    {
        $values = [];

        foreach (array_keys(Settings::EDITABLE) as $key) {
            $values[$key] = $settings->get($key);
        }

        return view('admin.settings', [
            'fields' => Settings::EDITABLE,
            'values' => $values,
        ]);
    }

    public function update(Request $request, Settings $settings): RedirectResponse
    {
        $payload = [];

        foreach (array_keys(Settings::EDITABLE) as $key) {
            $field = str_replace('.', '_', $key);

            if (! $request->exists($field)) {
                continue;
            }

            $payload[$key] = $request->input($field);
        }

        $settings->put($payload, $request->user()->id, $request->ip());

        return back()->with('status', 'الإعدادات اتحفظت.');
    }
}
