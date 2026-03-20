@extends('layouts.app')

@section('title', request()->is('stash/withdraw') ? 'Withdraw' : 'Deposit')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ================= LEFT: LOG ================= --}}
    <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow">

        {{-- HEADER --}}
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold">
                {{ request()->is('stash/withdraw') ? 'Withdraw Log' : 'Deposit Log' }}
            </h2>

            {{-- BUTTON --}}
            @if(request()->is('stash/withdraw'))
                <button onclick="openWithdrawModal()"
                    class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                    Withdraw
                </button>
            @else
                <button onclick="openDepositModal()"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Input
                </button>
            @endif
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">Nama Item</th>
                        <th class="p-3 text-left">Jumlah</th>
                        <th class="p-3 text-left">Date Time</th>
                        <th class="p-3 text-left">Keterangan</th>
                        <th class="p-3 text-left">User</th>
                        <th class="p-3 text-left">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($logs as $log)
                    <tr class="border-t">
                        <td class="p-3">{{ $log->item->name }}</td>

                        <td class="p-3 font-semibold">
                            @if($log->type == 'deposit')
                                <span class="text-green-600">+{{ $log->quantity }}</span>
                            @else
                                <span class="text-red-600">-{{ $log->quantity }}</span>
                            @endif
                        </td>

                        <td class="p-3">
                            {{ $log->created_at->format('d M Y H:i') }}
                        </td>

                        <td class="p-3">{{ $log->description }}</td>
                        <td class="p-3">{{ $log->user->name }}</td>

                        <td class="p-3">
                            <form action="{{ route('stash.destroy', $log->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-400 text-white px-3 py-1 rounded hover:bg-red-500">
                                    🗑
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    {{-- ================= RIGHT: STASH ================= --}}
    <div class="bg-white p-6 rounded-2xl shadow">

        <h2 class="text-lg font-semibold mb-4">Stash</h2>

        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Nama Item</th>
                    <th class="p-3 text-left">Jumlah</th>
                </tr>
            </thead>

            <tbody>
                @foreach($stocks as $stock)
                <tr class="border-t">
                    <td class="p-3">{{ $stock->item->name }}</td>
                    <td class="p-3">{{ $stock->total_stock }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</div>


{{-- ================= MODAL DEPOSIT ================= --}}
<div id="depositModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center">
    <div class="bg-white p-6 rounded-xl w-96">
        <h2 class="text-lg font-semibold mb-4">Deposit</h2>

        <form action="{{ route('stash.store') }}" method="POST">
            @csrf
            <input type="hidden" name="type" value="deposit">

            <select name="item_id" class="w-full border p-2 mb-3 rounded">
                @foreach($items as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                @endforeach
            </select>

            <input type="number" name="quantity" placeholder="Jumlah"
                class="w-full border p-2 mb-3 rounded">

            <input type="text" name="description" placeholder="Keterangan"
                class="w-full border p-2 mb-3 rounded">

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeDepositModal()"
                    class="px-3 py-1 bg-gray-300 rounded">Cancel</button>

                <button class="px-3 py-1 bg-blue-600 text-white rounded">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>


{{-- ================= MODAL WITHDRAW ================= --}}
<div id="withdrawModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center">
    <div class="bg-white p-6 rounded-xl w-96">
        <h2 class="text-lg font-semibold mb-4">Withdraw</h2>

        <form action="{{ route('stash.store') }}" method="POST">
            @csrf
            <input type="hidden" name="type" value="withdraw">

            <select name="item_id" class="w-full border p-2 mb-3 rounded">
                @foreach($items as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                @endforeach
            </select>

            <input type="number" name="quantity" placeholder="Jumlah"
                class="w-full border p-2 mb-3 rounded">

            <input type="text" name="description" placeholder="Keterangan"
                class="w-full border p-2 mb-3 rounded">

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeWithdrawModal()"
                    class="px-3 py-1 bg-gray-300 rounded">Cancel</button>

                <button class="px-3 py-1 bg-red-600 text-white rounded">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>


{{-- ================= SCRIPT ================= --}}
<script>
function openDepositModal() {
    document.getElementById('depositModal').classList.remove('hidden');
}
function closeDepositModal() {
    document.getElementById('depositModal').classList.add('hidden');
}

function openWithdrawModal() {
    document.getElementById('withdrawModal').classList.remove('hidden');
}
function closeWithdrawModal() {
    document.getElementById('withdrawModal').classList.add('hidden');
}
</script>

@endsection
