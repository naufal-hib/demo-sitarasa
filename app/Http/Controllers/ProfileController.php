<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;


class ProfileController extends Controller
{
  /**
   * Display the user's profile form.
   */
  public function edit(Request $request): View
  {
    return view('profile.edit', [
      'user' => $request->user(),
    ]);
  }

  /**
   * Update the user's profile information.
   */
  public function update(ProfileUpdateRequest $request): RedirectResponse
  {
    $emailChanged = $request->user()->email !== $request->email;

    $request->user()->fill($request->validated());

    if ($request->user()->isDirty('email')) {
      $request->user()->email_verified_at = null;

      // Kirim email verifikasi secara otomatis saat update
      try {
        $request->user()->save();
        $request->user()->sendEmailVerificationNotification();

        return Redirect::route('profile.edit')->with('status', 'profile-updated')
          ->with('email-changed', true)
          ->with('verification-sent', true); // Tambahkan flag ini
      } catch (\Exception $e) {
        Log::error('Failed to send verification email: ' . $e->getMessage());

        return Redirect::route('profile.edit')->with('status', 'profile-updated')
          ->with('email-changed', true)
          ->with('verification-error', true); // Indikasi error
      }
    }

    $request->user()->save();

    return Redirect::route('profile.edit')->with('status', 'profile-updated');
  }

  /**
   * Update the user's avatar.
   */
  public function updateAvatar(Request $request): RedirectResponse
  {
    $validated = $request->validate([
      'avatar_id' => 'required|integer|min:1|max:16',
    ]);

    $user = $request->user();
    $user->avatar_id = $validated['avatar_id'];
    $user->save();

    return Redirect::route('profile.edit')->with('status', 'avatar-updated');
  }

  /**
   * Delete the user's account.
   * Only available to superadmin via user management
   */
  public function destroy(Request $request): RedirectResponse
  {
    // Hanya superadmin yang bisa hapus user dan hanya melalui manajemen user
    if (!$request->user()->roles->pluck('name')->contains('superadmin')) {
      abort(403);
    }

    $request->validateWithBag('userDeletion', [
      'password' => ['required', 'current_password'],
    ]);

    $user = $request->user();

    Auth::logout();

    $user->delete();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return Redirect::to('/');
  }
}
