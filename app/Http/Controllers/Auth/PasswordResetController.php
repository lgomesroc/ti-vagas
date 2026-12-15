<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class PasswordResetController extends Controller
{
    public function request(): View
    {
        return view('auth.forgot-password');
    }

    public function email(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email']]);

        // Sem envio real, o mailer "log" gravaria o link de redefinição nos logs.
        if (app()->isProduction() && config('mail.default') === 'log') {
            return back()->with('error', 'A recuperação de senha ainda não está disponível.');
        }

        try {
            Password::sendResetLink(['email' => mb_strtolower($data['email'])]);
        } catch (Throwable $exception) {
            // Uma falha de envio só ocorre para contas existentes: não pode aparecer.
            report($exception);
        }

        // Mesma resposta para e-mail existente ou não.
        return back()->with('status', 'Se houver uma conta com esse e-mail, enviaremos um link para redefinir a senha.');
    }

    public function edit(Request $request, string $token): View
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);
        $data['email'] = mb_strtolower($data['email']);

        $status = Password::reset($data, function (User $user, string $password): void {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
        });

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages(['email' => 'O link é inválido ou expirou. Peça um novo.']);
        }

        return redirect()->route('login')->with('status', 'Senha alterada. Entre com a nova senha.');
    }
}
