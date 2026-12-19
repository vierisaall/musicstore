@extends('layouts.app')
@section('title', 'Login — MusicStore')

@section('content')
<div class="max-w-md mx-auto my-12 bg-white border border-stone-200 p-8 rounded-xl shadow-sm">
    <h1 class="text-2xl font-bold text-neutral-900 mb-6 text-center">Masuk ke Akun</h1>

    @if(session('error'))
        <div class="mb-5 bg-red-50 border-l-4 border-red-600 text-red-700 p-3.5 text-xs font-medium rounded">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 bg-red-50 border-l-4 border-red-600 text-red-700 p-3.5 text-xs rounded">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-neutral-900">
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Password</label>
            <input type="password" name="password" required
                class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-neutral-900">
        </div>
        <button type="submit"
            class="w-full bg-slate-900 text-white py-2.5 rounded-lg font-semibold hover:bg-slate-800 transition">
            Login
        </button>
    </form>

    <div class="mt-5 text-center text-xs text-neutral-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-bold text-[#6b4f3a] hover:underline">Daftar Sekarang</a>
    </div>
</div>
@endsection