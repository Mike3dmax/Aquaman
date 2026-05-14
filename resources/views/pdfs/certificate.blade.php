<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $request->reference_code }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #1a1a1a;
            margin: 0;
            padding: 40px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1e40af;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 18pt;
            color: #1e40af;
            margin: 5px 0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .header h2 {
            font-size: 14pt;
            color: #333;
            margin: 5px 0;
            font-weight: normal;
        }
        .header p {
            font-size: 10pt;
            color: #666;
            margin: 2px 0;
        }
        .seal {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 3px solid #1e40af;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 10pt;
            font-weight: bold;
            color: #1e40af;
            text-align: center;
        }
        .title {
            text-align: center;
            font-size: 16pt;
            font-weight: bold;
            margin: 30px 0;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .content {
            margin: 20px 0;
            text-align: justify;
        }
        .content p {
            margin: 10px 0;
            text-indent: 40px;
        }
        .info-row {
            margin: 5px 0;
        }
        .info-row strong {
            display: inline-block;
            width: 150px;
        }
        .signature {
            margin-top: 60px;
            text-align: right;
        }
        .signature p {
            margin: 3px 0;
        }
        .signature .name {
            font-weight: bold;
            margin-top: 50px;
        }
        .footer {
            position: fixed;
            bottom: 20px;
            left: 40px;
            right: 40px;
            text-align: center;
            font-size: 9pt;
            color: #999;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        .reference {
            position: absolute;
            top: 40px;
            right: 40px;
            font-size: 9pt;
            color: #999;
        }
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 60pt;
            color: rgba(30, 64, 175, 0.04);
            pointer-events: none;
            z-index: -1;
        }
    </style>
</head>
<body>
    <div class="watermark">{{ config('app.name') }}</div>

    <div class="reference">Ref: {{ $request->reference_code }}</div>

    <div class="header">
        <div class="seal">REPUBLIC<br>OF THE<br>PHILIPPINES</div>
        <h1>Republic of the Philippines</h1>
        <h2>Barangay {{ $request->user->address_details['barangay'] ?? 'Sample' }}</h2>
        <p>{{ $request->user->address_details['municipality'] ?? 'Municipality' }}, {{ $request->user->address_details['province'] ?? 'Province' }}</p>
        <p>Tel: (02) 1234-5678 &middot; Email: barangay@example.com</p>
    </div>

    <div class="title">
        {{ $request->documentType->name }}
    </div>

    <div class="content">
        <p>
            <strong>TO WHOM IT MAY CONCERN:</strong>
        </p>

        <p>
            This is to certify that <strong>{{ $request->user->name }}</strong>, {{ $request->user->birthdate ? $request->user->birthdate->age : '___' }} years of age, Filipino, a resident of <strong>{{ $request->user->full_address }}</strong>, is a bonafide resident of this Barangay.
        </p>

        <p>
            This certification is issued upon the request of the above-named person for the following purpose:
        </p>

        <p style="text-align: center; font-style: italic;">
            "{{ $request->purpose }}"
        </p>

        <p>
            Issued this <strong>{{ now()->format('jS') }}</strong> day of <strong>{{ now()->format('F Y') }}</strong> at Barangay {{ $request->user->address_details['barangay'] ?? 'Sample' }}, {{ $request->user->address_details['municipality'] ?? 'Municipality' }}, {{ $request->user->address_details['province'] ?? 'Province' }}.
        </p>
    </div>

    <div class="signature">
        <p><strong>ATTESTED BY:</strong></p>
        <div style="margin-top: 50px;">
            <p class="name">{{ $request->approver->name ?? 'Barangay Official' }}</p>
            <p style="font-size: 10pt;">{{ $request->approver ? 'Barangay ' . ($request->approver->isAdmin() ? 'Secretary' : 'Official') : 'Barangay Official' }}</p>
        </div>
    </div>

    <div class="footer">
        <p>This document is computer-generated and valid without a physical signature. | {{ config('app.name') }}</p>
    </div>
</body>
</html>
