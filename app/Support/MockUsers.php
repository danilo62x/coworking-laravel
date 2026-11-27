<?php

namespace App\Support;

/**
 * Mock authentication (mirrors coworking/react stores/auth.ts).
 *
 * Any non-empty email/password logs in. A suggested demo account
 * (gestor@coworking.com / demo123) is shown on the login screen.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'gestor@coworking.com';
    public const DEMO_PASSWORD = 'demo123';

    /**
     * @return array<string,mixed>|null
     */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $isDemo = $email === self::DEMO_EMAIL;
        $handle = explode('@', $email)[0] ?: 'Gestor';
        $raw = trim(preg_replace('/[._-]/', ' ', $handle)) ?: 'Gestor';
        $name = $isDemo ? 'Marina Costa' : ucfirst($raw);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Gestora',
            'phone' => '+55 11 98800-3001',
            'unit' => 'Hub Coworking — Paulista',
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Gestora',
            'phone' => '',
            'unit' => 'Meu coworking',
        ];
    }
}
