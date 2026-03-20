@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')

<div class="max-w-xl bg-white p-6 rounded shadow">

    <h1 class="text-lg font-semibold mb-4">Tambah User</h1>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="w-full border p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="w-full border p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="w-full border p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="w-full border p-2 rounded">
                <option value="admin">Admin</option>
                <option value="chief">Chief</option>
                <option value="employee">Employee</option>
            </select>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Simpan
        </button>

    </form>

</div>

@endsection
