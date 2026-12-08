<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (Admin::whereKey(session('admin_id'))->exists()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'admin_email' => ['required', 'email', 'max:255'],
            'admin_password' => ['required', 'string'],
        ], [
            'admin_email.required' => 'Vui lòng nhập email.',
            'admin_email.email' => 'Email không hợp lệ.',
            'admin_password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $admin = Admin::where('admin_email', $validated['admin_email'])->first();

        if (!$admin || !Hash::check($validated['admin_password'], $admin->admin_password)) {
            return back()
                ->withErrors(['admin_email' => 'Email hoặc mật khẩu không chính xác.'])
                ->onlyInput('admin_email');
        }

        $request->session()->regenerate();
        $request->session()->put([
            'admin_id' => $admin->admin_id,
            'admin_name' => $admin->admin_name,
        ]);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function showDashboard(): View
    {
        return view('admin.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
