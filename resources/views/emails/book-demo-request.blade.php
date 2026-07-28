<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Book a Demo Request</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f4f4f7;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .wrapper {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .header {
            background: linear-gradient(135deg, #2e2e80 0%, #1f1f59 100%);
            padding: 32px 40px;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            font-size: 22px;
            font-weight: 700;
            margin: 0 0 6px 0;
            letter-spacing: -0.3px;
        }
        .header p {
            color: rgba(255,255,255,0.75);
            font-size: 14px;
            margin: 0;
        }
        .badge {
            display: inline-block;
            background: rgba(76, 175, 80, 0.25);
            color: #4caf50;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 12px;
        }
        .body {
            padding: 36px 40px;
        }
        .intro {
            font-size: 15px;
            color: #555;
            margin: 0 0 28px 0;
            line-height: 1.6;
        }
        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: #2e2e80;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }
        .field-group {
            border: 1px solid #e8eaf0;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 24px;
        }
        .field {
            display: flex;
            border-bottom: 1px solid #e8eaf0;
        }
        .field:last-child {
            border-bottom: none;
        }
        .field-label {
            background: #f8f9fc;
            color: #6b7280;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 14px 16px;
            width: 140px;
            min-width: 140px;
            border-right: 1px solid #e8eaf0;
            display: flex;
            align-items: flex-start;
        }
        .field-value {
            padding: 14px 16px;
            font-size: 14px;
            color: #1f2937;
            line-height: 1.6;
            word-break: break-word;
            flex: 1;
        }
        .message-block {
            background: #f8f9fc;
            border: 1px solid #e8eaf0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 28px;
        }
        .message-block .block-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #6b7280;
            margin-bottom: 10px;
        }
        .message-block p {
            font-size: 15px;
            color: #1f2937;
            line-height: 1.7;
            margin: 0;
            white-space: pre-wrap;
        }
        .meta {
            border-top: 1px solid #e8eaf0;
            padding-top: 20px;
        }
        .meta p {
            font-size: 12px;
            color: #9ca3af;
            margin: 0 0 4px 0;
        }
        .footer {
            background: #f8f9fc;
            border-top: 1px solid #e8eaf0;
            padding: 20px 40px;
            text-align: center;
        }
        .footer p {
            font-size: 12px;
            color: #9ca3af;
            margin: 0;
            line-height: 1.6;
        }
        a {
            color: #2e2e80;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Header -->
        <div class="header">
            <div class="badge">New Demo Request</div>
            <h1>Schedule Your Demo Lead</h1>
            <p>A new prospect has requested a product demo on LedgerGenie.</p>
        </div>

        <!-- Body -->
        <div class="body">
            <p class="intro">
                Hi Admin, a new demo request was submitted. Below are the details:
            </p>

            <div class="section-title">Schedule & Plan Details</div>
            <div class="field-group">
                <div class="field">
                    <div class="field-label">Region / Country</div>
                    <div class="field-value">{{ $bookDemoRequest->region }}</div>
                </div>
                <div class="field">
                    <div class="field-label">User Type</div>
                    <div class="field-value"><strong>{{ $bookDemoRequest->user_type }}</strong></div>
                </div>
                <div class="field">
                    <div class="field-label">Selected Plan</div>
                    <div class="field-value">{{ $bookDemoRequest->plan }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Preferred Date</div>
                    <div class="field-value">{{ $bookDemoRequest->preferred_date ? $bookDemoRequest->preferred_date->format('d-M-Y') : 'N/A' }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Preferred Time</div>
                    <div class="field-value"><strong>{{ $bookDemoRequest->preferred_time }}</strong></div>
                </div>
            </div>

            <div class="section-title">Contact Details</div>
            <div class="field-group">
                <div class="field">
                    <div class="field-label">Full Name</div>
                    <div class="field-value">{{ $bookDemoRequest->name }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Email Address</div>
                    <div class="field-value">
                        <a href="mailto:{{ $bookDemoRequest->email }}">{{ $bookDemoRequest->email }}</a>
                    </div>
                </div>
                @if($bookDemoRequest->company)
                <div class="field">
                    <div class="field-label">Company</div>
                    <div class="field-value">{{ $bookDemoRequest->company }}</div>
                </div>
                @endif
                @if($bookDemoRequest->phone)
                <div class="field">
                    <div class="field-label">Phone</div>
                    <div class="field-value">{{ $bookDemoRequest->phone }}</div>
                </div>
                @endif
            </div>

            @if($bookDemoRequest->message)
            <div class="message-block">
                <div class="block-label">Special Instructions / Message</div>
                <p>{{ $bookDemoRequest->message }}</p>
            </div>
            @endif

            <!-- Meta -->
            <div class="meta">
                <p>Submitted: {{ $bookDemoRequest->created_at ? $bookDemoRequest->created_at->format('D, d M Y \a\t H:i') : now()->format('D, d M Y \a\t H:i') }} UTC</p>
                @if($bookDemoRequest->ip_address)
                <p>IP Address: {{ $bookDemoRequest->ip_address }}</p>
                @endif
                <p>Request ID: #{{ $bookDemoRequest->id }}</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                This is an automated notification from LedgerGenie.<br>
                Do not reply directly to this email.
            </p>
        </div>
    </div>
</body>
</html>
