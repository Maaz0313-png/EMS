<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket - {{ $ticket->event->title }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .ticket {
            background: white;
            max-width: 600px;
            margin: 0 auto;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: relative;
        }

        .ticket-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .ticket-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .ticket-subtitle {
            font-size: 14px;
            opacity: 0.9;
        }

        .ticket-body {
            padding: 30px;
        }

        .event-details {
            margin-bottom: 30px;
        }

        .event-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }

        .detail-label {
            font-weight: 600;
            color: #666;
            width: 30%;
        }

        .detail-value {
            color: #333;
            width: 65%;
            text-align: right;
        }

        .ticket-code {
            background: #f8f9fa;
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
        }

        .code-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .code-value {
            font-family: 'Courier New', monospace;
            font-size: 18px;
            font-weight: bold;
            color: #333;
            letter-spacing: 2px;
        }

        .qr-placeholder {
            width: 100px;
            height: 100px;
            background: #f0f0f0;
            border: 2px solid #ddd;
            margin: 20px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #666;
            border-radius: 4px;
        }

        .ticket-footer {
            background: #f8f9fa;
            padding: 20px 30px;
            border-top: 1px solid #eee;
            font-size: 12px;
            color: #666;
            text-align: center;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-used {
            background: #cce7ff;
            color: #004085;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .ticket {
                box-shadow: none;
                max-width: 100%;
            }

            .no-print {
                display: none;
            }
        }

        .print-actions {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 0 10px;
        }

        .btn:hover {
            background: #0056b3;
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-secondary:hover {
            background: #545b62;
        }
    </style>
</head>

<body>
    <div class="print-actions no-print">
        <button onclick="window.print()" class="btn">Print Ticket</button>
        <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-secondary">Back to Ticket</a>
    </div>

    <div class="ticket">
        <div class="ticket-header">
            <div class="ticket-title">EVENT TICKET</div>
            <div class="ticket-subtitle">Admit One</div>
        </div>

        <div class="ticket-body">
            <div class="event-details">
                <h2 class="event-title">{{ $ticket->event->title }}</h2>

                <div class="detail-row">
                    <span class="detail-label">Date:</span>
                    <span class="detail-value">{{ $ticket->event->date->format('F j, Y') }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Time:</span>
                    <span class="detail-value">{{ $ticket->event->time->format('g:i A') }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Location:</span>
                    <span class="detail-value">{{ $ticket->event->location }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Organizer:</span>
                    <span class="detail-value">{{ $ticket->event->user->name }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Ticket Holder:</span>
                    <span class="detail-value">{{ $ticket->user->name }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Price:</span>
                    <span class="detail-value">{{ $ticket->event->formatted_price }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value">
                        <span class="status-badge status-{{ $ticket->status }}">{{ ucfirst($ticket->status) }}</span>
                    </span>
                </div>
            </div>

            <div class="ticket-code">
                <div class="code-label">Ticket Number</div>
                <div class="code-value">{{ $ticket->ticket_number }}</div>
            </div>

            <div class="qr-placeholder">
                QR CODE<br>PLACEHOLDER
            </div>

            @if ($ticket->order)
                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                    <div class="detail-row">
                        <span class="detail-label">Order Number:</span>
                        <span class="detail-value">{{ $ticket->order->order_number }}</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Purchase Date:</span>
                        <span class="detail-value">{{ $ticket->created_at->format('F j, Y') }}</span>
                    </div>
                </div>
            @endif
        </div>

        <div class="ticket-footer">
            <p>This ticket is valid for one admission to the event listed above.</p>
            <p>Please present this ticket (printed or digital) at the event entrance.</p>
            <p>Generated on {{ now()->format('F j, Y \a\t g:i A') }}</p>
        </div>
    </div>
</body>

</html>
