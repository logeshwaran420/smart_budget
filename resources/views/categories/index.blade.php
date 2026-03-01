<x-app-layout>

<x-slot name="header">
    <h2 class="text-xl font-semibold">Categories</h2>
</x-slot>

<div x-data="{
        showCategoryModal: false,
        showEditModal: false,
        editCategory: { id: null, name: '', type: '' },
        openEdit(category) {
            this.editCategory = { ...category };
            this.showEditModal = true;
        }
    }" class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- HEADER: ADD BUTTON -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
        <h2 class="text-lg font-semibold text-gray-700">All Categories</h2>
        <button
            @click="showCategoryModal = true"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
            + Add Category
        </button>
    </div>

    <!-- FILTERS -->
    <div class="bg-white p-4 rounded-lg shadow mb-6">
        <form method="GET" action="{{ route('categories.index') }}" class="flex flex-wrap items-end gap-4 justify-between">

            <!-- TYPE FILTER -->
            <div class="flex flex-col flex-1 min-w-[150px]">
                <select name="type" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                    <option value="">All Types</option>
                    <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>Income</option>
                    <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>Expense</option>
                </select>
            </div>

            <!-- SEARCH BY NAME -->
            <div class="flex flex-col flex-1 min-w-[150px]">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
                       placeholder="Search by name">
            </div>

            <!-- ACTIONS -->
            <div class="flex gap-2 items-end">
                <!-- Filter Button -->
                <button type="submit"
                        class="flex items-center gap-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 12.414V19a1 1 0 01-1.447.894l-4-2A1 1 0 019 17v-4.586L3.293 6.707A1 1 0 013 6V4z"/>
                    </svg>
                    Filter
                </button>

                <!-- Clear Button -->
                <a href="{{ route('categories.index') }}"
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
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Type</th>
                    <th class="px-4 py-2 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($categories as $category)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-2">{{ $category->name }}</td>
                        <td class="px-4 py-2">
                            @if($category->type == 'income')
                                <span class="text-green-600 font-semibold">Income</span>
                            @else
                                <span class="text-red-600 font-semibold">Expense</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 flex justify-center gap-4">
                            <button @click="openEdit({ id: {{ $category->id }}, name: '{{ $category->name }}', type: '{{ $category->type }}' })"
                                    class="text-blue-600 hover:underline">Edit</button>

                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline ">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                            No categories found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

         <div class="mt-4 flex justify-end">
        <nav class="inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
            {{-- Previous Page Link --}}
            @if ($categories->onFirstPage())
                <span class="px-3 py-2 ml-0 text-gray-400 bg-gray-100 border border-gray-300 rounded-l-md cursor-not-allowed">Previous</span>
            @else
                <a href="{{ $categories->previousPageUrl() }}"
                   class="px-3 py-2 ml-0 text-gray-700 bg-white border border-gray-300 rounded-l-md hover:bg-blue-50 hover:text-blue-600">
                    Previous
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)
                @if ($page == $categories->currentPage())
                    <span class="px-3 py-2 text-white bg-blue-600 border border-gray-300">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="px-3 py-2 text-gray-700 bg-white border border-gray-300 hover:bg-blue-50 hover:text-blue-600">{{ $page }}</a>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($categories->hasMorePages())
                <a href="{{ $categories->nextPageUrl() }}"
                   class="px-3 py-2 text-gray-700 bg-white border border-gray-300 rounded-r-md hover:bg-blue-50 hover:text-blue-600">Next</a>
            @else
                <span class="px-3 py-2 text-gray-400 bg-gray-100 border border-gray-300 rounded-r-md cursor-not-allowed">Next</span>
            @endif
        </nav>
    </div>

    </div>

    <!-- ADD CATEGORY MODAL -->
    <div
        x-show="showCategoryModal"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
        style="display:none;"
    >
        <div
            @click.away="showCategoryModal=false"
            class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6"
        >
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-xl font-semibold">Add Category</h2>
                <button @click="showCategoryModal=false" class="text-gray-400 hover:text-gray-700 text-xl">✕</button>
            </div>

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Category Name</label>
                    <input type="text" name="name" required
                           class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium mb-1">Type</label>
                    <select name="type" required
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Type</option>
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                    </select>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="showCategoryModal=false"
                            class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow">
                        Save
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- EDIT CATEGORY MODAL -->
    <div
        x-show="showEditModal"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
        style="display:none;"
    >
        <div
            @click.away="showEditModal=false"
            class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6"
        >
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-xl font-semibold">Edit Category</h2>
                <button @click="showEditModal=false" class="text-gray-400 hover:text-gray-700 text-xl">✕</button>
            </div>

            <form action="{{route('categories.update')}}" method="POST">
                @csrf

                   <input type="hidden" name="id" x-model="editCategory.id">

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Category Name</label>
                    <input type="text" name="name" required
                           x-model="editCategory.name"
                           class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium mb-1">Type</label>
                    <select name="type" required x-model="editCategory.type"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Type</option>
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                    </select>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="showEditModal=false"
                            class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow">
                        Update
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

</x-app-layout>