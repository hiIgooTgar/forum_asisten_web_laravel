<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Alamat Email</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f4f5f7; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; -webkit-font-smoothing: antialiased;">
    <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #f4f5f7; padding: 40px 10px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width: 580px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">

                    <tr>
                        <td align="center" style="padding: 36px 30px 20px 30px; background-color: #884BDF;">
                            <!-- <img src="{{ config('app.url') . '/images/logo/logo-fa.png' }}" alt="Forum Asisten Logo" width="150" style="display: block; width: 150px; height: auto; border: 0;"> -->
                            <img src="{{ $message->embed(public_path('images/logo/logo-fa.png')) }}" alt="Forum Asisten Logo" width="150" style="display: block; width: 150px; height: auto; border: 0;">
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 40px 35px; color: #334155;">
                            <h1 style="margin: 0 0 16px 0; font-size: 22px; font-weight: 800; color: #0B0521; line-height: 1.3;">
                                Halo, {{ $user->full_name }}! 👋
                            </h1>

                            <p style="margin: 0 0 20px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                                Terima kasih telah mendaftar di <strong>Portal Rekrutmen Calon Asisten Dosen Universitas Amikom Purwokerto</strong>.
                            </p>

                            <p style="margin: 0 0 28px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                                Silakan klik tombol di bawah ini untuk mengonfirmasi dan memverifikasi alamat email Anda:
                            </p>

                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="margin-bottom: 30px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $verificationUrl }}" target="_blank" style="display: inline-block; padding: 14px 32px; background-color: #884BDF; color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 700; border-radius: 8px; box-shadow: 0 4px 12px rgba(136, 75, 223, 0.35); transition: background-color 0.2s;">
                                            Verifikasi Alamat Email
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <div style="background-color: #f8fafc; border-left: 4px solid #884BDF; padding: 14px 16px; border-radius: 4px; margin-bottom: 24px;">
                                <p style="margin: 0; font-size: 12px; color: #64748b; line-height: 1.5;">
                                    Tautan verifikasi ini khusus dikirimkan untuk akun dengan alamat email:<br>
                                    <strong style="color: #0B0521;">{{ $user->email }}</strong>
                                </p>
                            </div>

                            <p style="margin: 0; font-size: 13px; line-height: 1.6; color: #64748b;">
                                Jika Anda tidak merasa membuat akun di Portal Forum Asisten, tidak ada tindakan lebih lanjut yang diperlukan.
                            </p>

                            <p style="margin: 28px 0 0 0; font-size: 14px; color: #334155; line-height: 1.5;">
                                Salam hangat,<br>
                                <strong style="color: #0B0521;">Tim Pengelola Forum Asisten</strong>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 24px 35px; background-color: #f8fafc; border-top: 1px solid #e2e8f0; font-size: 12px; color: #94a3b8; line-height: 1.5;">
                            <p style="margin: 0 0 8px 0;">
                                Jika Anda mengalami masalah saat mengeklik tombol "Verifikasi Alamat Email", salin dan tempel tautan di bawah ini ke browser Anda:
                            </p>
                            <p style="margin: 0; word-break: break-all;">
                                <a href="{{ $verificationUrl }}" style="color: #884BDF; text-decoration: underline;">{{ $verificationUrl }}</a>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 20px 30px; background-color: #0B0521; color: #94a3b8; font-size: 11px;">
                            <p style="margin: 0;">&copy; {{ date('Y') }} Forum Asisten - Universitas Amikom Purwokerto. All rights reserved.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
