@php
    $type = $fieldConfig['type'] ?? 'text';
    $label = $fieldConfig['label'] ?? ucfirst(str_replace('_', ' ', $fieldName));
    $placeholder = $fieldConfig['placeholder'] ?? $label;
    $required = $fieldConfig['required'] ?? false;
    $options = $fieldConfig['options'] ?? [];
@endphp

<div class="form-group mb-4">
    <label for="{{ $fieldName }}" class="form-label fw-semibold text-dark">
        {{ $label }} @if($required) <span class="text-danger">*</span> @endif
    </label>

    @switch($type)
        @case('text')
        @case('email')
        @case('password')
        @case('number')
        @case('date')
        @case('datetime-local')
            <input type="{{ $type }}" class="form-control @error($fieldName) is-invalid @enderror"
                   id="{{ $fieldName }}" name="{{ $fieldName }}" value="{{ $oldValue }}"
                   placeholder="{{ $placeholder }}" @if($required) required @endif>
            @break

        @case('textarea')
            <textarea class="form-control @error($fieldName) is-invalid @enderror"
                      id="{{ $fieldName }}" name="{{ $fieldName }}" rows="3"
                      placeholder="{{ $placeholder }}" @if($required) required @endif>{{ $oldValue }}</textarea>
            @break

        @case('select')
            <select class="form-control @error($fieldName) is-invalid @enderror"
                    id="{{ $fieldName }}" name="{{ $fieldName }}" @if($required) required @endif>
                <option value="">{{ $fieldConfig['empty_option'] ?? 'Select ' . strtolower($label) }}</option>
                @if(isset($selectOptions[$fieldName]))
                    @foreach($selectOptions[$fieldName] as $value => $text)
                        <option value="{{ $value }}" {{ $oldValue == $value ? 'selected' : '' }}>{{ $text }}</option>
                    @endforeach
                @elseif(!empty($options))
                    @foreach($options as $value => $text)
                        <option value="{{ $value }}" {{ $oldValue == $value ? 'selected' : '' }}>{{ $text }}</option>
                    @endforeach
                @endif
            </select>
            @break

        @case('file')
            <input type="file" class="form-control @error($fieldName) is-invalid @enderror"
                   id="{{ $fieldName }}" name="{{ $fieldName }}" @if($required) required @endif>
            @if($oldValue && $type === 'file')
                <small class="text-muted">Leave blank to keep current file</small>
            @endif
            @break

        @case('checkbox')
            <div class="form-check">
                <input class="form-check-input @error($fieldName) is-invalid @enderror" type="checkbox"
                       id="{{ $fieldName }}" name="{{ $fieldName }}" value="1" {{ $oldValue ? 'checked' : '' }}>
                <label class="form-check-label" for="{{ $fieldName }}">
                    {{ $label }}
                </label>
            </div>
            @break

        @case('radio')
            @if(isset($selectOptions[$fieldName]))
                @foreach($selectOptions[$fieldName] as $value => $text)
                    <div class="form-check">
                        <input class="form-check-input @error($fieldName) is-invalid @enderror" type="radio"
                               id="{{ $fieldName }}_{{ $value }}" name="{{ $fieldName }}" value="{{ $value }}" {{ $oldValue == $value ? 'checked' : '' }} @if($required) required @endif>
                        <label class="form-check-label" for="{{ $fieldName }}_{{ $value }}">
                            {{ $text }}
                        </label>
                    </div>
                @endforeach
            @elseif(!empty($options))
                @foreach($options as $value => $text)
                    <div class="form-check">
                        <input class="form-check-input @error($fieldName) is-invalid @enderror" type="radio"
                               id="{{ $fieldName }}_{{ $value }}" name="{{ $fieldName }}" value="{{ $value }}" {{ $oldValue == $value ? 'checked' : '' }} @if($required) required @endif>
                        <label class="form-check-label" for="{{ $fieldName }}_{{ $value }}">
                            {{ $text }}
                        </label>
                    </div>
                @endforeach
            @endif
            @break

        @case('multiple-select')
            <select class="form-control @error($fieldName) is-invalid @enderror"
                    id="{{ $fieldName }}" name="{{ $fieldName }}[]" multiple @if($required) required @endif>
                @if(isset($selectOptions[$fieldName]))
                    @foreach($selectOptions[$fieldName] as $value => $text)
                        <option value="{{ $value }}" {{ in_array($value, (array)$oldValue) ? 'selected' : '' }}>{{ $text }}</option>
                    @endforeach
                @elseif(!empty($options))
                    @foreach($options as $value => $text)
                        <option value="{{ $value }}" {{ in_array($value, (array)$oldValue) ? 'selected' : '' }}>{{ $text }}</option>
                    @endforeach
                @endif
            </select>
            @break

        @case('enum')
            @php
                $enumClass = $fieldConfig['enum'] ?? null;
                $enumOptions = [];
                if ($enumClass && class_exists($enumClass)) {
                    foreach ($enumClass::cases() as $case) {
                        $enumOptions[$case->value] = $case->name;
                    }
                }
            @endphp
            <select class="form-control @error($fieldName) is-invalid @enderror"
                    id="{{ $fieldName }}" name="{{ $fieldName }}" @if($required) required @endif>
                <option value="">{{ $fieldConfig['empty_option'] ?? 'Select ' . strtolower($label) }}</option>
                @foreach($enumOptions as $value => $text)
                    <option value="{{ $value }}" {{ $oldValue == $value ? 'selected' : '' }}>{{ $text }}</option>
                @endforeach
            </select>
            @break
            <input type="text" class="form-control @error($fieldName) is-invalid @enderror"
                   id="{{ $fieldName }}" name="{{ $fieldName }}" value="{{ $oldValue }}"
                   placeholder="{{ $placeholder }}" @if($required) required @endif>
    @endswitch

    @error($fieldName)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if(isset($fieldConfig['help']))
        <small class="form-text text-muted">{{ $fieldConfig['help'] }}</small>
    @endif
</div>