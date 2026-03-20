@extends('layouts.app')

@section('title', 'Tambah Grade')

@section('content')

<div class="bg-white p-6 rounded shadow max-w-lg">

    <h2 class="text-lg font-semibold mb-4">Tambah Grade</h2>

    <form action="{{ route('grades.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="block mb-1">Nama</label>
            <input type="text" name="name"
                class="w-full border p-2 rounded">
        </div>

        <div class="mb-3">
            <label class="block mb-1">Tunjangan</label>
            <input type="number" name="allowance"
                class="w-full border p-2 rounded">
        </div>

        <div class="mb-3">
            <label class="block mb-1">Bonus Overtime</label>
            <input type="number" name="overtime_bonus"
                class="w-full border p-2 rounded">
        </div>

        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Simpan
        </button>

    </form>

</div>

@endsection
