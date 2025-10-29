<div>
  <h3 class="font-semibold mb-3">Reset / Change Password</h3>

  @if(session('success'))
    <div class="p-3 rounded bg-emerald-50 text-emerald-700 mb-3">{{ session('success') }}</div>
  @endif

  @php $user = auth()->user(); @endphp

  @if(!empty($user->google_id) && empty($user->password))
    <div class="text-sm text-gray-600 mb-4">It looks like you signed in using Google. You don't have a local password yet. Set one below to allow email/password sign-in.</div>
  @else
    <div class="text-sm text-gray-600 mb-4">Change your account password. For security, you'll need to provide your current password.</div>
  @endif

  @if ($errors->any())
    <div class="p-3 rounded-lg bg-red-50 text-red-700 border border-red-200 mb-3">
      <ul class="list-disc pl-5 text-sm">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ route('account.password.update') }}" class="space-y-4 max-w-xl">
    @csrf

    @if(empty($user->google_id) || !empty($user->password))
      <div>
        <label class="block text-sm text-gray-700">Current password</label>
        <input name="current_password" type="password" class="w-full border rounded px-3 py-2">
      </div>
    @endif

    <div>
      <label class="block text-sm text-gray-700">New password</label>
      <input name="password" type="password" required class="w-full border rounded px-3 py-2">
    </div>

    <div>
      <label class="block text-sm text-gray-700">Confirm new password</label>
      <input name="password_confirmation" type="password" required class="w-full border rounded px-3 py-2">
    </div>

    <div>
      <button class="px-4 py-2 bg-indigo-600 text-white rounded">Update password</button>
      @if(!empty($user->google_id))
        <a href="/auth/google" class="ml-3 text-sm text-gray-600">Re-authenticate with Google</a>
      @endif
    </div>
  </form>
</div>
