<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class TelegramSecurityAlert
{
    public static function sendAdminLoginAlert(User $user, Request $request): void
    {
        $token = trim((string) config('services.telegram.bot_token', ''));
        $chatId = trim((string) config('services.telegram.security_chat_id', ''));

        if ($token === '' || $chatId === '') {
            return;
        }

        $ip = self::resolveClientIp($request);
        $timestamp = now('Asia/Muscat')->format('Y-m-d H:i:s \+04 (\A\s\i\a/\M\u\s\c\a\t)');
        $userAgent = mb_strimwidth((string) ($request->userAgent() ?? 'Unknown device'), 0, 180, '...');
        $host = $request->getHost();

        $message = implode("\n", [
            '<b>Security Alert: Admin Portal Sign-In</b>',
            '',
            '<b>Account:</b> ' . e($user->name) . ' (' . e($user->email) . ')',
            '<b>Role:</b> ' . e($user->roleLabel()),
            '<b>Portal:</b> ' . e($host),
            '<b>IP Address:</b> <code>' . e($ip) . '</code>',
            '<b>Time:</b> ' . e($timestamp),
            '<b>Device:</b> ' . e($userAgent),
        ]);

        try {
            $response = Http::timeout(4)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ]);

            if ($response->failed()) {
                Log::warning('Telegram admin login alert failed.', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }
        } catch (Throwable $exception) {
            Log::warning('Telegram admin login alert threw an exception.', [
                'message' => $exception->getMessage(),
            ]);
        }
    }

    private static function resolveClientIp(Request $request): string
    {
        $cfIp = trim((string) $request->header('CF-Connecting-IP', ''));
        if ($cfIp !== '' && filter_var($cfIp, FILTER_VALIDATE_IP)) {
            return $cfIp;
        }

        $forwardedFor = trim((string) $request->header('X-Forwarded-For', ''));
        if ($forwardedFor !== '') {
            foreach (explode(',', $forwardedFor) as $candidate) {
                $ip = trim($candidate);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }

        return (string) ($request->ip() ?? 'unknown');
    }
}
