{{-- Barre accent top --}}
<div style="height:2px; background:linear-gradient(90deg,transparent,#c0392b 30%,#e74c3c 50%,#c0392b 70%,transparent);"></div>

<footer style="background:#0a0a0a;" id="contact">

    <div style="padding:2.5rem 2.5rem 2rem; display:grid; grid-template-columns:1.8fr 1fr 1fr 1.2fr; gap:2.5rem; border-bottom:1px solid #131313;">

        {{-- Brand --}}
        <div>
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:14px;">
                <div style="width:38px; height:38px; background:linear-gradient(135deg,#c0392b,#922b21);
                            border-radius:9px; display:flex; align-items:center; justify-content:center;
                            box-shadow:0 4px 15px rgba(192,57,43,.35);">
                    <img src="{{ asset('images/logo.jpeg') }}" style="width:34px; height:34px; object-fit:contain; border-radius:7px;">
                </div>
                <div style="line-height:1;">
                    <strong style="color:#f0f0f0; font-size:13px; letter-spacing:.8px; display:block; margin-bottom:3px;">KARIM LUXE CAR</strong>
                    <span style="color:#7a2828; font-size:9px; letter-spacing:2px; text-transform:uppercase;">Location de voitures · Safi</span>
                </div>
            </div>
            <p style="color:#363636; font-size:11.5px; line-height:1.7; margin-bottom:16px;
                      border-left:2px solid #1e1e1e; padding-left:10px;">
                Votre partenaire de confiance pour la location de véhicules à Safi. Meilleur prix garanti, sans frais de réservation.
            </p>
            <div style="display:flex; gap:6px;">
                @foreach([
                    ['href'=>'https://www.facebook.com/yourpage', 'icon'=>'ti-brand-facebook'],
                    ['href'=>'https://www.instagram.com/yourpage','icon'=>'ti-brand-instagram'],
                    ['href'=>'https://www.tiktok.com/@yourpage',  'icon'=>'ti-brand-tiktok'],
                ] as $s)
                <a href="{{ $s['href'] }}" target="_blank"
                   style="width:28px; height:28px; border:1px solid #1c1c1c; border-radius:7px;
                          display:flex; align-items:center; justify-content:center;
                          background:#0f0f0f; text-decoration:none;"
                   onmouseover="this.style.borderColor='#c0392b'; this.style.background='#1a0505'; this.querySelector('i').style.color='#e74c3c';"
                   onmouseout="this.style.borderColor='#1c1c1c'; this.style.background='#0f0f0f'; this.querySelector('i').style.color='#3a3a3a';">
                    <i class="ti {{ $s['icon'] }}" style="font-size:13px; color:#3a3a3a;"></i>
                </a>
                @endforeach
            </div>
            <div style="display:flex; gap:8px; margin-top:14px;">
                @foreach([['500+','Clients'],['5★','Avis'],['10+','Véhicules']] as [$n,$l])
                <div style="background:#0f0f0f; border:1px solid #181818; border-radius:8px;
                            padding:7px 10px; text-align:center; flex:1;">
                    <span style="color:#c0392b; font-size:14px; font-weight:700; display:block; line-height:1;">{{ $n }}</span>
                    <span style="color:#2a2a2a; font-size:9px; text-transform:uppercase; letter-spacing:.8px; margin-top:3px; display:block;">{{ $l }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Navigation --}}
        <div>
            <div style="display:flex; align-items:center; gap:7px; margin-bottom:14px; padding-bottom:8px; border-bottom:1px solid #131313;">
                <i class="ti ti-compass" style="font-size:13px; color:#c0392b;"></i>
                <span style="color:#fff; font-size:10px; letter-spacing:2px; text-transform:uppercase; font-weight:500;">Navigation</span>
            </div>
            @foreach([
                ['ti-home',           'Accueil',       url('/')],
                ['ti-car',            'Nos véhicules', url('/vehicules')],
                ['ti-calendar-event', 'Réservation',   url('/vehicules')],
                ['ti-message-circle', 'Contact',       '#contact'],
            ] as [$icon,$label,$url])
            <a href="{{ $url }}"
               style="display:flex; align-items:center; gap:8px; color:#3a3a3a; font-size:12px;
                      text-decoration:none; margin-bottom:7px; padding:5px 7px;
                      border-radius:6px; border:1px solid transparent;"
               onmouseover="this.style.color='#e74c3c'; this.style.background='#0f0505'; this.style.borderColor='#1f0808'; this.querySelector('i').style.color='#c0392b';"
               onmouseout="this.style.color='#3a3a3a'; this.style.background='transparent'; this.style.borderColor='transparent'; this.querySelector('i').style.color='#282828';">
                <i class="ti {{ $icon }}" style="font-size:12px; color:#282828;"></i>
                {{ $label }}
            </a>
            @endforeach
        </div>

        {{-- Services --}}
        <div>
            <div style="display:flex; align-items:center; gap:7px; margin-bottom:14px; padding-bottom:8px; border-bottom:1px solid #131313;">
                <i class="ti ti-settings" style="font-size:13px; color:#c0392b;"></i>
                <span style="color:#fff; font-size:10px; letter-spacing:2px; text-transform:uppercase; font-weight:500;">Services</span>
            </div>
            @foreach([
                ['ti-clock',          'Courte durée'],
                ['ti-calendar-month', 'Longue durée'],
                ['ti-plane',          'Transfert aéroport'],
                ['ti-truck-delivery', 'Livraison domicile'],
            ] as [$icon,$label])
            <a href="#"
               style="display:flex; align-items:center; gap:8px; color:#3a3a3a; font-size:12px;
                      text-decoration:none; margin-bottom:7px; padding:5px 7px;
                      border-radius:6px; border:1px solid transparent;"
               onmouseover="this.style.color='#e74c3c'; this.style.background='#0f0505'; this.style.borderColor='#1f0808'; this.querySelector('i').style.color='#c0392b';"
               onmouseout="this.style.color='#3a3a3a'; this.style.background='transparent'; this.style.borderColor='transparent'; this.querySelector('i').style.color='#282828';">
                <i class="ti {{ $icon }}" style="font-size:12px; color:#282828;"></i>
                {{ $label }}
            </a>
            @endforeach
        </div>

        {{-- Contact --}}
        <div>
            <div style="display:flex; align-items:center; gap:7px; margin-bottom:14px; padding-bottom:8px; border-bottom:1px solid #131313;">
                <i class="ti ti-address-book" style="font-size:13px; color:#c0392b;"></i>
                <span style="color:#fff; font-size:10px; letter-spacing:2px; text-transform:uppercase; font-weight:500;">Contact</span>
            </div>

            @php
            $contacts = [
                ['icon'=>'ti-phone',           'label'=>'Téléphone', 'lines'=>['+212 0771 873 328','+212 0609 585 551']],
                ['icon'=>'ti-mail',            'label'=>'Email',     'link'=>'mailto:Karimluxecar@gmail.com','text'=>'Karimluxecar@gmail.com'],
                ['icon'=>'ti-map-pin',         'label'=>'Adresse',   'lines'=>["Magasin N°44 Route de l'Aviation",'Quartier Industriel, Safi']],
                ['icon'=>'ti-brand-facebook',  'label'=>'Facebook',  'link'=>'https://facebook.com/yourpage', 'text'=>'karim.luxecar'],
                ['icon'=>'ti-brand-instagram', 'label'=>'Instagram', 'link'=>'https://instagram.com/yourpage','text'=>'karim.luxecar'],
                ['icon'=>'ti-brand-tiktok',    'label'=>'TikTok',   'link'=>'https://tiktok.com/@yourpage',  'text'=>'karim.luxecar'],
            ];
            @endphp

            @foreach($contacts as $c)
            <div style="display:flex; align-items:flex-start; gap:9px; margin-bottom:10px;
                        padding:7px 8px; border-radius:7px; border:1px solid transparent;"
                 onmouseover="this.style.background='#0d0303'; this.style.borderColor='#1a0505';"
                 onmouseout="this.style.background='transparent'; this.style.borderColor='transparent';">
                <div style="width:26px; height:26px; border-radius:50%;
                            background:linear-gradient(135deg,#1a0505,#0f0303);
                            border:1px solid #2a0808; display:flex; align-items:center;
                            justify-content:center; flex-shrink:0; margin-top:1px;">
                    <i class="ti {{ $c['icon'] }}" style="font-size:12px; color:#c0392b;"></i>
                </div>
                <div>
                    <small style="color:#252525; font-size:9px; letter-spacing:1px; text-transform:uppercase; display:block; margin-bottom:2px;">{{ $c['label'] }}</small>
                    @if(isset($c['lines']))
                        @foreach($c['lines'] as $line)
                            <span style="color:#444; font-size:11.5px; display:block; line-height:1.5;">{{ $line }}</span>
                        @endforeach
                    @else
                        <a href="{{ $c['link'] }}"
                           target="{{ str_starts_with($c['link'],'http') ? '_blank' : '_self' }}"
                           style="color:#444; font-size:11.5px; text-decoration:none; display:block;"
                           onmouseover="this.style.color='#e74c3c';" onmouseout="this.style.color='#444';">
                            {{ $c['text'] }}
                        </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

    </div>

    {{-- Trust badges --}}
    <div style="background:#070707; padding:.9rem 2.5rem; display:flex; gap:.8rem; flex-wrap:wrap; border-bottom:1px solid #111; align-items:center;">
        @foreach([
            ['ti-shield-check','Paiement sécurisé'],
            ['ti-certificate', 'Agence certifiée'],
            ['ti-headset',     'Support 7j/7'],
            ['ti-star',        'Clients satisfaits'],
            ['ti-map-pin',     'Safi, Maroc'],
        ] as [$icon,$label])
        <div style="display:flex; align-items:center; gap:7px; padding:5px 13px;
                    border:1px solid #141414; border-radius:20px; background:#0a0a0a;"
             onmouseover="this.style.borderColor='#2a0808';"
             onmouseout="this.style.borderColor='#141414';">
            <i class="ti {{ $icon }}" style="font-size:13px; color:#c0392b;"></i>
            <span style="color:#333; font-size:11px;">{{ $label }}</span>
        </div>
        @endforeach
    </div>

    {{-- Bottom --}}
    <div style="background:#060606; padding:.8rem 2.5rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:.5rem;">
        <span style="color:#222; font-size:11px;">
            © 2026 <span style="color:#7a2828;">Karim Luxe Car</span> — Tous droits réservés
        </span>
        <div style="display:flex; gap:1.2rem; align-items:center;">
            <a href="#" style="color:#1f1f1f; font-size:11px; text-decoration:none;"
               onmouseover="this.style.color='#555';" onmouseout="this.style.color='#1f1f1f';">Mentions légales</a>
            <div style="width:3px; height:3px; border-radius:50%; background:#1a1a1a;"></div>
            <a href="#" style="color:#1f1f1f; font-size:11px; text-decoration:none;"
               onmouseover="this.style.color='#555';" onmouseout="this.style.color='#1f1f1f';">Confidentialité</a>
            <div style="width:3px; height:3px; border-radius:50%; background:#1a1a1a;"></div>
            <a href="#" style="color:#1f1f1f; font-size:11px; text-decoration:none;"
               onmouseover="this.style.color='#555';" onmouseout="this.style.color='#1f1f1f';">CGU</a>
        </div>
    </div>

</footer>

<style>
@media (max-width: 768px) {
    footer > div:first-child { grid-template-columns: 1fr !important; }
}
</style>