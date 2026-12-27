<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Utilitas format konten: tanggal Indonesia, blok isi, daftar baris, dan metadata artikel.
 */
class ContentFormatter
{
    /**
     * @var array<int, string>
     */
    private const MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    /**
     * @var array<int, string>
     */
    private const MONTHS_SHORT = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    /**
     * @return array{date: string, date_short: string, date_iso: string, day: string, month_year: string}
     */
    public static function dateParts(CarbonInterface|string|null $date): array
    {
        if ($date === null || $date === '') {
            return [
                'date' => '',
                'date_short' => '',
                'date_iso' => '',
                'day' => '',
                'month_year' => '',
            ];
        }

        $carbon = $date instanceof CarbonInterface ? $date : Carbon::parse($date);
        $month = self::MONTHS[(int) $carbon->format('n')];
        $monthShort = self::MONTHS_SHORT[(int) $carbon->format('n')];

        return [
            'date' => $carbon->format('d').' '.$month.' '.$carbon->format('Y'),
            'date_short' => $carbon->format('d').' '.$monthShort.' '.$carbon->format('Y'),
            'date_iso' => $carbon->format('Y-m-d'),
            'day' => $carbon->format('d'),
            'month_year' => $month.' '.$carbon->format('Y'),
        ];
    }

    public static function todayLong(): string
    {
        $now = now();
        $days = [
            0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
            4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu',
        ];

        return $days[$now->dayOfWeek].', '.$now->format('d').' '.self::MONTHS[(int) $now->format('n')].' '.$now->format('Y');
    }

    /**
     * Format teks body berita/pengumuman menjadi blok yang dirender x-body-blocks.
     * Sintaks: "## Judul" untuk subjudul, "> Kutipan — Atribusi" untuk kutipan,
     * baris lain menjadi paragraf.
     *
     * @return array<int, array<string, string>>
     */
    public static function bodyToBlocks(?string $text): array
    {
        $blocks = [];
        $text = str_replace(["\r\n", "\r"], "\n", (string) $text);

        foreach (explode("\n", $text) as $rawLine) {
            $line = trim($rawLine);

            if ($line === '') {
                continue;
            }

            if (Str::startsWith($line, '## ')) {
                $blocks[] = ['type' => 'heading', 'text' => trim(substr($line, 3))];
            } elseif (Str::startsWith($line, '# ')) {
                $blocks[] = ['type' => 'heading', 'text' => trim(substr($line, 2))];
            } elseif (Str::startsWith($line, '> ')) {
                $quote = self::parseQuote(trim(substr($line, 2)));
                $blocks[] = array_filter([
                    'type' => 'quote',
                    'text' => $quote['text'],
                    'attribution' => $quote['attribution'],
                ], fn ($value) => $value !== null && $value !== '');
            } else {
                $blocks[] = ['type' => 'paragraph', 'text' => $line];
            }
        }

        return $blocks;
    }

    /**
     * Kebalikan bodyToBlocks: susun teks dari blok data (untuk seeder).
     *
     * @param  array<int, array<string, mixed>>  $blocks
     */
    public static function blocksToBody(array $blocks): string
    {
        $lines = [];

        foreach ($blocks as $block) {
            $type = $block['type'] ?? 'paragraph';
            $text = trim((string) ($block['text'] ?? ''));

            if ($type === 'heading') {
                $lines[] = '## '.$text;
            } elseif ($type === 'quote') {
                $attribution = trim((string) ($block['attribution'] ?? ''));
                $lines[] = '> '.$text.($attribution !== '' ? ' — '.$attribution : '');
            } else {
                $lines[] = $text;
            }
        }

        return implode("\n", $lines);
    }

    /**
     * Format teks body artikel menjadi sections (heading, paragraphs, quote opsional).
     * Sintaks: "## Subjudul" memulai section baru, "> Kutipan — Atribusi" untuk kutipan.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function bodyToSections(?string $text, string $fallbackHeading = 'Pembahasan'): array
    {
        $sections = [];
        $currentIndex = null;
        $text = str_replace(["\r\n", "\r"], "\n", (string) $text);

        foreach (explode("\n", $text) as $rawLine) {
            $line = trim($rawLine);

            if ($line === '') {
                continue;
            }

            if (Str::startsWith($line, '## ') || Str::startsWith($line, '# ')) {
                $heading = trim(Str::startsWith($line, '## ') ? substr($line, 3) : substr($line, 2));
                $sections[] = ['heading' => $heading !== '' ? $heading : $fallbackHeading, 'paragraphs' => []];
                $currentIndex = array_key_last($sections);

                continue;
            }

            if ($currentIndex === null) {
                $sections[] = ['heading' => 'Pendahuluan', 'paragraphs' => []];
                $currentIndex = array_key_last($sections);
            }

            if (Str::startsWith($line, '> ')) {
                $quote = self::parseQuote(trim(substr($line, 2)));

                if ($quote['text'] !== '') {
                    $sections[$currentIndex]['quote'] = array_filter([
                        'text' => $quote['text'],
                        'attribution' => $quote['attribution'],
                    ], fn ($value) => $value !== null && $value !== '');
                }

                continue;
            }

            $sections[$currentIndex]['paragraphs'][] = $line;
        }

        $sections = array_values(array_filter(
            $sections,
            fn (array $section): bool => $section['paragraphs'] !== [] || ! empty($section['quote']) || $section['heading'] !== ''
        ));

        if ($sections === [] && trim($text) !== '') {
            return [[
                'heading' => $fallbackHeading,
                'paragraphs' => self::paragraphs($text),
            ]];
        }

        return $sections;
    }

    /**
     * Kebalikan bodyToSections untuk seeder.
     *
     * @param  array<int, array<string, mixed>>  $sections
     */
    public static function sectionsToBody(array $sections): string
    {
        $blocks = [];

        foreach ($sections as $section) {
            $blocks[] = '## '.trim((string) ($section['heading'] ?? 'Pembahasan'));

            foreach (($section['paragraphs'] ?? []) as $paragraph) {
                $blocks[] = trim((string) $paragraph);
            }

            if (! empty($section['quote']['text'])) {
                $attribution = trim((string) ($section['quote']['attribution'] ?? ''));
                $blocks[] = '> '.trim((string) $section['quote']['text']).($attribution !== '' ? ' — '.$attribution : '');
            }
        }

        return implode("\n", $blocks);
    }

    /**
     * @return array{text: string, attribution: ?string}
     */
    private static function parseQuote(string $quote): array
    {
        $parts = preg_split('/\s+[—–]\s+|\s+--\s+/u', $quote, 2) ?: [$quote];
        $text = trim($parts[0] ?? '');
        $attribution = isset($parts[1]) ? trim($parts[1]) : null;

        return [
            'text' => $text,
            'attribution' => $attribution === '' ? null : $attribution,
        ];
    }

    /**
     * Pecah teks menjadi paragraf berdasarkan baris kosong.
     *
     * @return array<int, string>
     */
    public static function paragraphs(?string $text): array
    {
        $text = trim(str_replace(["\r\n", "\r"], "\n", (string) $text));

        if ($text === '') {
            return [];
        }

        $parts = preg_split('/\n\s*\n/u', $text) ?: [$text];

        return array_values(array_filter(array_map(
            fn (string $part): string => trim(preg_replace('/\s*\n\s*/u', ' ', $part) ?? $part),
            $parts
        ), fn (string $part): bool => $part !== ''));
    }

    /**
     * @return array<int, string>
     */
    public static function lines(?string $text): array
    {
        $text = str_replace(["\r\n", "\r"], "\n", (string) $text);

        return array_values(array_filter(array_map('trim', explode("\n", $text)), fn (string $line): bool => $line !== ''));
    }

    /**
     * Parse teks "Intro: ..." diikuti daftar item per baris.
     *
     * @return array{title: string, intro: string, items: array<int, string>}
     */
    public static function introItems(?string $text, string $title, string $defaultIntro = ''): array
    {
        $intro = null;
        $items = [];

        foreach (self::lines($text) as $line) {
            if (preg_match('/^(intro|pengantar)\s*:\s*(.*)$/iu', $line, $matches)) {
                $intro = trim($matches[2]);

                continue;
            }

            $items[] = $line;
        }

        return [
            'title' => $title,
            'intro' => $intro ?? $defaultIntro,
            'items' => $items,
        ];
    }

    /**
     * Parse baris "Label: Nilai" dan baris "Catatan: ..." untuk jadwal layanan.
     *
     * @return array{title: string, items: array<int, array{label: string, value: string}>, note: string}
     */
    public static function schedule(?string $text, string $title = 'Jadwal Layanan'): array
    {
        $items = [];
        $note = '';

        foreach (self::lines($text) as $line) {
            if (preg_match('/^(catatan|note)\s*:\s*(.*)$/iu', $line, $matches)) {
                $note = trim($matches[2]);

                continue;
            }

            $parts = preg_split('/\s*[:=]\s*/u', $line, 2);

            if ($parts !== false && count($parts) === 2) {
                $items[] = ['label' => trim($parts[0]), 'value' => trim($parts[1])];
            } else {
                $items[] = ['label' => 'Keterangan', 'value' => $line];
            }
        }

        return [
            'title' => $title,
            'items' => $items,
            'note' => $note,
        ];
    }

    /**
     * Parse kontak tiga baris: nama/personel, telepon, email.
     *
     * @return array{title: string, person: string, phone: string, phone_href: string, email: string, email_href: string}
     */
    public static function contact(?string $text): array
    {
        $lines = self::lines($text);
        $email = '';
        $phone = '';
        $person = '';

        foreach ($lines as $line) {
            if ($email === '' && filter_var($line, FILTER_VALIDATE_EMAIL)) {
                $email = $line;
            } elseif ($phone === '' && preg_match('/^[+()\d\s.-]{6,}$/', $line)) {
                $phone = $line;
            } elseif ($person === '') {
                $person = $line;
            }
        }

        if ($person === '') {
            $person = 'Koordinator Layanan Bantuan Hukum';
        }

        return [
            'title' => 'Kontak Layanan',
            'person' => $person,
            'phone' => $phone,
            'phone_href' => self::phoneHref($phone),
            'email' => $email,
            'email_href' => $email !== '' ? 'mailto:'.$email : '#',
        ];
    }

    public static function phoneHref(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone) ?? '';

        if ($digits === '') {
            return '#';
        }

        if (Str::startsWith($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        if (! Str::startsWith($digits, '62') && ! Str::startsWith($digits, '1')) {
            // Nomor lokal tanpa kode negara; biarkan apa adanya dengan awalan +.
        }

        return '+'.$digits;
    }

    public static function excerpt(?string $excerpt, string $body, int $limit = 180): string
    {
        if (filled($excerpt)) {
            return trim((string) $excerpt);
        }

        $plain = self::plainBody($body);

        return Str::limit($plain, $limit);
    }

    public static function plainBody(string $body): string
    {
        $lines = [];

        foreach (self::lines($body) as $line) {
            $line = preg_replace('/^(##?|>)\s*/u', '', $line) ?? $line;
            $parts = preg_split('/\s+[—–]\s+|\s+--\s+/u', $line, 2);
            $lines[] = trim($parts[0] ?? $line);
        }

        return trim(implode(' ', $lines));
    }

    public static function readingTime(string $body): string
    {
        $plain = self::plainBody($body);
        $words = preg_match_all('/[\p{L}\p{N}]+/u', $plain) ?: 0;
        $minutes = max(1, (int) ceil($words / 180));

        return $minutes.' menit membaca';
    }

    public static function initials(?string $name): string
    {
        $words = preg_split('/\s+/u', trim((string) $name)) ?: [];
        $initials = '';

        foreach ($words as $word) {
            $clean = preg_replace('/[^\p{L}\p{N}]/u', '', $word);

            if ($clean !== '') {
                $initials .= mb_strtoupper(mb_substr($clean, 0, 1));
            }

            if (mb_strlen($initials) >= 2) {
                break;
            }
        }

        return $initials !== '' ? $initials : 'ST';
    }
}
