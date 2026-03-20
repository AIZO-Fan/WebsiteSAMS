@extends('layouts.app')

@section('content')

<div class="p-4">

    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-semibold">Grades</h1>

        <div class="flex gap-2">

            {{-- 🔴 HAPUS MASSAL --}}
            <form id="bulkDeleteForm" action="{{ route('grades.bulkDelete') }}" method="POST"
                onsubmit="return confirm('Yakin ingin hapus data terpilih?')">
                @csrf
                @method('DELETE')

                <button type="submit"
                    class="bg-red-500 text-white px-4 py-2 rounded-lg">
                    Hapus
                </button>
            </form>

            {{-- 🔵 TAMBAH --}}
            <a href="{{ route('grades.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg">
               Tambah
            </a>

        </div>
    </div>

    <div class="bg-white rounded-2xl shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="p-3">
                        <input type="checkbox" id="checkAll">
                    </th>
                    <th class="p-3">Nama</th>
                    <th class="p-3">Tunjangan</th>
                    <th class="p-3">Bonus Overtime</th>
                    <th class="p-3">Jumlah Member</th>
                </tr>
            </thead>

            <tbody>
                @forelse($grades as $grade)
                    <tr class="border-t">
                        <td class="p-3">
                            <input type="checkbox" name="ids[]"
                                value="{{ $grade->id }}"
                                form="bulkDeleteForm">
                        </td>

                        <td class="p-3">{{ $grade->name }}</td>

                        <td class="p-3">
                            ${{ number_format($grade->allowance, 0, ',', '.') }}
                        </td>

                        <td class="p-3">
                            ${{ number_format($grade->overtime_bonus, 0, ',', '.') }} / jam
                        </td>

                        <td class="p-3">
                            {{ $grade->employees_count ?? 0 }} member
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">
                            Data kosong
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- CHECK ALL SCRIPT --}}
<script>
document.getElementById('checkAll').addEventListener('click', function () {
    let checkboxes = document.querySelectorAll('input[name="ids[]"]');
    checkboxes.forEach(cb => cb.checked = this.checked);
});
</script>

@endsection
