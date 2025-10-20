{{-- filepath: resources/views/components/input.blade.php --}}
@props(['label', 'name', 'type' => 'text', 'value' => '', 'required' => false])

<div style="margin-bottom: 10px;">
    <label>
        {{ $label }}
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" @if($required) required @endif>
    </label>
    @error($name)
        <div style="color: red;">{{ $message }}</div>
    @enderror
</div>