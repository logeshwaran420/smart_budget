<x-app-layout>
<x-slot name="header">
    <h2 class="text-xl font-semibold">Transactions</h2>
</x-slot>

<div x-data="{ showTransactionModal: false }" class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- HEADER: ADD BUTTON -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
        <h2 class="text-lg font-semibold text-gray-700">All Transactions</h2>
        <button
            @click="showTransactionModal = true"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
            + Add Transaction
        </button>
    </div>

    <!-- FILTERS -->
   <!-- FILTERS -->
<div class="bg-white p-4 rounded-lg shadow mb-6">
    <form method="GET" action="{{ route('transactions.index') }}" class="flex flex-wrap items-end gap-4 justify-between">

        <!-- FROM DATE -->
        <div class="flex flex-col flex-1 min-w-[150px]">
            <input type="date" name="from_date" value="{{ request('from_date') }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
                   placeholder="From">
        </div>

        <!-- TO DATE -->
        <div class="flex flex-col flex-1 min-w-[150px]">
            <input type="date" name="to_date" value="{{ request('to_date') }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
                   placeholder="To">
        </div>

        <!-- ACCOUNT -->
        <div class="flex flex-col flex-1 min-w-[150px]">
            <select name="account_id"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                <option value="">All Accounts</option>
                @foreach($accounts as $account)
                    <option value="{{ $account->id }}" {{ request('account_id') == $account->id ? 'selected' : '' }}>
                        {{ $account->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- CATEGORY -->
        <div class="flex flex-col flex-1 min-w-[150px]">
            <select name="category_id"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- ACTIONS -->
        <div class="flex gap-2 items-end">
            <!-- Filter Button with Icon -->
            <button type="submit"
                    class="flex items-center gap-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 12.414V19a1 1 0 01-1.447.894l-4-2A1 1 0 019 17v-4.586L3.293 6.707A1 1 0 013 6V4z"/>
                </svg>
                Filter
            </button>

            <!-- Clear Button with Icon -->
            <a href="{{ route('transactions.index') }}"
               class="flex items-center gap-1 px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Clear
            </a>
        </div>
    </form>
</div>

    <!-- TABLE -->
    <div class="bg-white p-4 rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr class="text-sm font-medium text-gray-600 uppercase">
                    <th class="px-4 py-2 text-center">Date</th>
                    <th class="px-4 py-2 text-left">Account</th>
                    <th class="px-4 py-2 text-left">Category</th>
                    <th class="px-4 py-2 text-right">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($transactions as $t)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-2 text-center">{{ \Carbon\Carbon::parse($t->transaction_date)->format('d M, Y') }}</td>
                    <td class="px-4 py-2">{{ $t->account->name }}</td>
                    <td class="px-4 py-2">{{ $t->category->name }}</td>
                    <td class="px-4 py-2 text-right font-semibold {{ $t->category->type=='income' ? 'text-green-600' : 'text-red-600' }}">
                        ₹ {{ number_format($t->amount,2) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-4 text-center text-gray-500">No transactions found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

         <div class="mt-4 flex justify-end">
    <nav class="inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
        {{-- Previous Page Link --}}
        @if ($transactions->onFirstPage())
            <span class="px-3 py-2 ml-0 text-gray-400 bg-gray-100 border border-gray-300 rounded-l-md cursor-not-allowed">Previous</span>
        @else
            <a href="{{ $transactions->previousPageUrl() }}"
               class="px-3 py-2 ml-0 text-gray-700 bg-white border border-gray-300 rounded-l-md hover:bg-blue-50 hover:text-blue-600">
                Previous
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($transactions->getUrlRange(1, $transactions->lastPage()) as $page => $url)
            @if ($page == $transactions->currentPage())
                <span class="px-3 py-2 text-white bg-blue-600 border border-gray-300">{{ $page }}</span>
            @else
                <a href="{{ $url }}" class="px-3 py-2 text-gray-700 bg-white border border-gray-300 hover:bg-blue-50 hover:text-blue-600">{{ $page }}</a>
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($transactions->hasMorePages())
            <a href="{{ $transactions->nextPageUrl() }}"
               class="px-3 py-2 text-gray-700 bg-white border border-gray-300 rounded-r-md hover:bg-blue-50 hover:text-blue-600">Next</a>
        @else
            <span class="px-3 py-2 text-gray-400 bg-gray-100 border border-gray-300 rounded-r-md cursor-not-allowed">Next</span>
        @endif
    </nav>
</div>
    </div>

    <!-- MODAL -->
    <div
        x-show="showTransactionModal"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
        style="display:none;"
    >
        <div
            @click.away="showTransactionModal=false"
            class="bg-white w-full max-w-lg rounded-2xl shadow-xl p-6"
        >
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-xl font-semibold">Add Transaction</h2>
                <button @click="showTransactionModal=false" class="text-gray-400 hover:text-gray-700 text-xl">✕</button>
            </div>

            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf

                <!-- DATE -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Date</label>
                    <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required
                           class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- ACCOUNT + CATEGORY GRID -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Account</label>
                        <select name="account_id" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                            @foreach($accounts as $account)
                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Category</label>
                        <select name="category_id" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- AMOUNT -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Amount</label>
                    <input type="number" name="amount" step="0.01" placeholder="0.00" required
                           class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- NOTE -->
                <div class="mb-5">
                    <label class="block text-sm font-medium mb-1">Note (optional)</label>
                    <textarea name="note" rows="3" placeholder="Lunch, Salary..." class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <!-- BUTTONS -->
                <div class="flex justify-end gap-3">
                    <button type="button" @click="showTransactionModal=false" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
</x-app-layout>