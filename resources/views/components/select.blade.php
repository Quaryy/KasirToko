@props(['name', 'value' => '', 'options' => []])

@php
    $val = old($name, $value);
@endphp

<select name="{{ $name }}" class="form-control @error($name) is-invalid @enderror">
    @foreach ($options as $option)
        @php
            // Support both ['value', 'label'] and ['key' => 'label'] formats
            $optionValue = is_array($option) ? $option[0] : (is_string($option) ? $option : key($options));
            $optionLabel = is_array($option) ? $option[1] : (is_string($option) ? $option : $option);
        @endphp
        <option value="{{ $optionValue }}" {{ $val == $optionValue ? 'selected' : '' }}>
            {{ $optionLabel }}
        </option>
    @endforeach
</select>

@error($name)
    <div class="invalid-feedback">
        {{ $message }}
    </div>
@enderror
