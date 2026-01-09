@extends('admin.layout')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Insight</h2>
    
    @if ($errors->any())
        <div class="mb-4 text-red-600 bg-red-100 p-3 rounded">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.insights.update', $insight->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Title</label>
            <input type="text" name="title" value="{{ $insight->title }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Image</label>
            @if($insight->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $insight->image) }}" class="h-40 rounded">
                </div>
            @endif
            <input type="file" name="image" class="w-full border rounded px-3 py-2">
            <p class="text-sm text-gray-500 mt-1">Leave empty to keep current image.</p>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Excerpt (Optional)</label>
            <textarea name="excerpt" rows="3" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">{{ $insight->excerpt }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Content</label>
            <textarea name="content" rows="10" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300" required>{{ $insight->content }}</textarea>
        </div>

        <div class="mb-6 flex items-center">
            <input type="checkbox" name="is_featured" id="is_featured" class="mr-2 h-4 w-4" {{ $insight->is_featured ? 'checked' : '' }}>
            <label for="is_featured" class="text-gray-700 font-bold">Featured Insight?</label>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('admin.insights.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded mr-2 hover:bg-gray-600">Cancel</a>
            <button type="submit" class="bg-[#1739E5] text-white px-4 py-2 rounded hover:bg-blue-700">Update Insight</button>
        </div>
    </form>
</div>
@endsection
