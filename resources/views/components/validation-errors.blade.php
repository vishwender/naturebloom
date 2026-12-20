@props(['bag' => 'default'])

@if($errors->getBag($bag)->any())
    <div {{ $attributes->class('validation-alert') }} role="alert">
        <i data-lucide="triangle-alert" aria-hidden="true"></i>
        <div>
            <strong>Please check the following</strong>
            <ul>
                @foreach($errors->getBag($bag)->messages() as $field => $messages)
                    <li id="{{ $bag }}-error-{{ $field }}" data-error-field="{{ $field }}">{{ implode(' ', array_unique($messages)) }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
