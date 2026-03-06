@extends('layouts.admin')

@section('title', 'Edit Sensor')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-xl font-semibold text-gray-800 mb-4">Edit Sensor</h2>

    <form action="{{ route('admin.sensors.update', $sensor->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6">

            {{-- Nama Sensor --}}
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Sensor</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $sensor->nama) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-600">
                @error('nama')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tipe Sensor --}}
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Tipe Sensor</label>
                <select id="type" name="type"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-600">
                    <option value="pH" {{ old('type', $sensor->type) == 'pH' ? 'selected' : '' }}>pH</option>
                    <option value="turbidity" {{ old('type', $sensor->type) == 'turbidity' ? 'selected' : '' }}>Turbidity</option>
                    <option value="temperature" {{ old('type', $sensor->type) == 'temperature' ? 'selected' : '' }}>Temperature</option>
                    <option value="ketinggian" {{ old('type', $sensor->type) == 'ketinggian' ? 'selected' : '' }}>Ketinggian</option>
                </select>
                @error('type')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pilih Bak --}}
            <div>
                <label for="bak" class="block text-sm font-medium text-gray-700 mb-1">Pilih Bak</label>
                <select id="bak" name="bak"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-600">
                    <option value="1" {{ old('bak', $sensor->bak) == '1' ? 'selected' : '' }}>Bak 1</option>
                    <option value="4" {{ old('bak', $sensor->bak) == '4' ? 'selected' : '' }}>Bak 4</option>
                </select>
                @error('bak')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Parameter Sensor --}}
            <div id="parameters-container">
                <label class="block text-sm font-medium text-gray-700 mb-1">Parameter Sensor</label>

                @foreach($sensor->parameters as $i => $parameter)
                    <div class="parameter-group mb-4 p-4 border border-gray-200 rounded-md relative">
                        <button type="button" class="remove-parameter absolute top-2 right-2 text-red-500 hover:text-red-700">
                            <i class="fas fa-times"></i>
                        </button>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Parameter</label>
                                <input type="text" name="existing_parameters[{{ $parameter->id }}][nama]" 
                                    value="{{ old('existing_parameters.'.$parameter->id.'.nama', $parameter->parameter_nama) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-600">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                                <input type="text" name="existing_parameters[{{ $parameter->id }}][unit]" 
                                    value="{{ old('existing_parameters.'.$parameter->id.'.unit', $parameter->unit) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-600">
                            </div>
                        </div>
                    </div>
                @endforeach

                <button type="button" id="add-parameter"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded-md text-sm">
                    <i class="fas fa-plus mr-1"></i> Tambah Parameter
                </button>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-md hover:bg-teal-700">
                <i class="fas fa-save mr-2"></i> Simpan
            </button>
            <a href="{{ route('admin.sensors.index') }}"
                class="ml-2 px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">
                <i class="fas fa-times mr-2"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let parameterCount = {{ count($sensor->parameters) }};

    $('#add-parameter').click(function() {
        const newParameter = `
        <div class="parameter-group mb-4 p-4 border border-gray-200 rounded-md relative">
            <button type="button" class="remove-parameter absolute top-2 right-2 text-red-500 hover:text-red-700">
                <i class="fas fa-times"></i>
            </button>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Parameter</label>
                    <input type="text" name="parameters[${parameterCount}][nama]" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                    <input type="text" name="parameters[${parameterCount}][unit]" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-600">
                </div>
            </div>
        </div>`;
        $('#parameters-container .parameter-group:last').after(newParameter);
        parameterCount++;
    });

    $(document).on('click', '.remove-parameter', function() {
        if ($('.parameter-group').length > 1) {
            $(this).closest('.parameter-group').remove();
        } else {
            alert('Sensor harus memiliki minimal satu parameter');
        }
    });
});
</script>
@endpush
