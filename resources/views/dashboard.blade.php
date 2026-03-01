<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        {{-- ================= SUMMARY CARDS ================= --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

            {{-- TOTAL BALANCE --}}
            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-sm text-gray-500">Total Balance</p>
                <h3 class="text-2xl font-bold text-green-600">
                    ₹ {{ number_format($totalBalance ?? 0,2) }}
                </h3>
            </div>

            {{-- TOTAL INCOME --}}
            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-sm text-gray-500">Income</p>
                <h3 class="text-2xl font-bold text-blue-600">
                    ₹ {{ number_format($totalIncome ?? 0,2) }}
                </h3>
            </div>

            {{-- TOTAL EXPENSE --}}
            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-sm text-gray-500">Expenses</p>
                <h3 class="text-2xl font-bold text-red-600">
                    ₹ {{ number_format($totalExpense ?? 0,2) }}
                </h3>
            </div>

            {{-- ACTIVE BUDGETS --}}
            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-sm text-gray-500">Active Budgets</p>
                <h3 class="text-2xl font-bold text-purple-600">
                    {{ $budgetCount ?? 0 }}
                </h3>
            </div>

        </div>


        {{-- ================= BUDGET USAGE ================= --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold mb-4">
                Budget Usage
            </h3>

            @forelse($budgets as $budget)
                <div class="mb-5">

                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-medium">
                            {{ $budget->category->name }}
                        </span>

                        <span>
                            ₹ {{ number_format($budget->spent,2) }}
                            /
                            ₹ {{ number_format($budget->amount_limit,2) }}
                        </span>
                    </div>

                    {{-- PROGRESS BAR --}}
                    <div class="w-full bg-gray-200 h-3 rounded-full">
                        <div class="h-3 rounded-full
                            {{ $budget->percent_used >= 100 ? 'bg-red-500' :
                               ($budget->percent_used >= 70 ? 'bg-yellow-500' : 'bg-green-500') }}"
                            style="width: {{ $budget->percent_used }}%">
                        </div>
                    </div>

                </div>
            @empty
                <p class="text-gray-500 text-sm">
                    No budgets available
                </p>
            @endforelse
        </div>


        {{-- ================= RECENT TRANSACTIONS ================= --}}
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="p-5 border-b">
                <h3 class="text-lg font-semibold">
                    Recent Transactions
                </h3>
            </div>

            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase">
                    <tr>
                        <th class="p-3 text-left">Date</th>
                        <th class="p-3 text-left">Category</th>
                        <th class="p-3 text-right">Amount</th>
                        <th class="p-3 text-left">Type</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                @forelse($transactions as $t)
                    <tr class="hover:bg-gray-50">

                        <td class="p-3">
                            {{ \Carbon\Carbon::parse($t->transaction_date)->format('d M Y') }}
                        </td>

                        <td class="p-3">
                            {{ $t->category->name ?? '-' }}
                        </td>

                        <td class="p-3 text-right font-semibold
                            {{ $t->type == 'income' ? 'text-green-600':'text-red-600' }}">
                            ₹ {{ number_format($t->amount,2) }}
                        </td>

                        <td class="p-3 capitalize">
                            {{ $t->category->type }}
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-500">
                            No transactions found
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>

        </div>

    </div>
</x-app-layout>