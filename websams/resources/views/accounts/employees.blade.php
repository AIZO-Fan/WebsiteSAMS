@extends('layouts.app')

@section('title', 'Employee')

@section('content')

<div class="bg-white p-6 rounded-2xl shadow">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-5">
        <h2 class="text-xl font-semibold text-gray-700">Data Employee</h2>

        <a href="{{ route('users.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm shadow">
            + Tambah Akun
        </a>
    </div>

    {{-- TABLE --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm border rounded-xl overflow-hidden">

            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="p-3 text-left">Username</th>
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3 text-left">Role</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3 font-medium">{{ $user->username }}</td>
                    <td class="p-3">{{ $user->name }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-600">
                            {{ $user->role }}
                        </span>
                    </td>

                    {{-- AKSI --}}
                    <td class="p-3 text-center">
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin hapus user ini?')">
                            @csrf
                            @method('DELETE')

                            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="4" class="text-center p-5 text-gray-500">
                        Tidak ada data employee
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
