<?php

namespace app\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use app\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $user = User::find($id);

        $validated = $request->validateWithBag('updatePassword', [
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return Redirect::route('profile.edit', $user->id)->with('status', 'password-updated');
    }
}
