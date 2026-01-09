@extends('admin.layout')

@section('title', 'Quote Details #' . $quote->id)

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.quotes.index') }}" class="text-gray-500 hover:text-gray-700 flex items-center mb-4">
        &larr; Back to Quotes
    </a>
    <h1 class="text-2xl font-bold text-gray-800">Quote Request #{{ $quote->id }}</h1>
    <p class="text-sm text-gray-500">Submitted on {{ $quote->created_at->format('M d, Y H:i') }}</p>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Contact Info --}}
        <div>
            <h3 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-4">Contact Information</h3>
            <dl class="grid grid-cols-1 gap-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Company Name</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $quote->company_name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Respondant Name</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $quote->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $quote->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $quote->phone }}</dd>
                </div>
            </dl>
        </div>

        {{-- Route Info --}}
        <div>
            <h3 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-4">Shipment Route</h3>
            <dl class="grid grid-cols-1 gap-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Mode</dt>
                    <dd class="mt-1 text-sm text-gray-900 capitalize">{{ str_replace('_', ' ', $quote->mode) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Origin</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $quote->origin }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Destination</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $quote->destination }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Cargo Ready By</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $quote->cargo_ready_by->format('M d, Y') }}</dd>
                </div>
            </dl>
        </div>
        
        {{-- Cargo Details --}}
        <div class="md:col-span-2">
            <h3 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-4">Cargo Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Cargo Type</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $quote->cargo_type }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Pieces</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $quote->pieces }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Total Weight</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $quote->weight }} kg</dd>
                </div>
            </div>
        </div>

        {{-- Special Handling --}}
        <div class="md:col-span-2">
            <h3 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-4">Special Handling</h3>
             <div class="flex gap-4">
                 <div class="flex items-center gap-2">
                     <span class="w-4 h-4 rounded-full {{ $quote->dangerous_goods ? 'bg-green-500' : 'bg-gray-300' }}"></span>
                     <span class="text-sm text-gray-700">Dangerous Goods</span>
                 </div>
                 <div class="flex items-center gap-2">
                     <span class="w-4 h-4 rounded-full {{ $quote->cargo_aircraft_only ? 'bg-green-500' : 'bg-gray-300' }}"></span>
                     <span class="text-sm text-gray-700">Cargo Aircraft Only</span>
                 </div>
                 <div class="flex items-center gap-2">
                     <span class="w-4 h-4 rounded-full {{ $quote->screened_cargo ? 'bg-green-500' : 'bg-gray-300' }}"></span>
                     <span class="text-sm text-gray-700">Screened Cargo (SPX)</span>
                 </div>
             </div>
        </div>
    </div>
    
    <div class="bg-gray-50 px-6 py-4 flex justify-end">
         <form action="{{ route('admin.quotes.destroy', $quote->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this quote?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Delete Quote Request</button>
        </form>
    </div>
</div>
@endsection
