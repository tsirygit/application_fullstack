<x-mail::message>
# Introduction

verify your Email Please to reset your password

<x-mail::button :url="$url">
 Verification Email
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
