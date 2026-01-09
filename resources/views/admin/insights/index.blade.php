@extends('admin.layout')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Insights</h2>
    <a href="{{ route('admin.insights.create') }}" class="bg-[#1739E5] text-white px-4 py-2 rounded hover:bg-blue-700 transition">
        + Add New Insight
    </a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full leading-normal">
        <thead>
            <tr>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Title
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Published At
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Featured
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Actions
                </th>
            </tr>
        </thead>
        <tbody>
            @forelse($insights as $insight)
            <tr>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <div class="flex items-center">
                        @if($insight->image)
                        <div class="flex-shrink-0 w-10 h-10">
                            <img class="w-full h-full rounded-full object-cover" src="{{ asset('storage/' . $insight->image) }}" alt="" />
                        </div>
                        @endif
                        <div class="ml-3">
                            <p class="text-gray-900 whitespace-no-wrap font-semibold">
                                {{ $insight->title }}
                            </p>
                            <p class="text-gray-500 whitespace-no-wrap text-xs">{{ $insight->slug }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <p class="text-gray-900 whitespace-no-wrap">
                        {{ $insight->published_at ? $insight->published_at->format('M d, Y') : 'Draft' }}
                    </p>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <span class="relative inline-block px-3 py-1 font-semibold text-green-900 leading-tight">
                        <span aria-hidden="true" class="absolute inset-0 {{ $insight->is_featured ? 'bg-green-200' : 'bg-gray-200' }} opacity-50 rounded-full"></span>
                        <span class="relative">{{ $insight->is_featured ? 'Yes' : 'No' }}</span>
                    </span>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <a href="{{ route('admin.insights.edit', $insight->id) }}" class="text-blue-600 hover:text-blue-900 mr-4">Edit</a>
                    <form action="{{ route('admin.insights.destroy', $insight->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                    No insights found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-5 bg-white border-t flex flex-col xs:flex-row items-center xs:justify-between">
        {{ $insights->links() }}
    </div>
</div>
@endsection
