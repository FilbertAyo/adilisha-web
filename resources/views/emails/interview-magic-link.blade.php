<h2>Online Interview Invitation</h2>

<p>Hello {{ $invite->candidate_name }},</p>

<p>You have been invited to complete an online interview.</p>

<p>
    <strong>Access link:</strong><br>
    <a href="{{ $magicLink }}">{{ $magicLink }}</a>
</p>

<p>This link expires at: <strong>{{ $invite->expires_at?->format('M d, Y h:i A') }}</strong>.</p>

<p>If you cannot click the link, copy and paste it into your browser.</p>

