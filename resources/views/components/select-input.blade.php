<!-- resources/views/components/select-input.blade.php -->
@props([
'disabled' => false,
'options' => [], // Opsional untuk data options, bisa array atau koleksi
'placeholder' => 'Pilih opsi', // Teks placeholder
'value' => null // Nilai yang akan dipilih (default: null)
])

<select
  {{ $attributes->merge(['class' => 'bg-gray-50 border ' . ($errors->has($attributes->get('name')) ? 'border-red-600' : 'border-gray-300') . ' text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500']) }}
  @disabled($disabled)>
  @if($placeholder)
  <option value="">{{ $placeholder }}</option>
  @endif

  @foreach ($options as $key => $option)
  <option value="{{ $key }}" {{ (string)$key === (string)$value ? 'selected' : '' }}>
    {{ $option }}
  </option>
  @endforeachselectect>