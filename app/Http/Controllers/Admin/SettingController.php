<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use App\Support\ContentFormatter;
use App\Support\PublicShowcaseData;
use App\Support\Showcase\SiteContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SettingController extends AdminController
{
    public function edit(): View
    {
        $site = PublicShowcaseData::site();
        $hero = PublicShowcaseData::homeHero();
        $welcome = PublicShowcaseData::welcome();
        $profile = PublicShowcaseData::profile();

        $missionsText = collect($profile['missions'] ?? [])
            ->map(fn (array $mission): string => trim(($mission['title'] ?? '').' | '.($mission['description'] ?? ''), ' |'))
            ->implode("\n");

        return view('admin.settings.edit', [
            'site' => $site,
            'hero' => $hero,
            'welcome' => $welcome,
            'profile' => $profile,
            'aboutText' => implode("\n\n", $profile['about'] ?? []),
            'missionsText' => $missionsText,
        ]);
    }

    public function update(SettingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->saveSite($data);
        $this->saveHero($request, $data);
        $this->saveWelcome($request, $data);
        $this->saveProfile($data);

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan website berhasil diperbarui.');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function saveSite(array $data): void
    {
        $stored = Setting::getValue('site', []);
        $site = array_replace(SiteContent::site(), is_array($stored) ? $stored : []);

        $site['description'] = $data['footer_description'];
        $site['address'] = $data['footer_address'];
        $site['phone'] = $data['footer_phone'];
        $site['email'] = $data['footer_email'];
        $site['legal_email'] = $data['footer_legal_email'];

        Setting::putValue('site', $site);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function saveHero(SettingRequest $request, array $data): void
    {
        $stored = Setting::getValue('home_hero', []);
        $hero = array_replace([
            'eyebrow' => 'Sekolah Tinggi Hukum Lexora',
            'title' => 'Membangun Integritas, Menegakkan Keadilan.',
            'description' => '',
            'image' => 'images/perpustakaan-hukum.png',
            'image_alt' => 'Gedung Perpustakaan Hukum dan Ruang Akademik STH Lexora',
        ], is_array($stored) ? $stored : []);

        $hero['eyebrow'] = (string) ($data['hero_eyebrow'] ?? '');
        $hero['title'] = $data['hero_title'];
        $hero['description'] = $data['hero_description'];
        $hero['image_alt'] = $data['hero_image_alt'] ?? $hero['image_alt'];
        $hero['image'] = $this->updateImage($request, $hero['image'] ?? null, 'settings', 'hero_image', 'remove_hero_image');

        Setting::putValue('home_hero', $hero);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function saveWelcome(SettingRequest $request, array $data): void
    {
        $stored = Setting::getValue('welcome', []);
        $welcome = array_replace(SiteContent::welcome(), is_array($stored) ? $stored : []);

        $welcome['eyebrow'] = (string) ($data['welcome_eyebrow'] ?? '');
        $welcome['title'] = $data['welcome_title'];
        $welcome['quote'] = $data['welcome_quote'];
        $welcome['paragraph'] = $data['welcome_paragraph'];
        $welcome['name'] = $data['welcome_name'];
        $welcome['role'] = $data['welcome_role'];
        $welcome['image_alt'] = $data['welcome_image_alt'] ?? $welcome['image_alt'];
        $welcome['image'] = $this->updateImage($request, $welcome['image'] ?? null, 'settings', 'welcome_image', 'remove_welcome_image');

        Setting::putValue('welcome', $welcome);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function saveProfile(array $data): void
    {
        $stored = Setting::getValue('profile', []);
        $profile = array_replace([
            'about' => SiteContent::about(),
            'stats' => SiteContent::stats(),
            'values' => SiteContent::values(),
            'vision' => SiteContent::vision(),
            'missions' => SiteContent::missions(),
            'commitment' => SiteContent::commitment(),
        ], is_array($stored) ? $stored : []);

        $about = ContentFormatter::paragraphs($data['about']);
        $profile['about'] = $about !== [] ? $about : [$data['about']];
        $profile['vision'] = $data['vision'];
        $profile['missions'] = $this->parseMissions($data['missions']);

        Setting::putValue('profile', $profile);
    }

    /**
     * @return array<int, array{number: string, title: string, description: string}>
     */
    private function parseMissions(string $text): array
    {
        $missions = [];

        foreach ($this->toLines($text) as $line) {
            $parts = array_map('trim', explode('|', $line, 2));

            $missions[] = [
                'number' => str_pad((string) (count($missions) + 1), 2, '0', STR_PAD_LEFT),
                'title' => $parts[0] !== '' ? $parts[0] : 'Misi '.count($missions) + 1,
                'description' => $parts[1] ?? '',
            ];
        }

        return $missions !== [] ? $missions : SiteContent::missions();
    }
}
