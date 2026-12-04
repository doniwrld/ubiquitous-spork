<?php

namespace App\Http\Controllers;

use App\Support\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function loginForm(): View|RedirectResponse
    {
        if ($redirect = $this->alreadyIn()) {
            return $redirect;
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], $this->messages());

        if (! Account::attempt($data['email'], $data['password'])) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi belum cocok.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function google(): RedirectResponse
    {
        return back()->withErrors([
            'google' => 'Masuk dengan Google belum tersedia di prototipe ini. Pakai akun contoh di bawah.',
        ]);
    }

    public function registerForm(): View|RedirectResponse
    {
        if ($redirect = $this->alreadyIn()) {
            return $redirect;
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
            'phone' => preg_replace('/\D+/', '', (string) $request->input('phone')) ?? '',
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:60'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'regex:/^08\d{8,12}$/'],
            'password' => ['required', 'string', 'min:8', 'max:80'],
            'terms' => ['accepted'],
        ], $this->messages());

        if (Account::find($data['email']) !== null) {
            return back()
                ->withErrors(['email' => 'Email ini sudah terdaftar. Silakan masuk.'])
                ->withInput($request->except('password'));
        }

        Account::register($data['name'], $data['email'], $data['phone'], $data['password']);
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function forgotForm(): View|RedirectResponse
    {
        if ($redirect = $this->alreadyIn()) {
            return $redirect;
        }

        return view('auth.forgot');
    }

    public function forgot(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ], $this->messages());

        if (Account::find($data['email']) === null) {
            return back()
                ->withErrors(['email' => 'Email belum terdaftar.'])
                ->onlyInput('email');
        }

        $request->session()->put('password_reset_email', strtolower($data['email']));

        return redirect()->route('password.reset');
    }

    public function resetForm(): View|RedirectResponse
    {
        $email = $this->resetEmail();

        if ($email === null) {
            return redirect()->route('password.forgot');
        }

        return view('auth.reset', ['email' => $email]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $email = $this->resetEmail();

        if ($email === null) {
            return redirect()->route('password.forgot');
        }

        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'max:80', 'confirmed'],
        ], $this->messages());

        Account::updatePassword($email, $data['password']);
        $request->session()->forget('password_reset_email');

        return redirect()
            ->route('login')
            ->with('status', 'Kata sandi baru sudah tersimpan. Silakan masuk.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Account::logout();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function terms(): View
    {
        return view('auth.terms');
    }

    private function alreadyIn(): ?RedirectResponse
    {
        return Account::user() === null ? null : redirect()->route('home');
    }

    private function resetEmail(): ?string
    {
        $email = session('password_reset_email');

        if (! is_string($email) || Account::find($email) === null) {
            return null;
        }

        return strtolower($email);
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'name.required' => 'Isi nama lengkap dulu.',
            'name.min' => 'Nama minimal 3 karakter.',
            'email.required' => 'Isi email dulu.',
            'email.email' => 'Format email belum tepat.',
            'phone.required' => 'Isi nomor WhatsApp dulu.',
            'phone.regex' => 'Nomor diawali 08, 10–14 digit.',
            'password.required' => 'Isi kata sandi dulu.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Ulangan kata sandi belum sama.',
            'terms.accepted' => 'Centang persetujuan dulu.',
        ];
    }
}
