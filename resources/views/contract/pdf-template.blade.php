<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Partnership Contract - {{ $vendor->business_name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .vendor-info {
            background-color: #f8fafc;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
        }
        .terms-list {
            padding-left: 20px;
        }
        .terms-list li {
            margin-bottom: 8px;
        }
        .signature-section {
            margin-top: 40px;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }
        .signature-box {
            border: 1px solid #d1d5db;
            height: 60px;
            margin-top: 10px;
            background-color: #f9fafb;
        }
        .two-column {
            display: table;
            width: 100%;
            margin-top: 30px;
        }
        .column {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .column:first-child {
            padding-right: 20px;
        }
        .highlight {
            background-color: #fef3c7;
            padding: 2px 4px;
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">{{ $contractSettings['company_name'] ?? 'TOONGA' }}</div>
        <div class="title">{{ $contractSettings['contract_title'] ?? 'VENDOR PARTNERSHIP AGREEMENT' }}</div>
        <div>Contract Date: {{ now()->format('F j, Y') }}</div>
    </div>

    <div class="vendor-info">
        <h3 style="margin-top: 0; color: #2563eb;">Vendor Information</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 30%; font-weight: bold;">Business Name:</td>
                <td>{{ $vendor->business_name }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Contact Person:</td>
                <td>{{ $vendor->contact_name }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Email Address:</td>
                <td>{{ $vendor->email }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Phone Number:</td>
                <td>{{ $vendor->phone }}</td>
            </tr>
            @if($vendor->website)
            <tr>
                <td style="font-weight: bold;">Website:</td>
                <td>{{ $vendor->website }}</td>
            </tr>
            @endif
            <tr>
                <td style="font-weight: bold;">Commission Rate:</td>
                <td class="highlight">{{ $vendor->commission_rate }}%</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">1. PARTNERSHIP AGREEMENT</div>
        <p>{!! nl2br(e($contractSettings['contract_introduction'] ?? 'This Partnership Agreement is entered into between the Company and the Vendor.')) !!}</p>
    </div>

    <div class="section">
        <div class="section-title">2. COMMISSION STRUCTURE</div>
        @php
            // Determine commission percent: vendor rate takes precedence, otherwise use default from settings
            $commissionPercent = isset($vendor->commission_rate) && $vendor->commission_rate !== null
                ? $vendor->commission_rate
                : ($contractSettings['default_commission_rate'] ?? '0');
            $commissionFormatted = number_format((float) $commissionPercent, 2);
            $companyName = $contractSettings['company_name'] ?? 'Toonga';
            $commissionParagraph = $contractSettings['commission_paragraph'] ?? null;
        @endphp

        @if($commissionParagraph)
            {{-- replace placeholders {commission} and {company} in the stored paragraph --}}
            <p>{!! nl2br(e(str_replace(['{commission}','{company}'], [$commissionFormatted, $companyName], $commissionParagraph))) !!}</p>
        @else
            <p>The Vendor will receive a commission of <span class="highlight">{{ $commissionFormatted }}%</span> on all net sales generated through the {{ e($companyName) }} platform. Commission payments will be calculated monthly and paid within 30 days of the end of each calendar month.</p>
            <p>Net sales are defined as the total amount paid by customers minus any applicable taxes, refunds, and chargebacks.</p>
        @endif
    </div>

    @php $sectionNumber = 3; @endphp
    @foreach($contractArticles as $article)
    <div class="section">
        <div class="section-title">{{ $sectionNumber }}. {{ $article->title }}</div>
        <div>{!! nl2br(e($article->content)) !!}</div>
    </div>
    @php $sectionNumber++; @endphp
    @endforeach

    @php
        // If specific articles for these sections were not included in $contractArticles,
        // fall back to contract settings. This avoids duplicate rendering when the
        // admin already added these as articles.
        $hasIpArticle = isset($contractArticles) && collect($contractArticles)->firstWhere('type', 'intellectual_property');
        $hasLiabilityArticle = isset($contractArticles) && (collect($contractArticles)->firstWhere('type', 'liability') || collect($contractArticles)->firstWhere('type', 'indemnification'));
        $hasGoverningArticle = isset($contractArticles) && (collect($contractArticles)->firstWhere('type', 'governing_law') || collect($contractArticles)->firstWhere('type', 'governing'));
    @endphp

    @if(! $hasIpArticle)
    <div class="section">
        <div class="section-title">{{ $sectionNumber }}. {{ $contractSettings['intellectual_property_title'] ?? 'INTELLECTUAL PROPERTY' }}</div>
        <p>{!! nl2br(e($contractSettings['intellectual_property_content'] ?? 'Each party retains ownership of their respective intellectual property. The Vendor grants ' . ($contractSettings['company_name'] ?? 'Toonga') . ' a non-exclusive license to use vendor-provided content (descriptions, images, etc.) for marketing and platform purposes.')) !!}</p>
    </div>
    @php $sectionNumber++; @endphp
    @endif

    @if(! $hasLiabilityArticle)
    <div class="section">
        <div class="section-title">{{ $sectionNumber }}. {{ $contractSettings['liability_title'] ?? 'LIABILITY AND INDEMNIFICATION' }}</div>
        <p>{!! nl2br(e($contractSettings['liability_content'] ?? 'Each party agrees to indemnify and hold harmless the other party from any claims, damages, or losses arising from their respective actions or omissions. The Vendor is responsible for maintaining appropriate insurance coverage for their business operations.')) !!}</p>
    </div>
    @php $sectionNumber++; @endphp
    @endif

    @if(! $hasGoverningArticle)
    <div class="section">
        <div class="section-title">{{ $sectionNumber }}. {{ $contractSettings['governing_law_title'] ?? 'GOVERNING LAW' }}</div>
        <p>{!! nl2br(e($contractSettings['governing_law_content'] ?? 'This Agreement shall be governed by and construed in accordance with the laws of the jurisdiction where ' . ($contractSettings['company_name'] ?? 'Toonga') . ' is incorporated. Any disputes will be resolved through binding arbitration.')) !!}</p>
    </div>
    @php $sectionNumber++; @endphp
    @endif

    <div class="signature-section">
        <div class="section-title">SIGNATURES</div>
        <p>By signing below, both parties acknowledge that they have read, understood, and agree to be bound by the terms and conditions of this Agreement.</p>
        
        <div class="two-column">
            <div class="column">
                <p><strong>VENDOR:</strong></p>
                <p>{{ $vendor->business_name }}</p>
                <p>Signature:</p>
                <div class="signature-box"></div>
                <p>Print Name: {{ $vendor->contact_name }}</p>
                <p>Date: _________________</p>
            </div>
            
            <div class="column">
                <p><strong>{{ strtoupper($contractSettings['company_name'] ?? 'TOONGA') }}:</strong></p>
                <p>{{ $contractSettings['company_name'] ?? 'Toonga' }} Platform</p>
                <p>Signature:</p>
                <div class="signature-box"></div>
                <p>Print Name: Platform Administrator</p>
                <p>Date: {{ now()->format('F j, Y') }}</p>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>This contract was generated on {{ now()->format('F j, Y \a\t g:i A') }}</p>
        <p>Contract ID: {{ $contract->id }} | Token: {{ substr($contract->contract_token, 0, 8) }}...</p>
        <p>For questions about this contract, please contact: {{ $contractSettings['contact_email'] ?? 'contracts@toonga.com' }}</p>
    </div>
</body>
</html>