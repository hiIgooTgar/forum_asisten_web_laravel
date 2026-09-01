<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Mata Kuliah</title>
    <style>
        @page {
            margin: 25px 30px;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #2d3748;
            margin: 0;
            padding: 0;
        }

        .kop-surat {
            width: 100%;
            border-bottom: 2px solid #884bdf;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kop-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .logo {
            width: 65px;
            height: auto;
        }

        .instansi {
            text-align: center;
        }

        .instansi h3 {
            margin: 0;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            color: #4a5568;
            letter-spacing: 0.5px;
        }

        .instansi h2 {
            margin: 3px 0;
            font-size: 16px;
            font-weight: 800;
            text-transform: uppercase;
            color: #884bdf;
            letter-spacing: 0.8px;
        }

        .instansi p {
            margin: 1px 0;
            font-size: 9.5px;
            color: #718096;
            line-height: 1.3;
        }

        .title-container {
            text-align: center;
            margin: 15px 0;
        }

        .title {
            display: inline-block;
            font-size: 13px;
            font-weight: 700;
            color: #1a202c;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1.5px solid #6125b6;
            padding-bottom: 3px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .data-table th {
            background-color: #884bdf;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 8px 10px;
            border: 1px solid #733cc2;
            text-align: left;
        }

        .data-table td {
            border: 1px solid #e2e8f0;
            padding: 7px 10px;
            vertical-align: top;
            font-size: 10.5px;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8f5fc;
        }

        .text-center {
            text-align: center;
        }

        .badge-code {
            color: #6125b6;
            font-weight: 700;
            font-family: monospace;
            font-size: 11px;
        }

        .badge-status-active {
            color: #276749;
            background-color: #c6f6d5;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 9.5px;
        }

        .badge-status-inactive {
            color: #9b2c2c;
            background-color: #fed7d7;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 9.5px;
        }

        .footer-ttd {
            margin-top: 30px;
            width: 100%;
        }

        .ttd-box {
            float: right;
            width: 220px;
            text-align: center;
        }

        .ttd-box p {
            margin: 3px 0;
            color: #4a5568;
        }

        .ttd-space {
            height: 55px;
        }
    </style>
</head>

<body>

    <div class="kop-surat">
        <table class="kop-table">
            <tr>
                <td width="15%" class="text-center">
                    <img src="{{ public_path('images/logo/logo-fa-a.png') }}" class="logo" alt="Logo">
                </td>
                <td width="85%" class="instansi">
                    <h3>YAYASAN AMIKOM PURWOKERTO</h3>
                    <h2>UNIVERSITAS AMIKOM PURWOKERTO</h2>
                    <p>Jl. Letjend Pol. Sumarto Watumas, Purwokerto Utara, Banyumas 53127</p>
                    <p>Email: info@amikompurwokerto.ac.id | Website: www.amikompurwokerto.ac.id</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="title-container">
        <div class="title">LAPORAN DATA MATA KULIAH</div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th width="4%" class="text-center">No</th>
                <th width="14%" class="text-center">Kode MK</th>
                <th width="26%">Nama Mata Kuliah</th>
                <th width="20%">Program Studi</th>
                <th width="9%" class="text-center">Semester</th>
                <th width="7%" class="text-center">SKS</th>
                <th width="10%" class="text-center">Kuota</th>
                <th width="10%" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($courses as $index => $course)
                <tr>
                    <td class="text-center" style="color: #718096;">{{ $index + 1 }}</td>
                    <td class="text-center"><span class="badge-code">{{ $course->course_code }}</span></td>
                    <td style="font-weight: 600;">{{ $course->course_name }}</td>
                    <td>{{ $course->studyProgram->program_name ?? '-' }}</td>
                    <td class="text-center" style="font-weight: 600;">{{ $course->semester }}</td>
                    <td class="text-center">{{ $course->credits }}</td>
                    <td class="text-center">{{ number_format($course->quota_needed) }}</td>
                    <td class="text-center">
                        @if ($course->is_active)
                            <span class="badge-status-active">Aktif</span>
                        @else
                            <span class="badge-status-inactive">Non-Aktif</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 15px; color: #a0aec0;">
                        Tidak ada data mata kuliah yang tersedia.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-ttd">
        <div class="ttd-box">
            <p>Purwokerto, {{ $formattedDate }}</p>
            <p style="font-weight: 600;">Administrator</p>
            <div class="ttd-space"></div>
            <p><strong>( _________________ )</strong></p>
        </div>
    </div>

</body>

</html>
