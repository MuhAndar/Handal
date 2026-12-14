<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class FooterSetting extends Model
{
    protected $fillable = [
        'logo_path',
        'description',
        'explore_links',
        'contact_institution',
        'contact_address',
        'contact_email',
        'social_facebook',
        'social_instagram',
        'social_twitter',
        'social_youtube',
    ];

    protected $casts = [
        'explore_links' => 'array',
    ];

    public const CACHE_KEY = 'handal_footer_settings_v1';

    public static function defaults(): array
    {
        return [
            'logo_path' => 'img/logo_handal_shield_transparent.png',
            'description' => 'Platform resmi pemeringkatan dan asesmen keamanan digital untuk mewujudkan ekosistem sekolah yang aman.',
            'explore_links' => [
                ['label' => 'Beranda', 'url' => '/'],
                ['label' => 'Peringkat Sekolah', 'url' => '/ranking-sekolah'],
                ['label' => 'Daftar Sekolah', 'url' => '/pengajuan-akun'],
                ['label' => 'Panduan Teknis', 'url' => '#'],
            ],
            'contact_institution' => 'BBLSDM Komdigi Makassar',
            'contact_address' => 'Jl. Prof. Abdurahman Basalamah',
            'contact_email' => 'info@handalsekolah.id',
            'social_facebook' => '#',
            'social_instagram' => '#',
            'social_twitter' => '#',
            'social_youtube' => '#',
        ];
    }

    public static function current(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $defaults = self::defaults();

            if (!Schema::hasTable('footer_settings')) {
                return $defaults;
            }

            $record = self::first();
            if (!$record) {
                return $defaults;
            }

            return [
                'logo_path' => $record->logo_path ?: $defaults['logo_path'],
                'description' => $record->description ?: $defaults['description'],
                'explore_links' => !empty($record->explore_links) ? $record->explore_links : $defaults['explore_links'],
                'contact_institution' => $record->contact_institution ?: $defaults['contact_institution'],
                'contact_address' => $record->contact_address ?: $defaults['contact_address'],
                'contact_email' => $record->contact_email ?: $defaults['contact_email'],
                'social_facebook' => $record->social_facebook ?: '#',
                'social_instagram' => $record->social_instagram ?: '#',
                'social_twitter' => $record->social_twitter ?: '#',
                'social_youtube' => $record->social_youtube ?: '#',
            ];
        });
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
