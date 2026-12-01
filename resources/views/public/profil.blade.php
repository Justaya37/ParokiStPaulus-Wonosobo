@extends('layouts.public')

@section('title', 'Profil & Sejarah - Paroki Santo Paulus Wonosobo')

@section('content')
<!-- Page Header -->
<div style="background-color: var(--color-primary); color: var(--color-white); padding: 3.5rem 0;">
    <div class="container">
        <span class="badge-paroki badge-utama" style="margin-bottom: 0.5rem; background: rgba(255, 255, 255, 0.15); color: #fff; border-color: rgba(255, 255, 255, 0.25);">Identitas & Sejarah</span>
        <h1 style="color: var(--color-white); font-size: 2.5rem; margin-bottom: 0.5rem;">Profil & Sejarah Paroki</h1>
        <p style="color: #E2D9CF; font-size: 1.1rem; max-width: 650px;">
            Mengenal perjalanan iman, visi misi penggembalaan, dan tonggak peristiwa berdirinya Paroki Santo Paulus Wonosobo.
        </p>
    </div>
</div>

<div class="container section-py">
    <!-- Identitas Paroki -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2.5rem; margin-bottom: 4rem;">
        <div>
            <h2 style="font-size: 1.85rem; margin-bottom: 1rem;">Visi & Misi Pastoral</h2>
            <div class="card-paroki" style="margin-bottom: 1.5rem; border-left: 4px solid var(--color-primary);">
                <h3 style="font-size: 1.15rem; color: var(--color-primary); margin-bottom: 0.5rem;">Visi</h3>
                <p style="font-size: 0.95rem; line-height: 1.7; color: var(--color-text-primary); margin: 0;">
                    {{ $profil->visi ?? 'Terwujudnya persekutuan umat beriman yang berakar mendalam dalam Kristus, berjiwa inklusif, merawat kebudayaan lokal, dan berbela rasa bagi sesama di bumi Wonosobo.' }}
                </p>
            </div>
            <div class="card-paroki" style="border-left: 4px solid var(--color-secondary);">
                <h3 style="font-size: 1.15rem; color: var(--color-secondary); margin-bottom: 0.5rem;">Misi</h3>
                <div style="font-size: 0.95rem; line-height: 1.7; color: var(--color-text-primary); white-space: pre-line;">
                    {{ $profil->misi ?? "1. Menumbuhkembangkan kehidupan doa dan sakramental yang berakar pada Sabda Allah.\n2. Mengembangkan dialog kehidupan dan inkulturasi budaya Jawa dalam liturgi.\n3. Mewujudkan persaudaraan sejati di 14 lingkungan dan 7 stasi." }}
                </div>
            </div>
        </div>

        <div>
            <h2 style="font-size: 1.85rem; margin-bottom: 1rem;">Identitas Gereja</h2>
            <div class="card-surface">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.925rem;">
                    <tr style="border-bottom: 1px solid var(--color-border);">
                        <td style="padding: 0.75rem 0; font-weight: 600; width: 140px; color: var(--color-secondary);">Nama Resmi</td>
                        <td style="padding: 0.75rem 0; font-weight: 700; color: var(--color-primary);">{{ $profil->nama_paroki }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--color-border);">
                        <td style="padding: 0.75rem 0; font-weight: 600; color: var(--color-secondary);">Pelindung</td>
                        <td style="padding: 0.75rem 0;">{{ $profil->pelindung }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--color-border);">
                        <td style="padding: 0.75rem 0; font-weight: 600; color: var(--color-secondary);">Pesta Nama</td>
                        <td style="padding: 0.75rem 0;">{{ $profil->pesta_nama }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--color-border);">
                        <td style="padding: 0.75rem 0; font-weight: 600; color: var(--color-secondary);">Keuskupan</td>
                        <td style="padding: 0.75rem 0;">{{ $profil->keuskupan }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--color-border);">
                        <td style="padding: 0.75rem 0; font-weight: 600; color: var(--color-secondary);">Alamat</td>
                        <td style="padding: 0.75rem 0;">{{ $profil->alamat }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem 0; font-weight: 600; color: var(--color-secondary);">Kontak</td>
                        <td style="padding: 0.75rem 0;">
                            <div>{{ $profil->telepon }} &bull; {{ $profil->email }}</div>
                            @if($profil->whatsapp)
                                <div style="margin-top: 0.5rem;">
                                    <a href="{{ $profil->whatsapp_link }}" target="_blank" rel="noopener noreferrer" class="btn-paroki btn-sm" style="display: inline-flex; align-items: center; gap: 0.35rem; background-color: #25D366; color: #ffffff; border: none; font-size: 0.8rem; padding: 0.3rem 0.7rem; border-radius: var(--radius-sm); text-decoration: none; font-weight: 600;">
                                        <i class="fa-brands fa-whatsapp" style="font-size: 0.95rem;"></i> Hubungi WhatsApp ({{ $profil->whatsapp }})
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>
                </table>

                <!-- Peta Lokasi Gereja Interaktif (OpenStreetMap + Leaflet.js) -->
                <div style="margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--color-border);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.65rem; flex-wrap: wrap; gap: 0.5rem;">
                        <h4 style="font-size: 1.05rem; color: var(--color-primary); margin: 0; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="fa-solid fa-map-location-dot" style="color: var(--color-accent);"></i> Peta Lokasi Gereja & Sekretariat
                        </h4>
                        <a href="https://www.google.com/maps/search/?api=1&query=Gereja+Katolik+Santo+Paulus+Wonosobo+Jl.+Pemuda+No.10+Wonosobo" target="_blank" rel="noopener noreferrer" class="btn-paroki btn-sm" style="font-size: 0.775rem; padding: 0.25rem 0.65rem; background-color: var(--color-accent); color: #1E120D; font-weight: 600;">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka di Google Maps
                        </a>
                    </div>
                    <div class="footer-map-box">
                        <div id="profilMap" style="height: 220px; width: 100%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Linimasa Sejarah Paroki -->
    <div style="margin-bottom: 4rem;">
        <div style="text-align: center; max-width: 650px; margin: 0 auto 3rem auto;">
            <span class="badge-paroki badge-utama" style="margin-bottom: 0.5rem;">Jejak Karya Roh Kudus</span>
            <h2 style="font-size: 2.25rem;">Linimasa Sejarah Paroki</h2>
            <p style="color: var(--color-text-secondary); font-size: 1rem;">
                Tonggak sejarah dan babak-babak penting dalam peziarahan iman umat Katolik di Wonosobo.
            </p>
        </div>

        <div style="position: relative; max-width: 860px; margin: 0 auto; padding-left: 2rem; border-left: 3px solid var(--color-secondary);">
            @forelse($sejarah as $sj)
                <div style="position: relative; margin-bottom: 2.5rem;">
                    <!-- Circle node -->
                    <div style="position: absolute; left: -2.75rem; top: 0; width: 22px; height: 22px; border-radius: 50%; background-color: var(--color-accent); border: 4px solid var(--color-white); box-shadow: var(--shadow-sm);"></div>
                    
                    <div class="card-paroki">
                        <div style="font-size: 1.15rem; font-weight: 700; color: var(--color-accent); margin-bottom: 0.35rem;">
                            {{ $sj->tahun }}
                        </div>
                        <h3 style="font-size: 1.35rem; margin-bottom: 0.75rem; color: var(--color-primary);">{{ $sj->judul_peristiwa }}</h3>
                        <p style="font-size: 0.95rem; line-height: 1.7; color: var(--color-text-primary); margin: 0;">
                            {{ $sj->deskripsi }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="card-surface" style="padding: 2rem; text-align: center;">
                    <p style="color: var(--color-text-secondary); margin: 0;">Data linimasa sejarah paroki sedang diverifikasi oleh tim sejarah paroki.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Organisasi Kategorial -->
    <div>
        <div style="text-align: center; max-width: 650px; margin: 0 auto 2.5rem auto;">
            <span class="badge-paroki badge-stasi" style="margin-bottom: 0.5rem;">Kelompok Kategorial</span>
            <h2 style="font-size: 2.25rem;">Organisasi Kategorial Resmi</h2>
            <p style="color: var(--color-text-secondary); font-size: 1rem;">
                Wadah persaudaraan, pelayanan, dan kerasulan umat beriman di Paroki Santo Paulus Wonosobo.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
            @foreach($kategorials as $kat)
                <div class="card-paroki">
                    <span class="badge-paroki badge-utama" style="margin-bottom: 0.5rem;">{{ $kat->kode_organisasi }}</span>
                    <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">{{ $kat->nama_organisasi }}</h3>
                    <p style="font-size: 0.9rem; color: var(--color-text-secondary); line-height: 1.6; margin-bottom: 1rem;">
                        {{ $kat->deskripsi }}
                    </p>
                    @if($kat->visi_misi)
                        <div style="font-size: 0.85rem; color: var(--color-text-primary); font-style: italic; border-top: 1px solid var(--color-border); padding-top: 0.75rem;">
                            "{{ $kat->visi_misi }}"
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const profilMapEl = document.getElementById('profilMap');
        const lat = {{ (float) ($profil?->latitude ?? -7.3563415) }};
        const lng = {{ (float) ($profil?->longitude ?? 109.9027905) }};
        const popupHtml =
            '<div style="text-align:center; max-width: 240px;">' +
            '<strong style="color:#7C2D2D;">Gereja Katolik Santo Paulus Wonosobo</strong><br>' +
            '<small style="font-weight:600; color:#4A3222;">(Joglo Pangrawit Ceblokan)</small><br>' +
            '<span style="font-size:0.75rem; color:#5C4A3E;">Jl. Pemuda No.10, RW.04, Wonosobo Timur, Kec. Wonosobo, Kabupaten Wonosobo, Jawa Tengah 56311</span>' +
            '</div>';

        @if(config('services.google_maps.key'))
            window.initProfilGoogleMap = function () {
                if (!profilMapEl || typeof google === 'undefined') return;
                const pos = { lat: lat, lng: lng };
                const map = new google.maps.Map(profilMapEl, {
                    center: pos,
                    zoom: 17,
                    mapTypeControl: false,
                    streetViewControl: false
                });
                const marker = new google.maps.Marker({
                    position: pos,
                    map: map,
                    title: 'Gereja Katolik Santo Paulus Wonosobo'
                });
                const infoWindow = new google.maps.InfoWindow({ content: popupHtml });
                infoWindow.open(map, marker);
                marker.addListener('click', function () {
                    infoWindow.open(map, marker);
                });
            };
            if (typeof google !== 'undefined' && google.maps) {
                window.initProfilGoogleMap();
            }
        @else
            if (profilMapEl && typeof L !== 'undefined') {
                try {
                    const profilMap = L.map('profilMap', {
                        scrollWheelZoom: false,
                        attributionControl: false
                    }).setView([lat, lng], 17);

                    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19
                    }).addTo(profilMap);

                    const marker = L.marker([lat, lng]).addTo(profilMap);
                    marker.bindPopup(popupHtml);

                    setTimeout(() => {
                        profilMap.invalidateSize();
                    }, 400);
                } catch (e) {
                    console.warn('Leaflet profil map warning:', e);
                }
            }
        @endif
    });
</script>
@endpush

