<p>Dear {{ $user->name }},</p>
<p>This is a warning that you have violated the following Terms of Service on ems.com:</p>
<ul>
    @foreach ($violatedTerms as $term)
        <li>{{ $term }}</li>
    @endforeach
</ul>
<p>Please review our <a href="{{ route('terms') }}">Terms of Service</a> and <a href="{{ route('privacy') }}">Privacy
        Policy</a> to avoid further violations.</p>
<p>Thank you,<br>ems.com Team</p>
