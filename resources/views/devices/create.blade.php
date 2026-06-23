<x-app-layout>
    <x-slot name="header">Add New Device</x-slot>
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <form method="POST" action="{{ route('devices.store') }}">
                @csrf

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="text-sm font-semibold text-red-700">Unable to save device:</p>
                                <ul class="mt-1 list-disc list-inside text-sm text-red-600">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Device Name *</label>
                        <input type="text" name="device_name" value="{{ old('device_name') }}" required
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('device_name') border-red-400 @enderror">
                        @error('device_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Serial Number *</label>
                        <input type="text" name="serial_number" value="{{ old('serial_number') }}" required
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('serial_number') border-red-400 @enderror">
                        @error('serial_number') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Device Type</label>
                        <select name="device_type"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('device_type') border-red-400 @enderror">
                            <option value="weight_scale" {{ old('device_type') == 'weight_scale' ? 'selected' : '' }}>Digital Weight Scale</option>
                            <option value="height_rod" {{ old('device_type') == 'height_rod' ? 'selected' : '' }}>Height Rod</option>
                            <option value="infantometer" {{ old('device_type') == 'infantometer' ? 'selected' : '' }}>Infantometer</option>
                            <option value="muac_tape" {{ old('device_type') == 'muac_tape' ? 'selected' : '' }}>MUAC Tape</option>
                            <option value="multi_function" {{ old('device_type') == 'multi_function' ? 'selected' : '' }}>Multi-Function Device</option>
                        </select>
                        @error('device_type') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Manufacturer</label>
                        <input type="text" name="manufacturer" value="{{ old('manufacturer') }}"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Model</label>
                        <input type="text" name="model" value="{{ old('model') }}"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Connection Type</label>
                            <select name="connection_type"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="serial" {{ old('connection_type') == 'serial' ? 'selected' : '' }}>Serial (COM/USB)</option>
                                <option value="bluetooth" {{ old('connection_type') == 'bluetooth' ? 'selected' : '' }}>Bluetooth</option>
                                <option value="wifi" {{ old('connection_type') == 'wifi' ? 'selected' : '' }}>WiFi</option>
                                <option value="usb" {{ old('connection_type') == 'usb' ? 'selected' : '' }}>USB</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">COM Port</label>
                            <input type="text" name="com_port" value="{{ old('com_port') }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="e.g. COM3">
                        </div>
                    </div>
                    <div class="grid grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Baud Rate</label>
                            <select name="baud_rate"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="9600" {{ old('baud_rate') == '9600' ? 'selected' : '' }}>9600</option>
                                <option value="19200" {{ old('baud_rate') == '19200' ? 'selected' : '' }}>19200</option>
                                <option value="38400" {{ old('baud_rate') == '38400' ? 'selected' : '' }}>38400</option>
                                <option value="57600" {{ old('baud_rate') == '57600' ? 'selected' : '' }}>57600</option>
                                <option value="115200" {{ old('baud_rate') == '115200' ? 'selected' : '' }}>115200</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Data Bits</label>
                            <select name="data_bits"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="7" {{ old('data_bits') == '7' ? 'selected' : '' }}>7</option>
                                <option value="8" {{ old('data_bits') == '8' ? 'selected' : '' }}>8</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Parity</label>
                            <select name="parity"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="none" {{ old('parity') == 'none' ? 'selected' : '' }}>None</option>
                                <option value="even" {{ old('parity') == 'even' ? 'selected' : '' }}>Even</option>
                                <option value="odd" {{ old('parity') == 'odd' ? 'selected' : '' }}>Odd</option>
                                <option value="mark" {{ old('parity') == 'mark' ? 'selected' : '' }}>Mark</option>
                                <option value="space" {{ old('parity') == 'space' ? 'selected' : '' }}>Space</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Stop Bits</label>
                            <select name="stop_bits"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="1" {{ old('stop_bits') == '1' ? 'selected' : '' }}>1</option>
                                <option value="2" {{ old('stop_bits') == '2' ? 'selected' : '' }}>2</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Calibration Data (JSON)</label>
                        <textarea name="calibration_data" rows="3"
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('calibration_data') border-red-400 @enderror"
                                  placeholder='{"offset": 0, "factor": 1.0}'>{{ old('calibration_data') }}</textarea>
                        @error('calibration_data') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Data Format</label>
                        <input type="text" name="data_format" value="{{ old('data_format') }}"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="e.g. weight_in_kg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Notes</label>
                        <textarea name="notes" rows="2"
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                    </div>
                    <div class="flex justify-end border-t border-gray-200 pt-4">
                        <a href="{{ route('devices.index') }}" class="px-4 py-2 text-gray-600 mr-3">Cancel</a>
                        <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Add Device</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>