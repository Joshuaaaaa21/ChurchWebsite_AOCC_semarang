<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Anggota Baru AOCC Semarang</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color: #1f242c; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 24px;">
    <h2 style="margin: 0 0 12px; color: #1f242c;">Pendaftaran Anggota Baru — AOCC Semarang</h2>
    <p style="margin: 0 0 20px; color: #525866;">Ada pendaftar anggota baru melalui website resmi Alfa-Omega Community Church (AOCC Semarang):</p>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 24px;">
        <tbody>
            <tr>
                <td style="padding: 8px 12px; border: 1px solid #e2e6ee; font-weight: bold; width: 38%;">Nama Lengkap</td>
                <td style="padding: 8px 12px; border: 1px solid #e2e6ee;">{{ $registration->fullName() }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 12px; border: 1px solid #e2e6ee; font-weight: bold;">Asal Gereja</td>
                <td style="padding: 8px 12px; border: 1px solid #e2e6ee;">{{ $registration->church_origin }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 12px; border: 1px solid #e2e6ee; font-weight: bold;">Status Keanggotaan</td>
                <td style="padding: 8px 12px; border: 1px solid #e2e6ee;">{{ $registration->member_status }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 12px; border: 1px solid #e2e6ee; font-weight: bold;">Tempat &amp; Tanggal Lahir</td>
                <td style="padding: 8px 12px; border: 1px solid #e2e6ee;">{{ $registration->birth_info }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 12px; border: 1px solid #e2e6ee; font-weight: bold;">Email</td>
                <td style="padding: 8px 12px; border: 1px solid #e2e6ee;">{{ $registration->email }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 12px; border: 1px solid #e2e6ee; font-weight: bold;">No. HP / WhatsApp</td>
                <td style="padding: 8px 12px; border: 1px solid #e2e6ee;">{{ $registration->phone }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 12px; border: 1px solid #e2e6ee; font-weight: bold;">Waktu Masuk (WIB)</td>
                <td style="padding: 8px 12px; border: 1px solid #e2e6ee;">{{ $registration->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</td>
            </tr>
        </tbody>
    </table>

    <p style="font-size: 13px; color: #6b7280;">
        Anda dapat membalas email ini secara langsung ke pendaftar ({{ $registration->email }}) atau membuka Panel Admin AOCC untuk memperbarui status tindak lanjut.
    </p>
</body>
</html>
