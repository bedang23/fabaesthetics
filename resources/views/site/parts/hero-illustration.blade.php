{{-- Design 5B/6 hero: illustrated Fab Aesthetics reception (arched mirror + logo, reception desk, shell-back chairs).
     Colours come from $k: 'atelier' = espresso & bronze, 'brand' = client brand book palette. --}}
@php
  $brand = config('menu.theme') === 'brand';
  $k = $brand ? [
    // Deep Blush #671c32 · Cashmere #e8a2af · Rich Wood #3f2120 · Dust #eac9ba · Olive #797056 · Concrete #e2d4d3
    'wallTop' => '#76223b', 'wallBot' => '#4c1527', 'glow' => '#e8a2af', 'glowOp' => '.38', 'ceiling' => '#3f2120', 'cove' => '#e8a2af',
    'line' => '#eac9ba', 'accent' => '#e8a2af', 'clockFace' => '#3f2120', 'hands' => '#fbeee9', 'metal' => '#eac9ba',
    'mirrorEdge' => '#2e1416', 'mirrorA' => '#86304a', 'mirrorB' => '#5e1a2e', 'mirrorC' => '#47121f', 'lamp' => '#ffe0dc',
    'bulb' => '#fff1ec', 'shade' => '#eac9ba', 'floorTop' => '#3f2120', 'floorBot' => '#211010', 'rug' => '#e8a2af',
    'leaf' => '#9a9170', 'stem' => '#797056', 'planter' => '#eac9ba', 'deskTop' => '#3f2120', 'deskA' => '#f6eeec', 'deskB' => '#e2d4d3',
    'stripe' => '#671c32', 'stripe2' => '#e8a2af', 'plinth' => '#3f2120', 'monitor' => '#3f2120', 'vase' => '#e8a2af',
    'chairA' => '#f3c3cb', 'chairB' => '#d98b9b', 'channel' => '#b8697b', 'arm' => '#e29eab', 'seat' => '#efb5bf', 'base' => '#671c32', 'legs' => '#eac9ba',
    'tableTop' => '#f6eeec', 'tableMetal' => '#eac9ba', 'candle' => '#671c32', 'flame' => '#ffd9cf', 'tagline' => 'SKIN AND HAIR CLINIC',
  ] : [
    'wallTop' => '#3b291c', 'wallBot' => '#261a11', 'glow' => '#c8924f', 'glowOp' => '.42', 'ceiling' => '#1d140d', 'cove' => '#c8924f',
    'line' => '#dcc39b', 'accent' => '#b07a3c', 'clockFace' => '#2a1d14', 'hands' => '#f1e6d4', 'metal' => '#dcc39b',
    'mirrorEdge' => '#1d140d', 'mirrorA' => '#4d3828', 'mirrorB' => '#36261a', 'mirrorC' => '#2a1d14', 'lamp' => '#ffd8a0',
    'bulb' => '#ffe2b4', 'shade' => '#b07a3c', 'floorTop' => '#3a291c', 'floorBot' => '#1a110b', 'rug' => '#b07a3c',
    'leaf' => '#8f9a74', 'stem' => '#6f7a58', 'planter' => '#b07a3c', 'deskTop' => '#6b4a30', 'deskA' => '#f4ebdc', 'deskB' => '#dcc7a5',
    'stripe' => '#b07a3c', 'stripe2' => '#b07a3c', 'plinth' => '#3a281b', 'monitor' => '#2a1d14', 'vase' => '#b07a3c',
    'chairA' => '#f1e5cf', 'chairB' => '#d2b78d', 'channel' => '#b3935f', 'arm' => '#dbc29b', 'seat' => '#e8d4b3', 'base' => '#b8975f', 'legs' => '#c9a46a',
    'tableTop' => '#f3e9d8', 'tableMetal' => '#dcc39b', 'candle' => '#b07a3c', 'flame' => '#ffd8a0', 'tagline' => 'SKIN · HAIR · REJUVENATION',
  ];
  $mirrorLogo = asset(config('menu.logos.' . config('menu.theme') . '.mirror'));
@endphp
<svg class="hero-art" viewBox="0 0 800 720" preserveAspectRatio="xMidYMid slice" role="img" aria-labelledby="hero-art-title">
  <title id="hero-art-title">Illustration of the Fab Aesthetics reception lounge in Andheri West — arched mirror with the clinic logo, reception desk and two shell-back armchairs</title>
  <defs>
    <linearGradient id="hiWall" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="{{ $k['wallTop'] }}"/><stop offset="1" stop-color="{{ $k['wallBot'] }}"/></linearGradient>
    <radialGradient id="hiGlow" cx=".6" cy=".28" r=".62"><stop offset="0" stop-color="{{ $k['glow'] }}" stop-opacity="{{ $k['glowOp'] }}"/><stop offset="1" stop-color="{{ $k['glow'] }}" stop-opacity="0"/></radialGradient>
    <linearGradient id="hiFloor" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="{{ $k['floorTop'] }}"/><stop offset="1" stop-color="{{ $k['floorBot'] }}"/></linearGradient>
    <linearGradient id="hiMirror" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{{ $k['mirrorA'] }}"/><stop offset=".55" stop-color="{{ $k['mirrorB'] }}"/><stop offset="1" stop-color="{{ $k['mirrorC'] }}"/></linearGradient>
    <linearGradient id="hiChair" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="{{ $k['chairA'] }}"/><stop offset="1" stop-color="{{ $k['chairB'] }}"/></linearGradient>
    <linearGradient id="hiDesk" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="{{ $k['deskA'] }}"/><stop offset="1" stop-color="{{ $k['deskB'] }}"/></linearGradient>
    <radialGradient id="hiLamp"><stop offset="0" stop-color="{{ $k['lamp'] }}" stop-opacity=".85"/><stop offset="1" stop-color="{{ $k['lamp'] }}" stop-opacity="0"/></radialGradient>
    <clipPath id="hiMirrorClip"><path d="M342 420 V230 A128 128 0 0 1 598 230 V420 Z"/></clipPath>
    <g id="hiChairShape">
      <path d="M6 80 C0 30 20 0 60 0 C100 0 120 30 114 80 Z" fill="url(#hiChair)"/>
      <g stroke="{{ $k['channel'] }}" stroke-width="1.6" stroke-linecap="round" opacity=".75" fill="none">
        <path d="M30 13 C27 40 26 60 26 80"/><path d="M45 5 C44 40 43 60 43 80"/><path d="M60 2 V80"/>
        <path d="M75 5 C76 40 77 60 77 80"/><path d="M90 13 C93 40 94 60 94 80"/>
      </g>
      <rect x="-6" y="58" width="20" height="46" rx="10" fill="{{ $k['arm'] }}"/>
      <rect x="106" y="58" width="20" height="46" rx="10" fill="{{ $k['arm'] }}"/>
      <rect x="2" y="74" width="116" height="30" rx="14" fill="{{ $k['seat'] }}"/>
      <rect x="4" y="101" width="112" height="9" rx="3" fill="{{ $k['base'] }}"/>
      <g stroke="{{ $k['legs'] }}" stroke-width="4" stroke-linecap="round"><path d="M14 110 L9 134"/><path d="M106 110 L111 134"/></g>
    </g>
  </defs>

  {{-- wall, ceiling cove and warm wash --}}
  <rect width="800" height="600" fill="url(#hiWall)"/>
  <rect width="800" height="600" fill="url(#hiGlow)"/>
  <rect width="800" height="40" fill="{{ $k['ceiling'] }}"/>
  <rect y="40" width="800" height="5" fill="{{ $k['cove'] }}" opacity=".3"/>
  <g stroke="{{ $k['line'] }}" stroke-opacity=".08" fill="none">
    <path d="M0 448 H800"/><path d="M0 456 H800"/>
    @for($x = 20; $x < 800; $x += 130)<rect x="{{ $x }}" y="474" width="110" height="108" rx="2"/>@endfor
  </g>

  {{-- clock --}}
  <g transform="translate(168 158)">
    <circle r="38" fill="{{ $k['clockFace'] }}" stroke="{{ $k['line'] }}" stroke-width="3"/>
    <circle r="31" fill="none" stroke="{{ $k['accent'] }}" stroke-width="1" opacity=".6"/>
    @for($i = 0; $i < 12; $i++)<line x1="0" y1="-27" x2="0" y2="{{ $i % 3 === 0 ? -20 : -23 }}" stroke="{{ $k['line'] }}" stroke-width="{{ $i % 3 === 0 ? 2.4 : 1.2 }}" transform="rotate({{ $i * 30 }})"/>@endfor
    <line x1="0" y1="0" x2="0" y2="-16" stroke="{{ $k['hands'] }}" stroke-width="2.6" stroke-linecap="round" transform="rotate(-40)"/>
    <line x1="0" y1="0" x2="0" y2="-23" stroke="{{ $k['hands'] }}" stroke-width="1.6" stroke-linecap="round" transform="rotate(62)"/>
    <circle r="3" fill="{{ $k['accent'] }}"/>
  </g>

  {{-- sconces --}}
  <g class="hi-pulse">
    <circle cx="312" cy="250" r="70" fill="url(#hiLamp)" opacity=".45"/>
    <circle cx="628" cy="250" r="70" fill="url(#hiLamp)" opacity=".45"/>
  </g>
  <g fill="{{ $k['metal'] }}">
    <rect x="309" y="258" width="6" height="26" rx="2"/><path d="M300 236 H324 L320 258 H304 Z"/>
    <rect x="625" y="258" width="6" height="26" rx="2"/><path d="M616 236 H640 L636 258 H620 Z"/>
  </g>

  {{-- arched mirror with the clinic logo --}}
  <path d="M330 432 V230 A140 140 0 0 1 610 230 V432 Z" fill="{{ $k['mirrorEdge'] }}" stroke="{{ $k['line'] }}" stroke-width="3"/>
  <path d="M342 420 V230 A128 128 0 0 1 598 230 V420 Z" fill="url(#hiMirror)" stroke="{{ $k['accent'] }}" stroke-opacity=".6"/>
  <g clip-path="url(#hiMirrorClip)" fill="#fff">
    <path d="M360 420 L470 100 L505 100 L395 420 Z" opacity=".05"/>
    <path d="M415 420 L525 100 L540 100 L430 420 Z" opacity=".04"/>
  </g>
  @if($brand)
    <image href="{{ $mirrorLogo }}" x="425" y="150" width="90" height="130"/>
    <text x="470" y="312" text-anchor="middle" fill="{{ $k['line'] }}" opacity=".9" font-family="Inter, sans-serif" font-size="9" letter-spacing="3">{{ $k['tagline'] }}</text>
    <path d="M470 330 l3 7 7 3 -7 3 -3 7 -3 -7 -7 -3 7 -3 z" fill="{{ $k['accent'] }}"/>
  @else
    <image href="{{ $mirrorLogo }}" x="378" y="186" width="184" height="79"/>
    <text x="470" y="298" text-anchor="middle" fill="{{ $k['line'] }}" opacity=".85" font-family="Jost, sans-serif" font-size="9" letter-spacing="3">{{ $k['tagline'] }}</text>
    <path d="M470 318 l3 7 7 3 -7 3 -3 7 -3 -7 -7 -3 7 -3 z" fill="{{ $k['accent'] }}"/>
  @endif

  {{-- pendant lights --}}
  <g stroke="{{ $k['line'] }}" stroke-opacity=".5" stroke-width="1.2"><path d="M250 45 V318"/><path d="M700 45 V300"/></g>
  <g class="hi-pulse hi-pulse--late">
    <circle cx="250" cy="332" r="80" fill="url(#hiLamp)" opacity=".5"/>
    <circle cx="700" cy="314" r="80" fill="url(#hiLamp)" opacity=".5"/>
  </g>
  <g>
    <path d="M235 318 H265 L259 332 H241 Z" fill="{{ $k['shade'] }}"/><circle cx="250" cy="338" r="9" fill="{{ $k['bulb'] }}"/>
    <path d="M685 300 H715 L709 314 H691 Z" fill="{{ $k['shade'] }}"/><circle cx="700" cy="320" r="9" fill="{{ $k['bulb'] }}"/>
  </g>

  {{-- floor --}}
  <rect y="600" width="800" height="120" fill="url(#hiFloor)"/>
  <path d="M0 600 H800" stroke="{{ $k['line'] }}" stroke-opacity=".25"/>
  <g stroke="{{ $k['line'] }}" stroke-opacity=".06">
    <path d="M470 600 L-200 720"/><path d="M470 600 L60 720"/><path d="M470 600 L300 720"/><path d="M470 600 L560 720"/><path d="M470 600 L820 720"/><path d="M470 600 L1100 720"/>
  </g>
  <ellipse cx="602" cy="640" rx="215" ry="26" fill="{{ $k['rug'] }}" opacity=".16" stroke="{{ $k['line'] }}" stroke-opacity=".22"/>

  {{-- plant --}}
  <g>
    <g fill="{{ $k['leaf'] }}">
      <ellipse cx="18" cy="470" rx="9" ry="30" transform="rotate(-24 18 470)"/>
      <ellipse cx="34" cy="455" rx="9" ry="34" transform="rotate(8 34 455)"/>
      <ellipse cx="46" cy="482" rx="8" ry="26" transform="rotate(34 46 482)"/>
      <ellipse cx="26" cy="500" rx="8" ry="24" transform="rotate(-48 26 500)"/>
    </g>
    <g stroke="{{ $k['stem'] }}" stroke-width="1.4" fill="none"><path d="M30 540 C26 510 20 490 18 470"/><path d="M30 540 C32 505 34 480 34 455"/><path d="M30 540 C38 515 44 500 46 482"/></g>
    <path d="M12 540 H50 L46 600 H16 Z" fill="{{ $k['planter'] }}"/>
    <path d="M12 540 H50" stroke="{{ $k['line'] }}" stroke-width="2"/>
  </g>

  {{-- reception desk --}}
  <ellipse cx="172" cy="604" rx="128" ry="10" fill="#000" opacity=".35"/>
  <rect x="205" y="396" width="58" height="40" rx="3" fill="{{ $k['monitor'] }}" stroke="{{ $k['line'] }}" stroke-opacity=".35"/>
  <path d="M230 436 h8 l4 8 h-16 z" fill="{{ $k['deskTop'] }}"/>
  <path d="M96 408 C92 418 92 432 100 440 H116 C124 432 124 418 120 408 Z" fill="{{ $k['vase'] }}"/>
  <g stroke="{{ $k['leaf'] }}" stroke-width="1.6" fill="none"><path d="M108 408 C104 392 98 384 92 376"/><path d="M108 408 C110 390 114 380 120 370"/><path d="M108 408 V366"/></g>
  <g fill="{{ $k['leaf'] }}"><ellipse cx="92" cy="374" rx="4" ry="8" transform="rotate(-30 92 374)"/><ellipse cx="121" cy="368" rx="4" ry="8" transform="rotate(30 121 368)"/><ellipse cx="108" cy="362" rx="4" ry="8"/></g>
  <rect x="48" y="440" width="248" height="13" rx="2" fill="{{ $k['deskTop'] }}"/>
  <rect x="54" y="453" width="236" height="140" fill="url(#hiDesk)"/>
  <path d="M150 453 H202 L120 593 H68 Z" fill="{{ $k['stripe'] }}" opacity=".88"/>
  <path d="M210 453 H222 L140 593 H128 Z" fill="{{ $k['stripe2'] }}" opacity=".45"/>
  <rect x="50" y="590" width="244" height="10" rx="2" fill="{{ $k['plinth'] }}"/>

  {{-- armchairs and side table --}}
  <ellipse cx="510" cy="604" rx="70" ry="8" fill="#000" opacity=".35"/>
  <ellipse cx="695" cy="604" rx="70" ry="8" fill="#000" opacity=".35"/>
  <use href="#hiChairShape" x="450" y="468"/>
  <use href="#hiChairShape" x="635" y="468"/>
  <g>
    <rect x="599" y="546" width="6" height="48" fill="{{ $k['tableMetal'] }}"/>
    <ellipse cx="602" cy="570" rx="7" ry="3" fill="{{ $k['tableMetal'] }}"/>
    <ellipse cx="602" cy="597" rx="17" ry="4" fill="{{ $k['tableMetal'] }}"/>
    <ellipse cx="602" cy="542" rx="28" ry="7" fill="{{ $k['tableTop'] }}"/>
    <rect x="596" y="526" width="12" height="15" rx="2" fill="{{ $k['candle'] }}"/>
    <ellipse class="hi-pulse" cx="602" cy="522" rx="10" ry="12" fill="url(#hiLamp)"/>
    <path d="M602 516 c3 4 3 7 0 9 c-3 -2 -3 -5 0 -9 z" fill="{{ $k['flame'] }}"/>
  </g>
</svg>
