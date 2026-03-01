<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Budgets</h2>
    </x-slot>

    <div
        x-data="{
            showAddModal:false,
            showEditModal:false,
            editBudget:{ id:'', category_id:'', amount_limit:'', month:'', year:'' }
        }"
        class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
    >

    {{-- ================= HEADER ================= --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-semibold text-gray-700">All Budgets</h2>

        <button @click="showAddModal=true"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
            + Add Budget
        </button>
    </div>

    {{-- ================= FILTERS ================= --}}
  {{-- ================= FILTERS ================= --}}
<div class="bg-white p-6 rounded-lg shadow mb-6">
    <form method="GET"
          action="{{ route('budgets.index') }}"
          class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">

        {{-- CATEGORY --}}
        <div class="w-full">
            <label class="text-sm font-medium mb-1 block">
                Category
            </label>
            <select name="category_id"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected':'' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- MONTH --}}
        <div class="w-full">
            <label class="text-sm font-medium mb-1 block">
                Month
            </label>
            <select name="month"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                <option value="">All Months</option>
                @for($m=1;$m<=12;$m++)
                    <option value="{{ $m }}"
                        {{ request('month')==$m?'selected':'' }}>
                        {{ date('F', mktime(0,0,0,$m,1)) }}
                    </option>
                @endfor
            </select>
        </div>

        {{-- YEAR --}}
        <div class="w-full">
            <label class="text-sm font-medium mb-1 block">
                Year
            </label>
            <input type="number"
                   name="year"
                   value="{{ request('year') }}"
                   placeholder="2026"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- FILTER BUTTON --}}
        <div class="w-full">
            <button type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                 Filter
            </button>
        </div>

        {{-- CLEAR BUTTON --}}
        <div class="w-full">
            <a href="{{ route('budgets.index') }}"
               class="block text-center w-full bg-gray-200 py-2 rounded-lg hover:bg-gray-300">
                Clear
            </a>
        </div>

    </form>
</div>
    {{-- ================= TABLE ================= --}}
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-50 text-sm uppercase text-gray-600">
                <tr>
                    <th class="p-3 text-left">Category</th>
                    <th class="p-3 text-right">Limit</th>
                    <th class="p-3 text-right">Spent</th>
                    <th class="p-3 text-right">Remaining</th>
                    <th class="p-3 text-left">Usage</th>
                    <th class="p-3 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">
            @forelse($budgets as $budget)
                <tr class="hover:bg-gray-50">

                    <td class="p-3">
                        {{ $budget->category->name }}
                        <div class="text-xs text-gray-500">
                            {{ date('F', mktime(0,0,0,$budget->month,1)) }}
                            {{ $budget->year }}
                        </div>
                    </td>

                    <td class="p-3 text-right font-semibold">
                        ₹ {{ number_format($budget->amount_limit,2) }}
                    </td>

                    <td class="p-3 text-right text-red-600">
                        ₹ {{ number_format($budget->spent,2) }}
                    </td>

                    <td class="p-3 text-right text-green-600">
                        ₹ {{ number_format($budget->remaining,2) }}
                    </td>

                    {{-- PROGRESS BAR --}}
                    <td class="p-3 w-56">
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="h-3 rounded-full
                                {{ $budget->percent_used >= 100 ? 'bg-red-500' :
                                   ($budget->percent_used >= 70 ? 'bg-yellow-500' : 'bg-green-500') }}"
                                style="width: {{ $budget->percent_used }}%">
                            </div>
                        </div>
                        <span class="text-xs text-gray-600">
                            {{ round($budget->percent_used) }}% used
                        </span>
                    </td>

                    {{-- ACTIONS --}}
                    <td class="p-3 text-center flex justify-center gap-3">

                        {{-- EDIT --}}
                        <button
                            @click="
                                showEditModal=true;
                                editBudget.id={{ $budget->id }};
                                editBudget.category_id='{{ $budget->category_id }}';
                                editBudget.amount_limit='{{ $budget->amount_limit }}';
                                editBudget.month='{{ $budget->month }}';
                                editBudget.year='{{ $budget->year }}';
                            "
                            class="text-blue-600 hover:underline">
                            Edit
                            </button>

                         <form action="{{ route('budgets.destroy', $budget->id) }}" method="POST" class="inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline ">Delete</button>
                            </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6"
                        class="text-center py-6 text-gray-500">
                        No budgets found
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div class="p-4 flex justify-end">
            {{ $budgets->links() }}
        </div>
    </div>

    {{-- ================= ADD MODAL ================= --}}
    <div x-show="showAddModal"
         class="fixed inset-0 bg-black/50 flex items-center justify-center"
         style="display:none;">
        <div @click.away="showAddModal=false"
             class="bg-white w-full max-w-md rounded-xl p-6">

            <h2 class="text-lg font-semibold mb-4">Add Budget</h2>

            <form action="{{ route('budgets.store') }}" method="POST">
                @csrf

                <select name="category_id" required
                        class="w-full border rounded-lg px-3 py-2 mb-3">
                    <option value="">Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <input type="number" step="0.01"
                       name="amount_limit"
                       placeholder="Budget Limit"
                       required
                       class="w-full border rounded-lg px-3 py-2 mb-3">

                <select name="month" required
                        class="w-full border rounded-lg px-3 py-2 mb-3">
                    @for($m=1;$m<=12;$m++)
                        <option value="{{ $m }}">
                            {{ date('F', mktime(0,0,0,$m,1)) }}
                        </option>
                    @endfor
                </select>

                <input type="number" name="year"
                       value="{{ date('Y') }}"
                       required
                       class="w-full border rounded-lg px-3 py-2 mb-4">

                <div class="flex justify-end gap-3">
                    <button type="button"
                        @click="showAddModal=false"
                        class="bg-gray-200 px-4 py-2 rounded">
                        Cancel
                    </button>

                    <button class="bg-blue-600 text-white px-4 py-2 rounded">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= EDIT MODAL ================= --}}
<div x-show="showEditModal"
     class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
     style="display:none;">

    <div @click.away="showEditModal=false"
         class="bg-white w-full max-w-md rounded-xl p-6 shadow-lg">

        <h2 class="text-lg font-semibold mb-4">
            Edit Budget
        </h2>

        <form action="{{route('budgets.update')}}" method="POST">
            @csrf
             <input type="hidden" name="id" x-model="editBudget.id">

            {{-- CATEGORY --}}
          <select name="category_id"
                x-model="editBudget.category_id"
                required
                class="w-full border rounded-lg px-3 py-2 mb-3">

            <option value="">Category</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach

        </select>

            {{-- LIMIT --}}
            <input type="number"
                   step="0.01"
                   name="amount_limit"
                   x-model="editBudget.amount_limit"
                   required
                   class="w-full border rounded-lg px-3 py-2 mb-3">

            {{-- MONTH --}}
            <select name="month"
                    x-model="editBudget.month"
                    required
                    class="w-full border rounded-lg px-3 py-2 mb-3">
                @for($m=1;$m<=12;$m++)
                    <option value="{{ $m }}">
                        {{ date('F', mktime(0,0,0,$m,1)) }}
                    </option>
                @endfor
            </select>

            {{-- YEAR --}}
            <input type="number"
                   name="year"
                   x-model="editBudget.year"
                   required
                   class="w-full border rounded-lg px-3 py-2 mb-4">

            <div class="flex justify-end gap-3">
                <button type="button"
                        @click="showEditModal=false"
                        class="bg-gray-200 px-4 py-2 rounded">
                    Cancel
                </button>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Update
                </button>
            </div>

        </form>
    </div>
</div>

</div>

</x-app-layout>