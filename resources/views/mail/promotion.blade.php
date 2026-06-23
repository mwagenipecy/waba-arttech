<x-mail::message>
# {{ $promotion->title }}

Hello {{ $recipientName }},

{!! nl2br(e($promotion->message)) !!}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
