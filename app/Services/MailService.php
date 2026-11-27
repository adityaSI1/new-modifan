<?php
namespace App\Services;

use App\Core\Model;
use App\Models\Setting;

class MailService {
    public static function isSmtpConfigured(): bool {
        $host = Setting::get('smtp_host', '');
        return !empty($host);
    }

    public static function getSmtpConfig(): array {
        return [
            'host' => Setting::get('smtp_host', 'smtp.gmail.com'),
            'port' => (int)Setting::get('smtp_port', 587),
            'user' => Setting::get('smtp_user', 'secretariat@ini.or.id'),
            'pass' => Setting::get('smtp_pass', ''),
            'encryption' => Setting::get('smtp_encryption', 'tls'),
            'from_name' => Setting::get('mail_from_name', 'Indonesia Neuroscience Institute (INI)'),
            'from_email' => Setting::get('mail_from_email', 'no-reply@ini.or.id'),
            'simulation_mode' => (int)Setting::get('smtp_simulation_mode', 1)
        ];
    }

    /**
     * Send email with SMTP / Socket or Simulation logging
     */
    public static function send(string $toEmail, string $subject, string $htmlBody, string $recipientName = ''): array {
        $config = self::getSmtpConfig();
        $db = Model::connection();
        $status = 'Sent';
        $errorMessage = null;

        // Wrap body in standard INI branded layout
        $fullHtml = self::wrapTemplate($subject, $htmlBody, $recipientName);

        // If simulation mode or credentials empty, record log and return simulated success
        if ($config['simulation_mode'] == 1 || empty($config['pass'])) {
            $status = 'Sent (Simulated)';
        } else {
            // Attempt actual SMTP delivery via socket
            try {
                $delivered = self::deliverSmtp($toEmail, $recipientName, $subject, $fullHtml, $config);
                if (!$delivered) {
                    $status = 'Failed';
                    $errorMessage = 'SMTP socket handshaking failed';
                }
            } catch (\Throwable $e) {
                $status = 'Failed';
                $errorMessage = $e->getMessage();
                error_log("MailService Error: " . $e->getMessage());
            }
        }

        // Record in email_logs table
        if ($db) {
            try {
                $stmt = $db->prepare("
                    INSERT INTO email_logs (recipient_email, subject, body, status, sent_at)
                    VALUES (?, ?, ?, ?, NOW())
                ");
                $stmt->execute([$toEmail, $subject, $fullHtml, $status]);
            } catch (\Exception $e) {
                error_log("Failed to insert email_logs: " . $e->getMessage());
            }
        }

        return [
            'success' => in_array($status, ['Sent', 'Sent (Simulated)']),
            'status' => $status,
            'error' => $errorMessage,
            'recipient' => $toEmail,
            'subject' => $subject
        ];
    }

    /**
     * Native PHP Socket SMTP Dispatcher
     */
    private static function deliverSmtp(string $toEmail, string $toName, string $subject, string $htmlContent, array $config): bool {
        $host = $config['host'];
        $port = $config['port'];
        $timeout = 10;

        $socket = @fsockopen($host, $port, $errno, $errstr, $timeout);
        if (!$socket) {
            throw new \Exception("Could not connect to SMTP host {$host}:{$port} ({$errstr})");
        }

        $getResponse = function() use ($socket) {
            $res = '';
            while ($line = fgets($socket, 515)) {
                $res .= $line;
                if (substr($line, 3, 1) === ' ') break;
            }
            return $res;
        };

        $sendCommand = function(string $cmd, string $expectedCode) use ($socket, $getResponse) {
            fputs($socket, $cmd . "\r\n");
            $res = $getResponse();
            if (substr($res, 0, 3) !== $expectedCode) {
                throw new \Exception("SMTP Error on '{$cmd}': {$res}");
            }
            return $res;
        };

        $getResponse(); // Initial greeting

        $sendCommand("EHLO " . gethostname(), "250");

        if ($config['encryption'] === 'tls') {
            $sendCommand("STARTTLS", "220");
            stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            $sendCommand("EHLO " . gethostname(), "250");
        }

        if (!empty($config['user']) && !empty($config['pass'])) {
            $sendCommand("AUTH LOGIN", "334");
            $sendCommand(base64_encode($config['user']), "334");
            $sendCommand(base64_encode($config['pass']), "235");
        }

        $fromEmail = $config['from_email'];
        $fromName = $config['from_name'];

        $sendCommand("MAIL FROM: <{$fromEmail}>", "250");
        $sendCommand("RCPT TO: <{$toEmail}>", "250");
        $sendCommand("DATA", "354");

        $headers = [
            "MIME-Version: 1.0",
            "Content-Type: text/html; charset=UTF-8",
            "From: =?UTF-8?B?" . base64_encode($fromName) . "?= <{$fromEmail}>",
            "To: =?UTF-8?B?" . base64_encode($toName ?: $toEmail) . "?= <{$toEmail}>",
            "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=",
            "Date: " . date('r'),
            "X-Mailer: INI Neuroscience Portal Mailer/2.5"
        ];

        $emailData = implode("\r\n", $headers) . "\r\n\r\n" . $htmlContent . "\r\n.";
        $sendCommand($emailData, "250");
        $sendCommand("QUIT", "221");

        fclose($socket);
        return true;
    }

    /**
     * Send Password Reset Email
     */
    public static function sendPasswordReset(string $toEmail, string $recipientName, string $resetLink): array {
        $subject = "Permintaan Pemulihan Kata Sandi Akun INI";
        $body = "
            <h2 style='color:#0F172A; font-size:20px; font-weight:800; margin-top:0;'>Atur Ulang Kata Sandi Anda</h2>
            <p style='color:#334155; font-size:14px; line-height:1.6;'>
                Halo <strong>" . htmlspecialchars($recipientName ?: 'Anggota INI') . "</strong>,
            </p>
            <p style='color:#334155; font-size:14px; line-height:1.6;'>
                Kami menerima permintaan untuk mereset kata sandi akun portal Anda di <strong>Indonesia Neuroscience Institute (INI)</strong>. Klik tombol aman di bawah ini untuk membuat kata sandi baru:
            </p>
            <div style='text-align:center; margin:28px 0;'>
                <a href='" . htmlspecialchars($resetLink) . "' style='background:#0284C7; color:#FFFFFF; text-decoration:none; padding:12px 28px; font-weight:700; font-size:14px; border-radius:6px; display:inline-block; box-shadow:0 4px 12px rgba(2,132,199,0.3);'>
                    Atur Ulang Kata Sandi &rarr;
                </a>
            </div>
            <p style='color:#64748B; font-size:12px; line-height:1.5;'>
                Tautan ini berlaku selama <strong>60 menit</strong>. Jika Anda tidak merasa melakukan permintaan ini, silakan abaikan email ini. Akun Anda tetap aman.
            </p>
            <div style='background:#F1F5F9; padding:12px; border-radius:6px; font-size:11.5px; color:#475569; word-break:break-all; margin-top:16px;'>
                Jika tombol tidak berfungsi, salin tautan berikut ke browser:<br>
                <a href='" . htmlspecialchars($resetLink) . "' style='color:#0284C7;'>" . htmlspecialchars($resetLink) . "</a>
            </div>
        ";
        return self::send($toEmail, $subject, $body, $recipientName);
    }

    /**
     * Send Welcome Registration Email
     */
    public static function sendWelcomeEmail(string $toEmail, string $recipientName, string $memberNumber = '', string $loginUrl = ''): array {
        $subject = "Selamat Datang di Indonesia Neuroscience Institute (INI)";
        $loginUrl = $loginUrl ?: (defined('BASE_URL') ? BASE_URL . 'login.php' : '#');
        $body = "
            <h2 style='color:#0F172A; font-size:20px; font-weight:800; margin-top:0;'>Selamat Datang di INI</h2>
            <p style='color:#334155; font-size:14px; line-height:1.6;'>
                Halo <strong>" . htmlspecialchars($recipientName) . "</strong>,
            </p>
            <p style='color:#334155; font-size:14px; line-height:1.6;'>
                Terima kasih telah bergabung dalam wadah resmi neurosains nasional <strong>Indonesia Neuroscience Institute (INI)</strong>. Akun pendaftaran keanggotaan Anda telah berhasil terdaftar pada sistem kami.
            </p>
            <div style='background:#F8FAFC; border:1px solid #E2E8F0; border-radius:8px; padding:16px; margin:20px 0;'>
                <table style='width:100%; font-size:13px; color:#334155;'>
                    <tr>
                        <td style='padding:4px 0; color:#64748B; width:130px;'>Nama Anggota:</td>
                        <td style='padding:4px 0; font-weight:700; color:#0F172A;'>" . htmlspecialchars($recipientName) . "</td>
                    </tr>
                    <tr>
                        <td style='padding:4px 0; color:#64748B;'>Email Login:</td>
                        <td style='padding:4px 0; font-weight:700; color:#0284C7;'>" . htmlspecialchars($toEmail) . "</td>
                    </tr>
                    " . ($memberNumber ? "<tr><td style='padding:4px 0; color:#64748B;'>No. Referensi KTA:</td><td style='padding:4px 0; font-family:monospace; font-weight:700;'>" . htmlspecialchars($memberNumber) . "</td></tr>" : "") . "
                </table>
            </div>
            <p style='color:#334155; font-size:13.5px; line-height:1.6;'>
                Anda kini dapat mengakses portal untuk mengelola portofolio ilmiah, mengunduh pedoman PPK neurologi, mengikuti simposium CME, serta memanfaatkan hibah riset.
            </p>
            <div style='text-align:center; margin:24px 0;'>
                <a href='" . htmlspecialchars($loginUrl) . "' style='background:#0B3A82; color:#FFFFFF; text-decoration:none; padding:12px 28px; font-weight:700; font-size:14px; border-radius:6px; display:inline-block;'>
                    Masuk ke Portal Anggota &rarr;
                </a>
            </div>
        ";
        return self::send($toEmail, $subject, $body, $recipientName);
    }

    /**
     * Send Invoice Created Email
     */
    public static function sendInvoiceCreatedEmail(string $toEmail, string $recipientName, string $invoiceNo, float $amount, string $description, string $paymentUrl): array {
        $subject = "Tagihan Iuran Keanggotaan INI [{$invoiceNo}]";
        $body = "
            <h2 style='color:#0F172A; font-size:20px; font-weight:800; margin-top:0;'>Tagihan Resmi Iuran INI</h2>
            <p style='color:#334155; font-size:14px; line-height:1.6;'>
                Yth. <strong>" . htmlspecialchars($recipientName) . "</strong>,
            </p>
            <p style='color:#334155; font-size:14px; line-height:1.6;'>
                Invoice tagihan iuran keanggotaan tahunan Anda telah terbit. Silakan selesaikan transaksi secara instan melalui Midtrans Payment Gateway atau Transfer Bank:
            </p>
            <div style='background:#F8FAFC; border:1px solid #E2E8F0; border-radius:8px; padding:16px; margin:20px 0;'>
                <div style='display:flex; justify-content:space-between; margin-bottom:8px; font-size:13px;'>
                    <span style='color:#64748B;'>Nomor Tagihan:</span>
                    <strong style='font-family:monospace; color:#0F172A;'>" . htmlspecialchars($invoiceNo) . "</strong>
                </div>
                <div style='display:flex; justify-content:space-between; margin-bottom:8px; font-size:13px;'>
                    <span style='color:#64748B;'>Uraian:</span>
                    <span>" . htmlspecialchars($description) . "</span>
                </div>
                <div style='border-top:1px dashed #CBD5E1; padding-top:8px; margin-top:8px; display:flex; justify-content:space-between; font-size:15px;'>
                    <strong style='color:#0F172A;'>Total Tagihan:</strong>
                    <strong style='color:#0B3A82; font-size:18px;'>Rp " . number_format($amount, 0, ',', '.') . "</strong>
                </div>
            </div>
            <div style='text-align:center; margin:24px 0;'>
                <a href='" . htmlspecialchars($paymentUrl) . "' style='background:#0284C7; color:#FFFFFF; text-decoration:none; padding:12px 28px; font-weight:700; font-size:14px; border-radius:6px; display:inline-block;'>
                    Bayar via Midtrans (QRIS / VA) &rarr;
                </a>
            </div>
        ";
        return self::send($toEmail, $subject, $body, $recipientName);
    }

    /**
     * Send Invoice Paid Confirmation Email
     */
    public static function sendInvoicePaidEmail(string $toEmail, string $recipientName, string $invoiceNo, float $amount, string $description, string $receiptUrl = ''): array {
        $subject = "Bukti Pembayaran Lunas - INI [{$invoiceNo}]";
        $body = "
            <div style='text-align:center; margin-bottom:16px;'>
                <span style='background:#DCFCE7; color:#16A34A; width:48px; height:48px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:24px; font-weight:800;'>✓</span>
            </div>
            <h2 style='color:#0F172A; font-size:20px; font-weight:800; margin-top:0; text-align:center;'>Pembayaran Berhasil Dikonfirmasi</h2>
            <p style='color:#334155; font-size:14px; line-height:1.6;'>
                Yth. <strong>" . htmlspecialchars($recipientName) . "</strong>,
            </p>
            <p style='color:#334155; font-size:14px; line-height:1.6;'>
                Pembayaran Anda untuk tagihan <strong>" . htmlspecialchars($invoiceNo) . "</strong> sebesar <strong>Rp " . number_format($amount, 0, ',', '.') . "</strong> telah berhasil kami terima dan diverifikasi. Masa aktif keanggotaan Anda kini berstatus <strong>AKTIF</strong>.
            </p>
            <div style='background:#F8FAFC; border:1px solid #E2E8F0; border-radius:8px; padding:16px; margin:20px 0;'>
                <table style='width:100%; font-size:13px; color:#334155;'>
                    <tr>
                        <td style='padding:4px 0; color:#64748B;'>Status Transaksi:</td>
                        <td style='padding:4px 0; font-weight:700; color:#16A34A;'>LUNAS / VERIFIED</td>
                    </tr>
                    <tr>
                        <td style='padding:4px 0; color:#64748B;'>Nomor Invoice:</td>
                        <td style='padding:4px 0; font-family:monospace; font-weight:700;'>" . htmlspecialchars($invoiceNo) . "</td>
                    </tr>
                    <tr>
                        <td style='padding:4px 0; color:#64748B;'>Layanan:</td>
                        <td style='padding:4px 0;'>" . htmlspecialchars($description) . "</td>
                    </tr>
                </table>
            </div>
            " . ($receiptUrl ? "
            <div style='text-align:center; margin:24px 0;'>
                <a href='" . htmlspecialchars($receiptUrl) . "' style='background:#0B3A82; color:#FFFFFF; text-decoration:none; padding:12px 28px; font-weight:700; font-size:14px; border-radius:6px; display:inline-block;'>
                    Lihat & Cetak Kwitansi Resmi &rarr;
                </a>
            </div>" : "") . "
        ";
        return self::send($toEmail, $subject, $body, $recipientName);
    }

    /**
     * Wrap body in full branded HTML template
     */
    private static function wrapTemplate(string $title, string $content, string $name = ''): string {
        $year = date('Y');
        return "
        <!DOCTYPE html>
        <html lang='id'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>" . htmlspecialchars($title) . "</title>
        </head>
        <body style='margin:0; padding:0; background:#F1F5F9; font-family:-apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Helvetica, Arial, sans-serif;'>
            <table width='100%' cellpadding='0' cellspacing='0' style='background:#F1F5F9; padding:30px 15px;'>
                <tr>
                    <td align='center'>
                        <table width='100%' cellpadding='0' cellspacing='0' style='max-width:580px; background:#FFFFFF; border-radius:12px; overflow:hidden; box-shadow:0 4px 16px rgba(15,23,42,0.06); border:1px solid #E2E8F0;'>
                            <!-- Header -->
                            <tr>
                                <td style='background:#0F172A; padding:24px 30px; border-bottom:4px solid #0284C7;'>
                                    <table width='100%' cellpadding='0' cellspacing='0'>
                                        <tr>
                                            <td>
                                                <div style='color:#FFFFFF; font-size:17px; font-weight:800; letter-spacing:0.5px;'>INDONESIA NEUROSCIENCE INSTITUTE</div>
                                                <div style='color:#94A3B8; font-size:11.5px; margin-top:2px;'>Advancing Neuroscience for a Healthier Indonesia</div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <!-- Content -->
                            <tr>
                                <td style='padding:32px 30px;'>
                                    {$content}
                                </td>
                            </tr>
                            <!-- Footer -->
                            <tr>
                                <td style='background:#F8FAFC; padding:20px 30px; border-top:1px solid #E2E8F0; text-align:center;'>
                                    <p style='color:#64748B; font-size:11.5px; margin:0 0 6px 0; line-height:1.4;'>
                                        &copy; {$year} Indonesia Neuroscience Institute (INI). Hak Cipta Dilindungi.<br>
                                        Sekretariat Pusat: Jakarta, Indonesia | Website: <a href='https://www.ini.or.id' style='color:#0284C7; text-decoration:none;'>www.ini.or.id</a>
                                    </p>
                                    <p style='color:#94A3B8; font-size:10.5px; margin:0;'>
                                        Email otomatis dari sistem informasi terpadu INI. Jangan membalas email ini secara langsung.
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </body>
        </html>
        ";
    }
}
