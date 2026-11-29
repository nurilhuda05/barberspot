<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode Verifikasi Email - BarberSpot</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f8fafc; padding: 32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" style="max-width: 480px; background-color: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 32px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                    <tr>
                        <td align="center" style="padding-bottom: 24px; border-bottom: 1px solid #f1f5f9;">
                            <h1 style="margin: 0; font-size: 24px; font-weight: 800; color: #0f172a; letter-spacing: -0.5px;">BarberSpot</h1>
                            <p style="margin: 4px 0 0 0; font-size: 13px; color: #64748b;">Direktori Barbershop Kabupaten Malang</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 24px 0;">
                            <h2 style="margin: 0 0 12px 0; font-size: 18px; font-weight: 700; color: #0f172a;">Verifikasi Alamat Email Anda</h2>
                            <p style="margin: 0 0 16px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                                Terima kasih telah mendaftar di <strong>BarberSpot</strong>. Gunakan kode verifikasi (OTP) berikut untuk menyelesaikan pendaftaran akun Anda:
                            </p>

                            <div style="text-align: center; margin: 24px 0;">
                                <div style="display: inline-block; background-color: #f1f5f9; border: 2px dashed #cbd5e1; border-radius: 10px; padding: 14px 28px;">
                                    <span style="font-family: 'Courier New', Courier, monospace; font-size: 32px; font-weight: 800; letter-spacing: 6px; color: #0f172a;">{{ $code }}</span>
                                </div>
                            </div>

                            <p style="margin: 0 0 8px 0; font-size: 13px; color: #64748b; text-align: center;">
                                Kode ini berlaku selama <strong>{{ $expiresInMinutes }} menit</strong>.
                            </p>
                            <p style="margin: 0; font-size: 12px; color: #94a3b8; text-align: center;">
                                Jangan berikan kode ini kepada siapa pun demi keamanan akun Anda.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-top: 20px; border-top: 1px solid #f1f5f9; text-align: center;">
                            <p style="margin: 0; font-size: 12px; color: #94a3b8;">
                                Jika Anda tidak merasa melakukan pendaftaran di BarberSpot, abaikan email ini.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
