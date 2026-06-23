@props(['en', 'sw', 'required' => false])

<label class="block mb-1.5">
    <span class="text-sm font-medium text-gray-800">
        {{ $en }}@if($required)<span class="text-waba-orange">*</span>@endif
    </span>
    <span class="block text-xs text-gray-500 italic leading-tight">{{ $sw }}</span>
</label>
