@extends('layouts.app')
@section('title','Profile')
@section('subtitle','Account settings')

@section('content')
<div class="space-y-6">

  {{-- Flash --}}
  @if (session('status') === 'profile-updated')
    <div class="rounded-2xl bg-emerald-500/10 ring-1 ring-emerald-500/20 px-4 py-3 text-emerald-800">
      Profile updated.
    </div>
  @endif
  @if (session('status') === 'password-updated')
    <div class="rounded-2xl bg-emerald-500/10 ring-1 ring-emerald-500/20 px-4 py-3 text-emerald-800">
      Password updated.
    </div>
  @endif

  {{-- Profile info --}}
  <div class="card rounded-[2rem] overflow-hidden">
    <div class="p-5 border-b border-black/10 dark:border-white/10">
      <h2 class="text-base font-semibold text-slate-900 dark:text-white">Profile Information</h2>
      <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Update name and email.</p>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" class="p-5 space-y-4">
      @csrf
      @method('PATCH')

      <div>
        <label class="text-sm text-slate-700 dark:text-slate-300">Name</label>
        <input name="name" value="{{ old('name', $user->name) }}" required
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60">
        @error('name') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
      </div>

      <div>
        <label class="text-sm text-slate-700 dark:text-slate-300">Email</label>
        <input name="email" type="email" value="{{ old('email', $user->email) }}" required
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 dark:ring-white/
