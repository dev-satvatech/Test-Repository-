@props(['name', 'label', 'type' => 'text', 'required' => false, 'options' => null, 'placeholder' => '', 'autocomplete' => null, 'hint' => null])
@php
    $id = 'field-'.$name;
    $hasError = $errors->has($name);
    $describedBy = trim(($hint ? $id.'-hint ' : '').$id.'-error');
@endphp
<div {{ $attributes->merge(['class' => 'field'.($hasError ? ' has-error' : '')]) }} data-field="{{ $name }}">
    <label class="field__label" for="{{ $id }}">
        {{ $label }} @if ($required)<span class="field__req" aria-hidden="true">*</span>@else<span class="field__optional">(optional)</span>@endif
    </label>

    @if ($type === 'textarea')
        <textarea class="field__control" id="{{ $id }}" name="{{ $name }}" rows="5" placeholder="{{ $placeholder }}"
                  @if ($required) required @endif aria-describedby="{{ $describedBy }}" @if ($hasError) aria-invalid="true" @endif
                  maxlength="5000">{{ old($name) }}</textarea>
    @elseif ($type === 'select')
        <div class="field__select">
            <select class="field__control" id="{{ $id }}" name="{{ $name }}" @if ($required) required @endif
                    aria-describedby="{{ $describedBy }}" @if ($hasError) aria-invalid="true" @endif>
                <option value="" disabled @selected(! old($name))>{{ $placeholder }}</option>
                @foreach ($options as $value => $optionLabel)
                    <option value="{{ $value }}" @selected(old($name) === $value)>{{ $optionLabel }}</option>
                @endforeach
            </select>
            <x-icon name="chevron-down" :size="18" class="field__chevron" />
        </div>
    @else
        <input class="field__control" type="{{ $type }}" id="{{ $id }}" name="{{ $name }}" value="{{ old($name) }}"
               placeholder="{{ $placeholder }}" @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
               @if ($required) required @endif aria-describedby="{{ $describedBy }}" @if ($hasError) aria-invalid="true" @endif>
    @endif

    @if ($hint)
        <p class="field__hint" id="{{ $id }}-hint">{{ $hint }}</p>
    @endif
    <p class="field__error" id="{{ $id }}-error" data-error-for="{{ $name }}" aria-live="polite">@error($name){{ $message }}@enderror</p>
</div>
