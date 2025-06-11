<p>Dear {{ $user->name }},</p>
<p>Your account has been permanently suspended due to repeated violation(s) of the following Terms of Service on
    ems.com:</p>
<ul>
    @foreach ($violatedTerms as $term)
        <li>{{ $term }}</li>
    @endforeach
</ul>
<p>If you believe this is a mistake, please contact support.</p>
<p>Thank you,<br>ems.com Team</p>
