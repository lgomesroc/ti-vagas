<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Integrations\Exceptions\IntegrationException;
use App\Models\User;
use App\Services\Applications\ProviderRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        Auth::login(User::create($data));
        $request->session()->regenerate();

        return redirect()->intended(route('applications.index'));
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $credentials['email'] = mb_strtolower(trim($credentials['email']));

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'E-mail ou senha incorretos.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('applications.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        // Mantém o aceite dos termos e a região; apenas encerra a identidade.
        $request->session()->regenerate(true);
        $request->session()->regenerateToken();

        return redirect()->route('vacancies.index');
    }

    public function destroy(Request $request, ProviderRegistry $providers): RedirectResponse
    {
        $request->validate(['password' => ['required', 'current_password']]);
        $user = $request->user();

        foreach ($user->integrationConnections as $connection) {
            try {
                $providers->get($connection->provider)->revoke($connection);
            } catch (IntegrationException) {
                // A exclusão da conta não depende do serviço externo.
            }
        }

        Auth::logout();
        $user->delete();
        $request->session()->regenerate(true);

        return redirect()->route('vacancies.index');
    }
}
