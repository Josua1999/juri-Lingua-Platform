<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate of Editing - Juri Lingua</title>
    <style>
        @page {
            margin: 0;
        }
        body {
            font-family: 'Georgia', serif;
            background-color: #fcfbfa;
            color: #2c2c2c;
            margin: 0;
            padding: 0;
            text-align: center;
        }
        .container {
            width: 100%;
            height: 100%;
            padding: 40px;
            box-sizing: border-box;
            border: 20px solid #1e293b; /* slate-800 border */
            position: relative;
        }
        .inner-border {
            border: 2px solid #b45309; /* amber-700 inner accent */
            padding: 50px;
            height: 480px;
            position: relative;
        }
        .header {
            margin-top: 20px;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #1e293b;
            letter-spacing: 2px;
            font-family: 'Helvetica', 'Arial', sans-serif;
        }
        .cert-title {
            font-size: 40px;
            font-weight: normal;
            color: #b45309;
            margin-top: 30px;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }
        .cert-subtitle {
            font-size: 16px;
            font-style: italic;
            color: #64748b;
            margin-bottom: 40px;
            font-family: 'Helvetica', 'Arial', sans-serif;
        }
        .cert-text {
            font-size: 18px;
            line-height: 1.6;
            margin: 0 auto;
            max-width: 700px;
        }
        .document-title {
            font-weight: bold;
            font-style: italic;
            color: #0f172a;
            margin: 15px 0;
            font-size: 20px;
        }
        .meta-section {
            margin-top: 50px;
            width: 100%;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-cell {
            width: 33%;
            vertical-align: bottom;
            text-align: center;
        }
        .signature-line {
            width: 180px;
            border-bottom: 1px solid #94a3b8;
            margin: 0 auto 10px auto;
        }
        .qr-code-img {
            width: 100px;
            height: 100px;
        }
        .label {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
        }
        .value {
            font-size: 14px;
            font-weight: bold;
            color: #1e293b;
            margin-top: 5px;
        }
        .verify-text {
            font-size: 10px;
            color: #94a3b8;
            margin-top: 5px;
            font-family: 'Helvetica', 'Arial', sans-serif;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="inner-border">
            <div class="header">
                <div class="logo">JURI LINGUA</div>
                <div class="verify-text">ACADEMIC EDITING PLATFORM</div>
            </div>

            <h1 class="cert-title">Certificate of Editing</h1>
            <div class="cert-subtitle">This certificate confirms that the manuscript listed below has been edited for English language and formatting.</div>

            <div class="cert-text">
                This is to certify that the document titled
                <div class="document-title">"{{ $order->document->original_filename }}"</div>
                authored by <strong>{{ $order->user->name }}</strong> ({{ $order->user->university ?? 'Independent Researcher' }}) 
                has been fully reviewed and edited by our language specialists. 
                The manuscript was checked for spelling, grammar, syntax, punctuation, flow, and academic style.
            </div>

            <div class="meta-section">
                <table class="meta-table">
                    <tr>
                        <td class="meta-cell">
                            <img src="data:image/png;base64,{{ $qr_code_base64 }}" class="qr-code-img" alt="Verification QR Code">
                            <div class="verify-text">Scan to verify authenticity<br><span style="color: #64748b;">No: {{ $certificate_number }}</span></div>
                        </td>
                        <td class="meta-cell">
                            <div class="value">{{ $issued_at->format('d F Y') }}</div>
                            <div class="signature-line" style="border: none; height: 10px;"></div>
                            <div class="label">Date of Issue</div>
                        </td>
                        <td class="meta-cell">
                            <div class="value" style="font-family: 'Georgia', serif; font-style: italic; color: #b45309; font-size: 18px;">Juri Lingua Team</div>
                            <div class="signature-line"></div>
                            <div class="label">Authorized Signature</div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
