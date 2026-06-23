@extends('layouts.app')

@section('header')
Record Growth Measurement
@endsection

@section('content')
<div class="max-w-3xl mx-auto">
    @if($errors->any())
    <div class="mb-4 bg-red-50 border-l-4 border-red-400 text-red-700 p-4 rounded-md">
        <ul class="list-disc list-inside text-sm">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form method="POST" action="{{ route('growth-measurements.store') }}" id="measurementForm">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Child *</label>
                    <select name="child_id" id="childSelect" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Select Child</option>
                        @foreach($children as $c)
                            <option value="{{ $c->id }}" {{ ($child && $child->id == $c->id) || old('child_id') == $c->id ? 'selected' : '' }}>{{ $c->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Measurement Date *</label>
                    <input type="date" name="measurement_date" value="{{ old('measurement_date', date('Y-m-d')) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Weight (kg) <span class="text-xs text-gray-400">(read from scale only)</span></label>
                    <div class="flex space-x-2">
                        <input type="number" step="0.01" name="weight" id="weightInput" value="{{ old('weight') }}" readonly class="flex-1 rounded-md bg-gray-50 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 cursor-not-allowed" placeholder="Press Scale button to read weight">
                        <button type="button" id="refreshWeightBtn" class="px-3 py-2 bg-green-600 text-white text-sm rounded-md hover:bg-green-700 whitespace-nowrap flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            Scale
                        </button>
                    </div>
                    <div id="deviceWeightInfo" class="mt-2 text-sm text-gray-600 hidden"></div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Height / Length (cm)</label>
                    <input type="number" step="0.1" name="height" value="{{ old('height') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="e.g. 90.5">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Head Circumference (cm)</label>
                    <input type="number" step="0.1" name="head_circumference" value="{{ old('head_circumference') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">MUAC (cm)</label>
                    <input type="number" step="0.1" name="mid_upper_arm_circumference" value="{{ old('mid_upper_arm_circumference') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Temperature (°C)</label>
                    <input type="number" step="0.1" name="temperature" value="{{ old('temperature') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="e.g. 36.5">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Clinical Notes</label>
                    <textarea name="clinical_notes" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('clinical_notes') }}</textarea>
                </div>
            </div>
            <div class="flex justify-end border-t border-gray-200 pt-6">
                <a href="{{ route('growth-measurements.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-900 mr-3">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 font-medium">Save Measurement</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const childSelect = document.getElementById('childSelect');
    const weightInput = document.getElementById('weightInput');
    const refreshBtn = document.getElementById('refreshWeightBtn');
    const deviceWeightInfo = document.getElementById('deviceWeightInfo');

    /**
     * Fetch the latest device weight from the ESP8266 scale via the API.
     *
     * Note: The device is SHARED across all children, so we do NOT pass
     * child_id. We just get the overall latest reading from the device.
     */
    async function fetchLatestWeight() {
        try {
            const response = await fetch(`/api/device/latest-weight`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                if (response.status === 404) {
                    deviceWeightInfo.className = 'mt-2 text-sm text-gray-500';
                    deviceWeightInfo.textContent = 'No device measurement available. Place the child on the scale and press Refresh.';
                    deviceWeightInfo.classList.remove('hidden');
                    weightInput.value = '';
                    return;
                }
                deviceWeightInfo.className = 'mt-2 text-sm text-red-500';
                deviceWeightInfo.textContent = 'Failed to fetch device weight.';
                deviceWeightInfo.classList.remove('hidden');
                return;
            }

            const data = await response.json();

            // Auto-fill the weight input
            weightInput.value = data.weight.toFixed(2);

            // Show device info
            deviceWeightInfo.className = 'mt-2 text-sm text-green-700';
            deviceWeightInfo.innerHTML = `
                Latest device weight: ${data.weight.toFixed(2)} kg &mdash;
                Device: <strong>${data.serial_number}</strong> &mdash;
                Measured: ${data.measured_at}
            `;
            deviceWeightInfo.classList.remove('hidden');

        } catch (err) {
            deviceWeightInfo.className = 'mt-2 text-sm text-red-500';
            deviceWeightInfo.textContent = 'Error connecting to server.';
            deviceWeightInfo.classList.remove('hidden');
        }
    }

    /**
     * Called when the user clicks Refresh Weight.
     * The device is shared, so we don't need a child_id to fetch the weight.
     */
    function refreshWeight() {
        deviceWeightInfo.className = 'mt-2 text-sm text-gray-500';
        deviceWeightInfo.textContent = 'Fetching latest device weight...';
        deviceWeightInfo.classList.remove('hidden');

        fetchLatestWeight();
    }

    // Refresh weight on button click
    refreshBtn.addEventListener('click', refreshWeight);

    // Auto-fetch on page load if a child is pre-selected
    if (childSelect.value) {
        refreshWeight();
    }
});
</script>
@endsection