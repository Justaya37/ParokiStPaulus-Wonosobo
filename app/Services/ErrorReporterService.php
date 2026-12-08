<?php

namespace App\Services;

use App\Models\ErrorLog;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class ErrorReporterService
{
    /**
     * Report an unhandled exception into error_logs database table,
     * laravel.log file, and optional external Webhook notification.
     */
    public static function report(Throwable $e): void
    {
        // Abaikan validasi form atau kegagalan auth standar agar tidak mencemari log error server
        if ($e instanceof ValidationException || $e instanceof AuthenticationException) {
            return;
        }

        $level = ($e instanceof NotFoundHttpException) ? 'WARNING' : 'ERROR';

        // 1. Catat ke file storage/logs/laravel.log
        try {
            Log::error("[ErrorReporterService] " . $e->getMessage(), [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'url' => request()?->fullUrl(),
            ]);
        } catch (Throwable $logEx) {
            // Ignore failure on file logger
        }

        // 2. Simpan ke database error_logs (dibungkus try-catch agar tidak menyebabkan loop jika DB offline)
        $errorLog = null;
        try {
            if (Schema::hasTable('error_logs')) {
                $errorLog = ErrorLog::create([
                    'level' => $level,
                    'exception_class' => get_class($e),
                    'message' => $e->getMessage() ?: '(Tidak ada pesan pengecualian / Exception message kosong)',
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'url' => request()?->fullUrl() ?? 'CLI/Console',
                    'method' => request()?->method() ?? 'CLI',
                    'user_id' => auth()->id(),
                    'ip_address' => request()?->ip() ?? '127.0.0.1',
                    'stack_trace' => $e->getTraceAsString(),
                    'is_resolved' => false,
                    'created_at' => now(),
                ]);
            }
        } catch (Throwable $dbEx) {
            // Abaikan error penyimpanan database agar tidak menyebabkan infinite error recursion
        }

        // 3. Kirim notifikasi Webhook jika dikonfigurasi (Discord, Slack, HTTP JSON endpoint)
        if ($errorLog) {
            static::dispatchWebhook($errorLog, $e);
        }
    }

    /**
     * Dispatch notification to external Webhook URL.
     */
    protected static function dispatchWebhook(ErrorLog $errorLog, Throwable $e): void
    {
        try {
            $webhookUrl = trim((string) config('services.error_report.webhook_url', ''));
            if (empty($webhookUrl) || !filter_var($webhookUrl, FILTER_VALIDATE_URL)) {
                return;
            }

            $userDesc = auth()->check() ? auth()->user()->name . ' (ID: ' . auth()->id() . ')' : 'Guest / Tidak Login';
            $time = now()->format('d/m/Y H:i:s');

            $payload = [
                // Discord format
                'content' => "🚨 **[SERVER ERROR] Website Paroki St. Paulus Wonosobo**\n"
                    . "**Level:** `{$errorLog->level}`\n"
                    . "**Exception:** `{$errorLog->exception_class}`\n"
                    . "**Pesan:** `{$errorLog->message}`\n"
                    . "**Lokasi:** `{$errorLog->file}:{$errorLog->line}`\n"
                    . "**Endpoint:** `{$errorLog->method}` `{$errorLog->url}`\n"
                    . "**Pengguna:** {$userDesc}\n"
                    . "**Waktu:** {$time}",

                // Slack format
                'text' => "🚨 [SERVER ERROR] {$errorLog->message} ({$errorLog->exception_class}) at {$errorLog->file}:{$errorLog->line} | URL: {$errorLog->url}",

                // Generic HTTP JSON payload format
                'event' => 'server_error',
                'level' => $errorLog->level,
                'exception_class' => $errorLog->exception_class,
                'message' => $errorLog->message,
                'file' => $errorLog->file,
                'line' => $errorLog->line,
                'url' => $errorLog->url,
                'method' => $errorLog->method,
                'user' => $userDesc,
                'timestamp' => now()->toIso8601String(),
            ];

            Http::timeout(3)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'User-Agent' => 'ParokiStPaulus-ErrorReporter/1.0',
                ])
                ->post($webhookUrl, $payload);
        } catch (Throwable $webhookEx) {
            // Bungkus dalam try-catch agar error pengiriman webhook tidak pernah menggagalkan eksekusi aplikasi
        }
    }
}
