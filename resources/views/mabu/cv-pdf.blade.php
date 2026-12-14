<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CV - {{ $user->name }}</title>
    <style>
        @page {
            margin: 22mm 18mm 20mm 18mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5pt;
            line-height: 1.45;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .header-table td {
            vertical-align: top;
            padding-bottom: 12px;
        }

        .photo-cell {
            width: 78px;
            padding-right: 14px;
        }

        .photo {
            width: 72px;
            height: 72px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
        }

        .name {
            font-size: 18pt;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 4px 0;
        }

        .contact {
            font-size: 9.5pt;
            color: #475569;
            margin: 0;
        }

        .section {
            margin-bottom: 14px;
        }

        .section-title {
            font-size: 9.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #2563eb;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 3px;
            margin: 0 0 8px 0;
        }

        .bio {
            margin: 0;
            white-space: pre-line;
        }

        .edu-table {
            width: 100%;
            border-collapse: collapse;
        }

        .edu-table td {
            width: 25%;
            vertical-align: top;
            padding-right: 8px;
        }

        .edu-label {
            display: block;
            font-size: 8.5pt;
            color: #64748b;
        }

        .edu-value {
            font-size: 10pt;
            font-weight: bold;
            color: #0f172a;
        }

        .exp-item {
            margin-bottom: 10px;
        }

        .exp-header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .exp-position {
            font-weight: bold;
            color: #0f172a;
            font-size: 10.5pt;
        }

        .exp-date {
            text-align: right;
            font-size: 9pt;
            color: #64748b;
            white-space: nowrap;
        }

        .exp-company {
            font-size: 9.5pt;
            color: #334155;
            margin: 1px 0 3px 0;
        }

        .exp-desc {
            font-size: 9.5pt;
            color: #334155;
            margin: 0;
            white-space: pre-line;
        }

        .badge {
            display: inline-block;
            background-color: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            padding: 2px 9px;
            font-size: 9pt;
            font-weight: bold;
            margin: 0 4px 5px 0;
        }

        .links-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .links-list li {
            margin-bottom: 3px;
            font-size: 9.5pt;
        }

        .link-label {
            font-weight: bold;
            color: #0f172a;
        }
    </style>
</head>
<body>
    @php
        $contacts = array_filter([
            $user->email,
            $user->phone,
            $dataDiri?->address,
        ], fn ($v) => filled($v));
    @endphp

    <table class="header-table">
        <tr>
            @if ($photoDataUri)
                <td class="photo-cell">
                    <img src="{{ $photoDataUri }}" class="photo" alt="Foto {{ $user->name }}">
                </td>
            @endif
            <td>
                <h1 class="name">{{ $user->name }}</h1>
                @if (! empty($contacts))
                    <p class="contact">{{ implode('  •  ', $contacts) }}</p>
                @endif
            </td>
        </tr>
    </table>

    @if (filled($dataDiri?->bio))
        <div class="section">
            <h2 class="section-title">Tentang Saya</h2>
            <p class="bio">{{ $dataDiri->bio }}</p>
        </div>
    @endif

    @if (filled($educationLabel) || filled($dataDiri?->campus) || filled($dataDiri?->major) || filled($dataDiri?->semester))
        <div class="section">
            <h2 class="section-title">Pendidikan</h2>
            <table class="edu-table">
                <tr>
                    @if (filled($educationLabel))
                        <td>
                            <span class="edu-label">Jenjang</span>
                            <span class="edu-value">{{ $educationLabel }}</span>
                        </td>
                    @endif
                    @if (filled($dataDiri?->campus))
                        <td>
                            <span class="edu-label">Kampus / Sekolah</span>
                            <span class="edu-value">{{ $dataDiri->campus }}</span>
                        </td>
                    @endif
                    @if (filled($dataDiri?->major))
                        <td>
                            <span class="edu-label">Jurusan</span>
                            <span class="edu-value">{{ $dataDiri->major }}</span>
                        </td>
                    @endif
                    @if (filled($dataDiri?->semester))
                        <td>
                            <span class="edu-label">Semester</span>
                            <span class="edu-value">{{ $dataDiri->semester }}</span>
                        </td>
                    @endif
                </tr>
            </table>
        </div>
    @endif

    @if ($pengalaman->isNotEmpty())
        <div class="section">
            <h2 class="section-title">Pengalaman</h2>
            @foreach ($pengalaman as $item)
                <div class="exp-item">
                    <table class="exp-header-table">
                        <tr>
                            <td class="exp-position">{{ $item->position }}</td>
                            <td class="exp-date">
                                {{ $item->start_date?->locale('id')->translatedFormat('M Y') ?? '-' }}
                                -
                                {{ $item->is_current ? 'Sekarang' : ($item->end_date?->locale('id')->translatedFormat('M Y') ?? '-') }}
                            </td>
                        </tr>
                    </table>
                    <p class="exp-company">
                        {{ $item->company }}
                        @if (isset(\App\Models\Pengalaman::JENIS_PEKERJAAN[$item->job_type]))
                            · {{ \App\Models\Pengalaman::JENIS_PEKERJAAN[$item->job_type] }}
                        @endif
                    </p>
                    @if (filled($item->description))
                        <p class="exp-desc">{{ $item->description }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if (! empty($skills))
        <div class="section">
            <h2 class="section-title">Keahlian</h2>
            <div>
                @foreach ($skills as $skill)
                    <span class="badge">{{ $skill }}</span>
                @endforeach
            </div>
        </div>
    @endif

    @if (! empty($interests))
        <div class="section">
            <h2 class="section-title">Minat</h2>
            <div>
                @foreach ($interests as $interest)
                    <span class="badge">{{ $interest }}</span>
                @endforeach
            </div>
        </div>
    @endif

    @if (! empty($links))
        <div class="section">
            <h2 class="section-title">Tautan</h2>
            <ul class="links-list">
                @foreach ($links as $item)
                    <li>
                        <span class="link-label">{{ $item['label'] }}:</span>
                        {{ $item['url'] }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</body>
</html>
