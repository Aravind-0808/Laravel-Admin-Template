@php
    $type = $fieldConfig['type'] ?? 'text';
    $label = $fieldConfig['label'] ?? ucfirst(str_replace('_', ' ', $fieldName));
@endphp

<div class="form-group mb-4">
    <label class="form-label fw-semibold text-dark">{{ $label }}</label>

    @switch($type)
        @case('text')
        @case('email')
        @case('number')
        @case('date')
        @case('datetime-local')
            <input type="text" class="form-control bg-light" value="{{ $value }}" readonly>
            @break

        @case('password')
            <input type="text" class="form-control bg-light" value="••••••••" readonly>
            @break

        @case('textarea')
            <textarea class="form-control bg-light" rows="3" readonly>{{ $value }}</textarea>
            @break

        @case('select')
            @php
                $displayValue = $value;
                if(isset($selectOptions[$fieldName]) && isset($selectOptions[$fieldName][$value])) {
                    $displayValue = $selectOptions[$fieldName][$value];
                } elseif(isset($fieldConfig['options']) && isset($fieldConfig['options'][$value])) {
                    $displayValue = $fieldConfig['options'][$value];
                }
            @endphp
            <input type="text" class="form-control bg-light" value="{{ $displayValue }}" readonly>
            @break

        @case('file')
            @if(!empty($value))
                <img src="{{ asset($value) }}" alt="{{ $label }}" style="max-width:60px;max-height:40px;">
            @else
                <input type="text" class="form-control bg-light" value="No file uploaded" readonly>
            @endif
            @break

        @case('checkbox')
            <input type="text" class="form-control bg-light" value="{{ $value ? 'Yes' : 'No' }}" readonly>
            @break

        @case('radio')
            @php
                $displayValue = $value;
                if(isset($selectOptions[$fieldName]) && isset($selectOptions[$fieldName][$value])) {
                    $displayValue = $selectOptions[$fieldName][$value];
                } elseif(isset($fieldConfig['options']) && isset($fieldConfig['options'][$value])) {
                    $displayValue = $fieldConfig['options'][$value];
                }
            @endphp
            <input type="text" class="form-control bg-light" value="{{ $displayValue }}" readonly>
            @break

        @case('multiple-select')
            @php
                $displayValues = [];
                if (is_array($value)) {
                    foreach ($value as $val) {
                        if(isset($selectOptions[$fieldName]) && isset($selectOptions[$fieldName][$val])) {
                            $displayValues[] = $selectOptions[$fieldName][$val];
                        } elseif(isset($fieldConfig['options']) && isset($fieldConfig['options'][$val])) {
                            $displayValues[] = $fieldConfig['options'][$val];
                        } else {
                            $displayValues[] = $val;
                        }
                    }
                }
                $displayValue = implode(', ', $displayValues);
            @endphp
            <input type="text" class="form-control bg-light" value="{{ $displayValue }}" readonly>
            @break

        @case('enum')
            @php
                $enumClass = $fieldConfig['enum'] ?? null;
                $displayValue = $value;
                if ($enumClass && class_exists($enumClass)) {
                    foreach ($enumClass::cases() as $case) {
                        if ($case->value == $value) {
                            $displayValue = $case->name;
                            break;
                        }
                    }
                }
            @endphp
            <input type="text" class="form-control bg-light" value="{{ $displayValue }}" readonly>
            @break

        @default
            <input type="text" class="form-control bg-light" value="{{ $value }}" readonly>
    @endswitch
</div>