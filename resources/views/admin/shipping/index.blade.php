@extends('layouts.admin')

@section('title', 'Shipping')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">Shipping Zones & Rates</h2>
    <a href="{{ route('admin.shipping.create') }}" class="bg-black text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 transition-colors">
        + Add Zone
    </a>
</div>

<div class="space-y-6">
    @forelse($zones as $zone)
        <div class="bg-white rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-bold">{{ $zone->name }}</h3>
                    <p class="text-sm text-gray-500">
                        {{ $zone->country }}
                        @if($zone->state) · {{ $zone->state }} @endif
                        @if($zone->zip_from) · {{ $zone->zip_from }} - {{ $zone->zip_to }} @endif
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-1 text-xs rounded-full {{ $zone->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $zone->is_active ? 'Active' : 'Inactive' }}
                    </span>
                    <a href="{{ route('admin.shipping.edit', $zone) }}" class="text-gray-600 hover:text-black text-sm">Edit</a>
                    <form action="{{ route('admin.shipping.destroy', $zone) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Delete</button>
                    </form>
                </div>
            </div>

            <!-- Rates -->
            <div class="border-t border-gray-100 pt-4">
                <h4 class="font-medium mb-3">Shipping Rates</h4>

                @if($zone->rates->count())
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 border-b">
                                <th class="pb-2 font-medium">Name</th>
                                <th class="pb-2 font-medium">Type</th>
                                <th class="pb-2 font-medium">Rate</th>
                                <th class="pb-2 font-medium">Est. Days</th>
                                <th class="pb-2 font-medium">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($zone->rates as $rate)
                                <tr class="border-b border-gray-50">
                                    <td class="py-2">{{ $rate->name }}</td>
                                    <td class="py-2 capitalize">{{ $rate->type }}</td>
                                    <td class="py-2">
                                        @if($rate->type === 'free')
                                            Free
                                        @else
                                            ${{ number_format($rate->rate, 2) }}
                                        @endif
                                    </td>
                                    <td class="py-2">{{ $rate->estimated_days_min }}-{{ $rate->estimated_days_max }} days</td>
                                    <td class="py-2">
                                        <form action="{{ route('admin.shipping.rate.destroy', $rate) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Delete this rate?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-700 text-xs">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500 text-sm">No rates configured for this zone.</p>
                @endif

                <!-- Add Rate Form -->
                <form action="{{ route('admin.shipping.rate.store') }}" method="POST" class="mt-4 p-4 bg-gray-50 rounded-lg">
                    @csrf
                    <input type="hidden" name="zone_id" value="{{ $zone->id }}">
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                        <input type="text" name="name" placeholder="Rate name" required class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-black">
                        <select name="type" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-black">
                            <option value="flat">Flat Rate</option>
                            <option value="free">Free</option>
                            <option value="weight">Weight Based</option>
                        </select>
                        <input type="number" name="rate" value="0" step="0.01" placeholder="Rate" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-black">
                        <input type="number" name="estimated_days_min" value="3" placeholder="Min days" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-black">
                        <button type="submit" class="bg-black text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800">Add</button>
                    </div>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl p-12 text-center text-gray-500">
            No shipping zones configured yet.
        </div>
    @endforelse
</div>
@endsection
