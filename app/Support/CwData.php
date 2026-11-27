<?php

namespace App\Support;

/**
 * Canonical mock data for the coworking / space-management template — mirrors
 * coworking/react src/data/{mock,types,query}.ts.
 *
 * Raw values (space names, prices, member names) live here; human labels render
 * via the JS i18n bundle (space types, statuses, plan tiers, amenities). The
 * resolved arrays are serialized into the page (window.CW) so the Alpine stores
 * (cw-space: spaces/reservations/members/plans/invoices) read the same source.
 */
class CwData
{
    /** Curated Unsplash sets (IDs verificados). */
    private static array $OFFICE = [
        '1497366216548-37526070297c', '1553877522-43269d4ea984', '1522202176988-66273c2fd55f',
        '1542744173-8e7e53415bb0', '1454165804606-c3d57bc86b40', '1519389950473-47ba0277781c',
        '1600880292203-757bb62b4baf', '1527192491265-7e15c55b1ed2', '1497215842964-222b430dc094',
        '1606857521015-7f9fcf423740', '1581091226825-a6a2a5aee158', '1507679799987-c73779587ccf',
        '1517245386807-bb43f82c33c4', '1552664730-d307ca884978',
    ];
    private static array $PEOPLE = [
        '1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d',
        '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2',
    ];

    private static function imgHash(string $s): int
    {
        $h = 0;
        for ($i = 0; $i < strlen($s); $i++) {
            $h = (($h * 31 + ord($s[$i])) & 0xFFFFFFFF);
        }
        return abs($h);
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    /** Deterministic image URL for a space/coworking photo (Unsplash office set). */
    public static function spaceImage(string $seed, int $w = 1000, int $h = 700): string
    {
        $ids = self::$OFFICE;
        return self::unsplash($ids[self::imgHash('cw-' . $seed) % count($ids)], $w, $h);
    }

    private static function av(string $seed): string
    {
        $ids = self::$PEOPLE;
        return self::unsplash($ids[self::imgHash('cw-mb-' . $seed) % count($ids)], 120, 120);
    }

    /** Public accessor for views (testimonials / team member avatars). */
    public static function memberAv(string $seed): string
    {
        return self::av($seed);
    }

    /** ISO datetime relative to "today" so the dashboard/agenda always look live. */
    private static function atTime(int $dayOffset, int $hour, int $minute = 0): string
    {
        $d = new \DateTime('now');
        $d->modify("{$dayOffset} day");
        $d->setTime($hour, $minute, 0);

        // Mirror JS new Date().toISOString() — UTC Z form.
        return gmdate('Y-m-d\TH:i:s.000\Z', $d->getTimestamp());
    }

    private static function endAt(string $startIso, int $hours): string
    {
        $t = strtotime($startIso) + $hours * 3600;

        return gmdate('Y-m-d\TH:i:s.000\Z', $t);
    }

    // ── Plans ──────────────────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function plans(): array
    {
        return [
            ['id' => 1, 'tier' => 'day-pass', 'name' => 'Day Pass', 'price' => 69, 'priceUnit' => 'dia', 'credits' => 1, 'benefits' => ['hotDesk', 'wifi', 'coffee', 'lounge'], 'featured' => false],
            ['id' => 2, 'tier' => 'flex', 'name' => 'Flex', 'price' => 549, 'priceUnit' => 'mes', 'credits' => 10, 'benefits' => ['hotDesk', 'wifi', 'coffee', 'lounge', 'meetingHours', 'lockers'], 'featured' => true],
            ['id' => 3, 'tier' => 'fixo', 'name' => 'Mesa Fixa', 'price' => 899, 'priceUnit' => 'mes', 'credits' => 30, 'benefits' => ['fixedDesk', 'wifi', 'coffee', 'lounge', 'meetingHours', 'lockers', 'mail', 'support24'], 'featured' => false],
            ['id' => 4, 'tier' => 'dedicado', 'name' => 'Sala Dedicada', 'price' => 2490, 'priceUnit' => 'mes', 'credits' => 80, 'benefits' => ['privateOffice', 'wifi', 'coffee', 'lounge', 'meetingHours', 'lockers', 'mail', 'support24', 'parking', 'phoneBooth'], 'featured' => false],
        ];
    }

    public static function planById(?int $id): ?array
    {
        if ($id === null) {
            return null;
        }
        foreach (self::plans() as $p) {
            if ($p['id'] === $id) {
                return $p;
            }
        }

        return null;
    }

    // ── Spaces ─────────────────────────────────────────────────────────────

    private const AMEN_DESK = ['wifi', 'coffee', 'power', 'lounge'];
    private const AMEN_FIXED = ['wifi', 'coffee', 'power', 'lounge', 'locker', 'monitor'];
    private const AMEN_MEETING = ['wifi', 'tv', 'whiteboard', 'video', 'coffee', 'ac'];
    private const AMEN_PRIVATE = ['wifi', 'power', 'locker', 'ac', 'phoneBooth', 'whiteboard'];
    private const AMEN_AUDIT = ['wifi', 'projector', 'sound', 'stage', 'ac', 'catering'];

    private static function descFor(string $type): string
    {
        return match ($type) {
            'mesa-flex' => 'Estação de trabalho compartilhada com acesso a toda a estrutura do espaço.',
            'mesa-fixa' => 'Mesa exclusiva com armário próprio e monitor, sempre reservada para você.',
            'sala-reuniao' => 'Sala equipada com TV, quadro branco e videoconferência para encontros produtivos.',
            'sala-privativa' => 'Escritório fechado para sua equipe, com privacidade e infraestrutura completa.',
            'auditorio' => 'Espaço amplo para eventos, palestras e workshops com som e projeção profissionais.',
            default => '',
        };
    }

    /** @return list<array<string,mixed>> */
    public static function spaces(): array
    {
        $list = [];
        $id = 0;

        // 16 flex desks (térreo open space)
        for ($i = 1; $i <= 16; $i++) {
            $id++;
            $status = $i % 7 === 0 ? 'manutencao' : ($i % 3 === 0 ? 'reservado' : ($i % 2 === 0 ? 'ocupado' : 'livre'));
            $list[] = [
                'id' => $id,
                'slug' => 'mesa-flex',
                'name' => 'Mesa Flex '.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'type' => 'mesa-flex',
                'capacity' => 1,
                'price' => 18,
                'priceUnit' => 'hora',
                'description' => self::descFor('mesa-flex'),
                'photos' => [self::spaceImage('flex-1'), self::spaceImage('flex-2'), self::spaceImage('flex-3')],
                'amenities' => self::AMEN_DESK,
                'status' => $status,
                'floor' => 'Térreo',
            ];
        }

        // 8 fixed desks (1º andar)
        for ($i = 1; $i <= 8; $i++) {
            $id++;
            $status = $i % 4 === 0 ? 'manutencao' : ($i % 2 === 0 ? 'ocupado' : ($i % 3 === 0 ? 'reservado' : 'livre'));
            $list[] = [
                'id' => $id,
                'slug' => 'mesa-fixa',
                'name' => 'Mesa Fixa '.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'type' => 'mesa-fixa',
                'capacity' => 1,
                'price' => 120,
                'priceUnit' => 'dia',
                'description' => self::descFor('mesa-fixa'),
                'photos' => [self::spaceImage('fixa-1'), self::spaceImage('fixa-2'), self::spaceImage('fixa-3')],
                'amenities' => self::AMEN_FIXED,
                'status' => $status,
                'floor' => '1º andar',
            ];
        }

        // 4 meeting rooms (1º andar)
        $meetingCaps = [6, 8, 12, 4];
        $meetingNames = ['Atlântico', 'Pacífico', 'Índico', 'Ártico'];
        for ($i = 0; $i < 4; $i++) {
            $id++;
            $status = $i === 1 ? 'ocupado' : ($i === 2 ? 'reservado' : ($i === 3 ? 'manutencao' : 'livre'));
            $list[] = [
                'id' => $id,
                'slug' => 'sala-reuniao',
                'name' => 'Sala de Reunião '.$meetingNames[$i],
                'type' => 'sala-reuniao',
                'capacity' => $meetingCaps[$i],
                'price' => 90,
                'priceUnit' => 'hora',
                'description' => self::descFor('sala-reuniao'),
                'photos' => [self::spaceImage('meet-1'), self::spaceImage('meet-2'), self::spaceImage('meet-3')],
                'amenities' => self::AMEN_MEETING,
                'status' => $status,
                'floor' => '1º andar',
            ];
        }

        // 4 private offices (2º andar)
        $privCaps = [4, 6, 8, 10];
        for ($i = 0; $i < 4; $i++) {
            $id++;
            $status = $i === 0 ? 'ocupado' : ($i === 3 ? 'reservado' : 'livre');
            $list[] = [
                'id' => $id,
                'slug' => 'sala-privativa',
                'name' => 'Sala Privativa '.($i + 1).'0'.($i + 1),
                'type' => 'sala-privativa',
                'capacity' => $privCaps[$i],
                'price' => 320,
                'priceUnit' => 'dia',
                'description' => self::descFor('sala-privativa'),
                'photos' => [self::spaceImage('priv-1'), self::spaceImage('priv-2'), self::spaceImage('priv-3')],
                'amenities' => self::AMEN_PRIVATE,
                'status' => $status,
                'floor' => '2º andar',
            ];
        }

        // 1 auditorium (2º andar)
        $id++;
        $list[] = [
            'id' => $id,
            'slug' => 'auditorio',
            'name' => 'Auditório Horizonte',
            'type' => 'auditorio',
            'capacity' => 80,
            'price' => 480,
            'priceUnit' => 'hora',
            'description' => self::descFor('auditorio'),
            'photos' => [self::spaceImage('audi-1'), self::spaceImage('audi-2'), self::spaceImage('audi-3')],
            'amenities' => self::AMEN_AUDIT,
            'status' => 'livre',
            'floor' => '2º andar',
        ];

        return $list;
    }

    public static function spaceById(?int $id): ?array
    {
        if ($id === null) {
            return null;
        }
        foreach (self::spaces() as $s) {
            if ($s['id'] === $id) {
                return $s;
            }
        }

        return null;
    }

    public static function spaceBySlug(string $slug): ?array
    {
        foreach (self::spaces() as $s) {
            if ($s['slug'] === $slug) {
                return $s;
            }
        }

        return null;
    }

    /** @return list<string> */
    public static function spaceTypesOrder(): array
    {
        return ['mesa-flex', 'mesa-fixa', 'sala-reuniao', 'sala-privativa', 'auditorio'];
    }

    /** Representative "type" cards for the public /espacos grid. @return list<array<string,mixed>> */
    public static function spaceTypes(): array
    {
        $spaces = self::spaces();
        $out = [];
        foreach (self::spaceTypesOrder() as $type) {
            $sample = null;
            $count = 0;
            foreach ($spaces as $s) {
                if ($s['type'] === $type) {
                    $sample ??= $s;
                    $count++;
                }
            }
            if (! $sample) {
                continue;
            }
            $out[] = [
                'type' => $type,
                'slug' => $type,
                'capacity' => $sample['capacity'],
                'price' => $sample['price'],
                'priceUnit' => $sample['priceUnit'],
                'amenities' => $sample['amenities'],
                'photos' => $sample['photos'],
                'count' => $count,
            ];
        }

        return $out;
    }

    // ── Members ──────────────────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function members(): array
    {
        // name, company, planId, statusIndex (0 ativo,1 inadimplente,2 pausado)
        $names = [
            ['Marina Costa', 'Studio Bossa', 2, 0],
            ['Rafael Andrade', 'Andrade Dev', 3, 0],
            ['Juliana Reis', 'Freelancer', 1, 0],
            ['Bruno Cardoso', 'Northwind', 2, 0],
            ['Carla Nunes', 'Pixel & Co', 3, 1],
            ['Diego Martins', 'Lumina Labs', 4, 0],
            ['Elaine Souza', 'Souza Contábil', 2, 0],
            ['Felipe Ramos', 'Ramos Jurídico', 3, 0],
            ['Gabriela Lima', 'Freelancer', 1, 2],
            ['Henrique Alves', 'Alves Arquitetura', 4, 0],
            ['Isabela Moraes', 'Moraes Design', 2, 0],
            ['João Pedro', 'JP Consultoria', 2, 1],
            ['Larissa Pinto', 'Pinto Mídia', 1, 0],
            ['Marcos Vieira', 'Vieira Tech', 3, 0],
            ['Natália Rocha', 'Rocha & Filhos', 4, 0],
            ['Otávio Dias', 'Freelancer', 1, 0],
            ['Patrícia Gomes', 'Gomes Marketing', 2, 0],
            ['Quitéria Barros', 'Barros Studio', 2, 2],
            ['Ricardo Teixeira', 'Teixeira Law', 3, 0],
            ['Sofia Mendes', 'Mendes Creative', 2, 0],
            ['Tiago Fernandes', 'Fernandes IT', 3, 1],
            ['Úrsula Campos', 'Campos Consult', 4, 0],
            ['Vinícius Lopes', 'Freelancer', 1, 0],
            ['Wanessa Cunha', 'Cunha Brand', 2, 0],
        ];
        $statuses = ['ativo', 'inadimplente', 'pausado'];

        $out = [];
        foreach ($names as $i => [$name, $company, $planId, $statusIdx]) {
            $id = $i + 1;
            $since = new \DateTime('now');
            $since->modify('-'.((($i * 3) % 28) + 1).' month');
            $plan = self::planById($planId);
            $credits = max(0, $plan['credits'] - (($i * 5) % ($plan['credits'] + 1)));

            $emailHandle = preg_replace('/\s+/', '.', mb_strtolower(self::stripAccents($name)));
            $out[] = [
                'id' => $id,
                'name' => $name,
                'email' => $emailHandle.'@mail.com',
                'phone' => '+55 11 9'.str_pad((string) (8000 + $i), 4, '0', STR_PAD_LEFT).'-'.substr((string) (1000 + $i * 7), 0, 4),
                'avatar' => self::av((string) $id),
                'planId' => $planId,
                'status' => $statuses[$statusIdx],
                'since' => $since->format('Y-m-d'),
                'credits' => $credits,
                'company' => $company,
            ];
        }

        return $out;
    }

    private static function stripAccents(string $s): string
    {
        $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);

        return $t !== false ? preg_replace('/[^a-zA-Z0-9.\s]/', '', $t) : $s;
    }

    // ── Reservations (≈30, around today) ───────────────────────────────────

    private static function resStatusByOffset(int $offset): string
    {
        if ($offset < 0) {
            return 'concluida';
        }
        if ($offset === 0) {
            return 'em-uso';
        }

        return 'confirmada';
    }

    private static function valueFor(array $space, int $hours): int
    {
        return $space['priceUnit'] === 'hora' ? $space['price'] * $hours : $space['price'];
    }

    /** @return list<array<string,mixed>> */
    public static function reservations(): array
    {
        // spaceId, memberId, dayOffset, startHour
        $plan = [
            [1, 3, -10, 9], [17, 1, -8, 10], [25, 6, -7, 9], [2, 13, -6, 14],
            [18, 4, -5, 11], [3, 16, -4, 9], [26, 10, -4, 13], [19, 7, -3, 10],
            [4, 23, -2, 15], [27, 2, -2, 9], [20, 11, -1, 10], [5, 9, -1, 16],
            [6, 1, 0, 9], [21, 4, 0, 10], [28, 6, 0, 11], [7, 13, 0, 14],
            [22, 2, 1, 9], [8, 16, 1, 13], [29, 10, 2, 10], [23, 7, 2, 14],
            [9, 19, 3, 9], [24, 1, 3, 11], [30, 14, 4, 10], [10, 20, 5, 15],
            [25, 4, 6, 9], [11, 6, 7, 13], [26, 2, 8, 10], [12, 11, 9, 14],
            [27, 19, 10, 9], [13, 16, 12, 11],
        ];

        $list = [];
        $id = 0;
        foreach ($plan as [$spaceId, $memberId, $offset, $hour]) {
            $id++;
            $space = self::spaceById($spaceId);
            $hours = ($space['type'] === 'sala-reuniao' || $space['type'] === 'auditorio') ? 2 : ($space['priceUnit'] === 'hora' ? 4 : 8);
            $start = self::atTime($offset, $hour);
            $status = self::resStatusByOffset($offset);
            if ($id === 4 || $id === 18) {
                $status = 'cancelada';
            }
            $list[] = [
                'id' => $id,
                'spaceId' => $spaceId,
                'memberId' => $memberId,
                'start' => $start,
                'end' => self::endAt($start, $hours),
                'status' => $status,
                'value' => self::valueFor($space, $hours),
                'checkedIn' => $status === 'em-uso' || $status === 'concluida',
                'notes' => '',
            ];
        }

        return $list;
    }

    // ── Invoices ───────────────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function invoices(): array
    {
        $out = [];
        foreach (self::members() as $i => $m) {
            $plan = self::planById($m['planId']);
            for ($k = 0; $k < 3; $k++) {
                $due = new \DateTime('now');
                $due->modify("-{$k} month");
                $due->setDate((int) $due->format('Y'), (int) $due->format('n'), 5);
                $status = 'paga';
                if ($k === 0) {
                    $status = $m['status'] === 'inadimplente' ? 'vencida' : (($i + 1) % 2 === 0 ? 'pendente' : 'paga');
                } elseif ($k === 1 && $m['status'] === 'inadimplente') {
                    $status = 'vencida';
                }
                $out[] = [
                    'id' => $i * 10 + $k + 1,
                    'memberId' => $m['id'],
                    'planId' => $m['planId'],
                    'dueDate' => $due->format('Y-m-d'),
                    'amount' => $plan['price'],
                    'status' => $status,
                    'reference' => $due->format('Y-m'),
                ];
            }
        }

        return $out;
    }

    // ── Dashboard period series ─────────────────────────────────────────────

    /** Occupancy % over the last 7 days + revenue (mirror OCCUPANCY_SERIES). @return array<string,mixed> */
    public static function occupancySeries(): array
    {
        return [
            'categories' => ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'],
            'occupancy' => [62, 71, 68, 84, 79, 45, 28],
            'revenue' => [3200, 4100, 3800, 5200, 4800, 2100, 1200],
        ];
    }

    // ── Derived metrics (mirror coworking/react src/data/query.ts) ──────────

    private static function ymd(string $iso): string
    {
        return substr($iso, 0, 10);
    }

    /** Featured/active space types for the home page. @return list<array<string,mixed>> */
    public static function featuredSpaceTypes(int $limit = 5): array
    {
        return array_slice(self::spaceTypes(), 0, $limit);
    }

    /** Dashboard KPI metrics (mirror computeMetrics). @return array<string,int> */
    public static function metrics(): array
    {
        $spaces = self::spaces();
        $reservations = self::reservations();
        $members = self::members();
        $invoices = self::invoices();

        $occupied = count(array_filter($spaces, fn ($s) => $s['status'] === 'ocupado' || $s['status'] === 'reservado'));
        $occupancy = count($spaces) > 0 ? (int) round(($occupied / count($spaces)) * 100) : 0;

        $activeMembers = count(array_filter($members, fn ($m) => $m['status'] === 'ativo'));

        $todayKey = (new \DateTime('now'))->format('Y-m-d');
        $todayReservations = count(array_filter(
            $reservations,
            fn ($r) => self::ymd($r['start']) === $todayKey && $r['status'] !== 'cancelada'
        ));

        $monthRef = (new \DateTime('now'))->format('Y-m');
        $invoiceRevenue = array_sum(array_map(
            fn ($i) => $i['amount'],
            array_filter($invoices, fn ($i) => $i['reference'] === $monthRef && $i['status'] === 'paga')
        ));
        $bookingRevenue = array_sum(array_map(
            fn ($r) => $r['value'],
            array_filter($reservations, fn ($r) => self::ymd($r['start']) === $todayKey && ($r['status'] === 'em-uso' || $r['status'] === 'concluida'))
        ));

        return [
            'occupancy' => $occupancy,
            'activeMembers' => $activeMembers,
            'todayReservations' => $todayReservations,
            'revenue' => (int) ($invoiceRevenue + $bookingRevenue),
        ];
    }
}
