<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramLockController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('programs_unlocked')) {
            return redirect()->route('items.index', 'programs');
        }

        return view('programs.unlock');
    }

    public function unlock(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        $expected = (string) config('organizer.programs_password');
        $given = (string) $validated['password'];

        if ($expected === '' || ! hash_equals($expected, $given)) {
            return back()->withErrors(['password' => 'Неверный пароль.']);
        }

        $request->session()->regenerate();
        $request->session()->put('programs_unlocked', true);

        return redirect()->intended(route('items.index', 'programs'));
    }

    public function lock(Request $request): RedirectResponse
    {
        $request->session()->forget('programs_unlocked');

        return redirect()->route('programs.unlock');
    }
}
