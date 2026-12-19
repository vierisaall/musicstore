@extends('layouts.app')
@section('title', 'Registrasi Pelanggan - MusicStore')
@section('content')
<div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-6 text-center">Daftar Pelanggan Member</h1>
    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Nama Depan</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nama Belakang</label>
                <input type="text" name="nama_belakang" value="{{ old('nama_belakang') }}" class="w-full border rounded-lg px-3 py-2">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded-lg px-3 py-2">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">No. Telepon</label>
                <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Provinsi</label>
                <input type="text" name="provinsi" value="{{ old('provinsi', 'Jawa Barat') }}" class="w-full border rounded-lg px-3 py-2">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Alamat Lengkap</label>
            <textarea name="alamat" rows="2" class="w-full border rounded-lg px-3 py-2">{{ old('alamat') }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password" required class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required class="w-full border rounded-lg px-3 py-2">
            </div>
        </div>
        <button type="submit" class="w-full bg-amber-500 text-slate-900 py-2.5 rounded-lg font-bold hover:bg-amber-400">
            Daftar Sekarang
        </button>
    </form>
</div>
@endsection