<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilParoki extends Model
{
    use HasFactory;

    protected $table = 'profil_paroki';

    protected $fillable = [
        'nama_paroki',
        'keuskupan',
        'pelindung',
        'pesta_nama',
        'alamat',
        'kelurahan',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
        'telepon',
        'email',
        'whatsapp',
        'google_maps_embed',
        'latitude',
        'longitude',
        'deskripsi_singkat',
        'sambutan_pastor',
        'visi',
        'misi',
        'foto_gereja_utama',
    ];

    /**
     * Get clean normalized WhatsApp number with 62 country code.
     */
    public function getWhatsappNormalizedAttribute(): string
    {
        $raw = $this->whatsapp ?? '081234567890';
        $number = preg_replace('/[^0-9]/', '', $raw);

        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        } elseif (!str_starts_with($number, '62')) {
            $number = '62' . $number;
        }

        return $number;
    }

    /**
     * Get direct interactive WhatsApp link with prefilled greeting.
     */
    public function getWhatsappLinkAttribute(): string
    {
        $text = urlencode('Halo Sekretariat Paroki Santo Paulus Wonosobo, saya ingin bertanya...');
        return "https://wa.me/{$this->whatsapp_normalized}?text={$text}";
    }

    /**
     * Get short address for compact headers/topbars.
     */
    public function getAlamatSingkatAttribute(): string
    {
        return 'Jl. Pemuda No. 10, Wonosobo Timur';
    }
}

