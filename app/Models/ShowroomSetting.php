<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShowroomSetting extends Model
{
    use HasFactory;

    public const DEFAULT_WA = '6282298213826';

    public const LEGACY_WA = '6281234567890';

    public const DEFAULT_ADDRESS = 'Andara Motor, RT 01/RW 04, Desa Pancawati, Kecamatan Klari, Kabupaten Karawang, Jawa Barat 41371 (seberang pintu masuk Puri Kosambi)';

    public const DEFAULT_HOURS = 'Buka Setiap Hari: 08:00-18:00 WIB, Kecuali Hari Libur Nasional';

    protected $fillable = [
        'nama_showroom',
        'tagline',
        'no_whatsapp',
        'alamat',
        'jam_operasional',
        'maps_embed_url',
        'instagram_url',
        'facebook_url',
        'tiktok_url',
        'template_pesan_wa',
    ];

    /**
     * Resolve showroom settings with safe defaults when the table is empty.
     */
    public static function current(): self
    {
        $record = static::query()->first();
        if ($record instanceof self) {
            $record->applyDisplayDefaults();

            return $record;
        }

        return new self([
            'nama_showroom' => 'Andara Motor',
            'tagline' => 'Showroom Motor Bekas Berkualitas & Transparan',
            'no_whatsapp' => self::DEFAULT_WA,
            'alamat' => self::DEFAULT_ADDRESS,
            'jam_operasional' => self::DEFAULT_HOURS,
            'template_pesan_wa' => 'Halo Andara Motor, saya tertarik dengan motor :nama (:tahun) dengan harga :harga. Apakah unit masih tersedia?',
        ]);
    }

    /**
     * Normalize legacy placeholder strings when rendering public views.
     */
    private function applyDisplayDefaults(): void
    {
        $cleanWa = preg_replace('/\D+/', '', (string) $this->no_whatsapp);
        if ($cleanWa === '' || $cleanWa === self::LEGACY_WA) {
            $this->no_whatsapp = self::DEFAULT_WA;
        }

        if (! $this->nama_showroom) {
            $this->nama_showroom = 'Andara Motor';
        }

        $rawAlamat = (string) $this->alamat;
        if ($rawAlamat === '' || str_contains($rawAlamat, 'Andara Raya No. 88')) {
            $this->alamat = self::DEFAULT_ADDRESS;
        }

        $rawJam = (string) $this->jam_operasional;
        if ($rawJam === '' || str_contains($rawJam, 'Senin - Sabtu')) {
            $this->jam_operasional = self::DEFAULT_HOURS;
        }
    }

    /**
     * Return digits-only WhatsApp number ready for wa.me links.
     */
    public function formattedWhatsapp(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->no_whatsapp);

        if ($digits === '' || $digits === self::LEGACY_WA) {
            return self::DEFAULT_WA;
        }

        return $digits;
    }

    /**
     * Return general inquiry WhatsApp URL.
     */
    public function generalWhatsappUrl(): string
    {
        $name = $this->nama_showroom ?: 'Andara Motor';
        $text = urlencode("Halo {$name}, saya ingin menanyakan stok motor bekas yang tersedia.");

        return 'https://wa.me/'.$this->formattedWhatsapp().'?text='.$text;
    }

    /**
     * Return safe Google Maps embed URL or default Karawang showroom embed.
     */
    public function safeMapsEmbedUrl(): string
    {
        $embed = trim((string) $this->maps_embed_url);
        if (str_starts_with($embed, 'https://')) {
            $host = strtolower((string) parse_url($embed, PHP_URL_HOST));
            if (in_array($host, ['www.google.com', 'maps.google.com', 'google.com'], true)) {
                return $embed;
            }
        }

        return 'https://maps.google.com/maps?q=Desa+Pancawati,+Kecamatan+Klari,+Kabupaten+Karawang,+Jawa+Barat+41371&t=&z=15&ie=UTF8&iwloc=&output=embed';
    }

    /**
     * Return external Google Maps link based on showroom address.
     */
    public function externalMapsUrl(): string
    {
        $query = urlencode($this->alamat ?: 'Andara Motor Pancawati Klari Karawang');

        return "https://www.google.com/maps/search/?api=1&query={$query}";
    }

    /**
     * Return configured social media entries with HTTPS links.
     *
     * @return list<array{label: string, url: string}>
     */
    public function socialLinks(): array
    {
        $candidates = [
            ['label' => 'Instagram', 'url' => (string) $this->instagram_url],
            ['label' => 'Facebook', 'url' => (string) $this->facebook_url],
            ['label' => 'TikTok', 'url' => (string) $this->tiktok_url],
        ];

        return array_values(array_filter(
            $candidates,
            static fn (array $item): bool => $item['url'] !== '' && str_starts_with($item['url'], 'https://')
        ));
    }
}
