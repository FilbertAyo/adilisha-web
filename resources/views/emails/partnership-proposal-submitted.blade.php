<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Partnership Proposal</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2 style="color: #22577A;">New Partnership Proposal Received</h2>

    <p>A new proposal has been submitted from the website.</p>

    <h3 style="margin-bottom: 4px;">Contact Information</h3>
    <p style="margin-top: 0;">
        <strong>Name:</strong> {{ $proposal->full_name }}<br>
        <strong>Email:</strong> {{ $proposal->email }}<br>
        <strong>Phone:</strong> {{ $proposal->phone }}<br>
        <strong>Preferred Contact:</strong> {{ $proposal->preferred_contact_method }}
    </p>

    <h3 style="margin-bottom: 4px;">Organization</h3>
    <p style="margin-top: 0;">
        <strong>Name:</strong> {{ $proposal->organization_name }}<br>
        <strong>Type:</strong> {{ $proposal->organization_type }}<br>
        <strong>Position:</strong> {{ $proposal->position_title }}<br>
        <strong>Website:</strong> {{ $proposal->organization_website ?: 'N/A' }}
    </p>

    <h3 style="margin-bottom: 4px;">Partnership Details</h3>
    <p style="margin-top: 0;">
        <strong>Area:</strong> {{ $proposal->partnership_area }}<br>
        <strong>Duration:</strong> {{ $proposal->partnership_duration }}<br>
        <strong>Target Area:</strong> {{ $proposal->target_geographic_area ?: 'N/A' }}<br>
        <strong>Estimated Budget:</strong> {{ $proposal->estimated_budget_value ?: 'N/A' }}
    </p>

    <h3 style="margin-bottom: 4px;">Proposal Message</h3>
    <div style="white-space: pre-wrap; background: #f5f5f5; padding: 12px; border-radius: 6px;">{{ $proposal->proposal_message }}</div>

    @if($proposal->additional_comments)
        <h3 style="margin-bottom: 4px;">Additional Comments</h3>
        <div style="white-space: pre-wrap; background: #f5f5f5; padding: 12px; border-radius: 6px;">{{ $proposal->additional_comments }}</div>
    @endif

    <p style="margin-top: 20px;">
        <strong>Admin:</strong> Review this in the dashboard under Partnership Proposals.
    </p>
</body>
</html>
