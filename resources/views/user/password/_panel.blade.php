<div>
  <h3 class="font-semibold mb-3 text-gray-100">Reset / Change Password</h3>

  @if(session('success'))
    <div class="p-3 rounded bg-emerald-900/20 text-emerald-400 border border-emerald-800/50 mb-3">{{ session('success') }}</div>
  @endif

  @php $user = auth()->user(); @endphp

  @if(!empty($user->google_id) && empty($user->password))
    <div class="text-sm text-gray-400 mb-4">It looks like you signed in using Google. You don't have a local password yet. Set one below to allow email/password sign-in.</div>
  @else
    <div class="text-sm text-gray-400 mb-4">Change your account password. For security, you'll need to provide your current password.</div>
  @endif

  @if ($errors->any())
    <div class="p-3 rounded-lg bg-red-900/20 text-red-400 border border-red-800/50 mb-3">
      <ul class="list-disc pl-5 text-sm">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ route('account.password.update') }}" class="space-y-4 max-w-xl">
    @csrf

    @if(empty($user->google_id) || !empty($user->password))
      <div>
        <label class="block text-sm text-gray-300">Current password</label>
        <input name="current_password" type="password" class="w-full border border-neutral-600 bg-neutral-700 text-gray-100 rounded px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400">
      </div>
    @endif

    <div>
      <label class="block text-sm text-gray-300">New password</label>
      <input name="password" type="password" required class="w-full border border-neutral-600 bg-neutral-700 text-gray-100 rounded px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400">
    </div>

    <div>
      <label class="block text-sm text-gray-300">Confirm new password</label>
      <input name="password_confirmation" type="password" required class="w-full border border-neutral-600 bg-neutral-700 text-gray-100 rounded px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400">
    </div>

    <div>
      <button class="px-4 py-2 bg-amber-400 text-black rounded hover:bg-amber-300 font-medium">Update password</button>
      @if(!empty($user->google_id))
        <a href="/auth/google" class="ml-3 text-sm text-gray-400 hover:text-gray-300">Re-authenticate with Google</a>
      @endif
    </div>
  </form>
</div>
