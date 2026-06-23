<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    📊 Measurement History: <span id="childNameDisplay" class="text-indigo-600">{{ $child->full_name }}</span>
                    <span class="text-sm font-normal text-gray-500 ml-2">ID: {{ $child->unique_id }}</span>
                </h2>
            </div>
            <div class="flex space-x-2">
                @if(Auth::user()->isHealthcareWorker())
                <a href="{{ route('growth-measurements.create', ['child_id' => $child->id]) }}" class="inline-flex items-center px-3 py-2 bg-green-600 text-white text-sm rounded-md hover:bg-green-700">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Record Measurement
                </a>
                @endif
                <a href="{{ route('children.show', $child) }}" class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-600 text-sm rounded-md hover:bg-gray-200">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to Profile
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm">{{ session('success') }}</div>
            @endif

            <!-- Child Info Summary -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-2xl shadow-sm p-5 border border-gray-100">
                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-1">Current Age</p>
                    <p class="text-xl font-bold text-gray-900">{{ $child->age_string }}</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm p-5 border border-gray-100">
                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-1">Sex</p>
                    <p class="text-xl font-bold text-gray-900 capitalize">{{ $child->sex }}</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm p-5 border border-gray-100">
                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-1">Date of Birth</p>
                    <p class="text-xl font-bold text-gray-900">{{ $child->date_of_birth->format('d/m/Y') }}</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm p-5 border border-gray-100">
                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-1">Total Measurements</p>
                    <p class="text-xl font-bold text-gray-900" id="totalCount">0</p>
                </div>
            </div>

            <!-- Latest Weight Display -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6" id="latestMeasurementCard">
                <div class="px-6 py-4 bg-gradient-to-r from-indigo-500 to-purple-600">
                    <h3 class="font-semibold text-white">Latest Weight</h3>
                </div>
                <div class="p-6" id="latestWeightContent">
                    <div class="text-center py-4">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-100 mb-3">
                            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                        </div>
                        <p class="text-3xl font-bold text-gray-900" id="latestWeight">--</p>
                        <p class="text-sm text-gray-500 mt-1" id="latestWeightDate">Loading...</p>
                        <div class="mt-3 flex justify-center space-x-4 text-sm">
                            <span id="latestHeight" class="text-gray-600">Height: --</span>
                            <span id="latestMUAC" class="text-gray-600">MUAC: --</span>
                            <span id="latestBMI" class="text-gray-600">BMI: --</span>
                        </div>
                        <div class="mt-2">
                            <span id="latestSource" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">--</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Measurement History Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="font-semibold text-gray-900">Measurement History</h3>
                    <div class="flex space-x-2">
                        <select id="filterType" class="text-sm rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="all">All Types</option>
                            <option value="weight">Weight</option>
                            <option value="height">Height</option>
                            <option value="muac">MUAC</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" id="measurementsTable">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Weight</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Height</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">MUAC</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">BMI</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nutrition Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Source</th>
                            </tr>
                        </thead>
                        <tbody id="measurementsBody" class="divide-y divide-gray-200">
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                    <svg class="mx-auto h-8 w-8 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Loading measurements...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const childId = {{ $child->id }};
        const measurementsBody = document.getElementById('measurementsBody');
        const filterType = document.getElementById('filterType');

        async function loadMeasurements() {
            try {
                const response = await fetch(`/api/children/${childId}/measurements`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                
                if (!response.ok) {
                    measurementsBody.innerHTML = `
                        <tr><td colspan="7" class="px-4 py-8 text-center text-red-500">
                            <p class="font-medium">Failed to load measurements</p>
                            <p class="text-sm text-red-400 mt-1">${data.message || 'Please try again later.'}</p>
                        </td></tr>`;
                    return;
                }

                // Update child info
                document.getElementById('totalCount').textContent = data.total_count;

                // Update latest measurement
                if (data.latest_measurement) {
                    const lm = data.latest_measurement;
                    document.getElementById('latestWeight').textContent = lm.weight_kg || '--';
                    document.getElementById('latestWeightDate').textContent = 'Measured on ' + (lm.measurement_date || 'Unknown date');
                    document.getElementById('latestHeight').textContent = 'Height: ' + (lm.height_cm || '--');
                    document.getElementById('latestMUAC').textContent = 'MUAC: ' + (lm.muac_cm || '--');
                    document.getElementById('latestBMI').textContent = 'BMI: ' + (lm.bmi || '--');
                    document.getElementById('latestSource').textContent = lm.is_from_device ? '📡 Device' : '👤 Manual';
                    document.getElementById('latestSource').className = lm.is_from_device 
                        ? 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800' 
                        : 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800';
                } else {
                    document.getElementById('latestWeight').textContent = 'No measurements yet';
                    document.getElementById('latestWeightDate').textContent = '';
                    document.getElementById('latestHeight').textContent = '';
                    document.getElementById('latestMUAC').textContent = '';
                    document.getElementById('latestBMI').textContent = '';
                    document.getElementById('latestSource').textContent = '';
                }

                // Render measurement history
                const filterVal = filterType.value;
                const filtered = filterVal === 'all' 
                    ? data.measurements 
                    : data.measurements.filter(m => {
                        if (filterVal === 'weight') return m.weight !== null;
                        if (filterVal === 'height') return m.height !== null;
                        if (filterVal === 'muac') return m.mid_upper_arm_circumference !== null;
                        return true;
                    });

                if (filtered.length === 0) {
                    measurementsBody.innerHTML = `
                        <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            <svg class="mx-auto h-8 w-8 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                            <p class="font-medium">No measurements found</p>
                            <p class="text-sm text-gray-400 mt-1">No ${filterVal} measurements recorded yet.</p>
                        </td></tr>`;
                    return;
                }

                measurementsBody.innerHTML = filtered.map(m => `
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900 whitespace-nowrap">${m.measurement_date || 'N/A'}</td>
                        <td class="px-4 py-3 text-sm font-semibold text-gray-900">${m.weight_kg || '-'}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">${m.height_cm || '-'}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">${m.muac_cm || '-'}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">${m.bmi || '-'}</td>
                        <td class="px-4 py-3">
                            ${m.nutritional_status ? 
                                `<span class="px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    ${m.nutritional_status.includes('severe') ? 'bg-red-100 text-red-800' : 
                                      m.nutritional_status.includes('moderate') ? 'bg-yellow-100 text-yellow-800' :
                                      m.nutritional_status.includes('overweight') || m.nutritional_status.includes('obese') ? 'bg-orange-100 text-orange-800' :
                                      'bg-green-100 text-green-800'}">${m.nutritional_status}</span>` 
                            : '<span class="text-gray-400 text-xs">N/A</span>'}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                ${m.is_from_device ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'}">
                                ${m.is_from_device ? '📡 Device' : '👤 Manual'}
                            </span>
                        </td>
                    </tr>
                `).join('');
            } catch (error) {
                measurementsBody.innerHTML = `
                    <tr><td colspan="7" class="px-4 py-8 text-center text-red-500">
                        <p class="font-medium">Network error</p>
                        <p class="text-sm text-red-400 mt-1">Could not connect to server. Please try again.</p>
                    </td></tr>`;
                console.error('Error loading measurements:', error);
            }
        }

        // Load on init
        loadMeasurements();

        // Reload on filter change
        filterType.addEventListener('change', loadMeasurements);

        // Auto-refresh every 10 seconds for live data
        setInterval(loadMeasurements, 10000);
    });
    </script>
</x-app-layout>