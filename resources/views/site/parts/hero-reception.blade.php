{{-- Home hero: the Fab Aesthetics reception (Vicino Mega Mall) drawn as one scalable SVG —
     plum wall with three lit arches (gold face monogram · glass door · "FAB AESTHETICS" sign), crystal starburst
     chandeliers, marble mural wall, curved fluted reception desk and the blush lounge.
     Textures: d5/img/hero/arch-damask.webp, mural-marble.webp, monogram-mask.png; lettering d5/img/brand/sign-lettering.png --}}
@php
  $img = fn ($p) => asset($p) . '?v=' . @filemtime(public_path($p));
  $damask = $img('d5/img/hero/arch-damask.webp');
  $marble = $img('d5/img/hero/mural-marble.webp');
  $mono   = $img('d5/img/hero/monogram-mask.png');
  $letters= $img('d5/img/brand/sign-lettering.png');
  // arch outline: x, top, width, bottom
  $arch = fn ($x, $t, $w, $b) => sprintf('M%1$s %4$s L%1$s %2$s A%5$s %5$s 0 0 1 %3$s %2$s L%3$s %4$s Z', $x, $t + $w / 2, $x + $w, $b, $w / 2);
  $A = $arch(110, 330, 270, 845);   // big arch: monogram
  $B = $arch(420, 398, 108, 845);   // middle arch: glass door
  $C = $arch(568, 420, 226, 845);   // right arch: the main "FAB AESTHETICS" sign

  // reception desk front: tight vertical flutes; they bunch up where the front curves away at the right end
  $ribX = [];
  for ($x = -10; $x < 440; $x += 6.5) $ribX[] = $x;
  for ($t = 0; $t <= 1.0001; $t += 0.07) $ribX[] = 440 + 62 * sin($t * M_PI / 2);
  $ribDark = ''; $ribLight = '';
  foreach ($ribX as $x) { $x = round($x, 1); $ribDark .= "M{$x} 740V1030"; $ribLight .= 'M' . round($x + 2.6, 1) . ' 740V1030'; }
  $deskFace = 'M-10 790 L488 760 C498 760 502 764 502 770 L502 872 C494 902 400 926 260 940 L-10 962 Z';

  // starburst chandelier (deterministic): rays ending in crystal clusters, a few brass discs
  mt_srand(9);
  $r = fn () => mt_rand() / mt_getrandmax();
  $rays = ''; $crystals = ''; $discs = '';
  for ($i = 0; $i < 230; $i++) {
      $a = $r() * M_PI * 2;
      $len = 120 * (0.30 + 0.70 * sqrt($r()));
      $x = round(cos($a) * $len, 1); $y = round(sin($a) * $len * 0.96, 1);
      $rays .= "M0 0L{$x} {$y}";
      $cr = round(2.2 + $r() * 2.8, 1);
      $crystals .= "<circle cx=\"{$x}\" cy=\"{$y}\" r=\"{$cr}\"/>";
      for ($k = 0; $k < 2; $k++) {
          $crystals .= '<circle cx="' . round($x + ($r() - .5) * 11, 1) . '" cy="' . round($y + ($r() - .5) * 11, 1) . '" r="' . round(1 + $r() * 1.8, 1) . '"/>';
      }
      if ($r() < .35) { // crystal partway along the ray
          $f = .45 + $r() * .3;
          $crystals .= '<circle cx="' . round($x * $f, 1) . '" cy="' . round($y * $f, 1) . '" r="' . round(1.6 + $r() * 1.6, 1) . '"/>';
      }
      if ($r() < .06) {
          $discs .= '<ellipse cx="' . $x . '" cy="' . $y . '" rx="7" ry="3.4" transform="rotate(' . round(rad2deg($a) + 90) . ' ' . $x . ' ' . $y . ')"/>';
      }
  }
  // floor planks (perspective: closer lines further apart)
  $planks = '';
  foreach ([852, 862, 876, 895, 920, 952, 992] as $py) $planks .= "M0 {$py}H1000";
@endphp
<svg class="hero-art hero-reception" viewBox="0 0 1000 1000" preserveAspectRatio="xMidYMid slice" role="img" aria-labelledby="hero-rc-title">
  <title id="hero-rc-title">Illustration of the Fab Aesthetics reception in Oshiwara, Andheri West — plum wall with lit arches, the gold Fab Aesthetics logo and sign, crystal chandeliers and the reception desk</title>
  <defs>
    <linearGradient id="rcCeil" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#e9e7ee"/><stop offset="1" stop-color="#f7f5f6"/></linearGradient>
    <linearGradient id="rcWall" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#6a0f3c"/><stop offset=".35" stop-color="#841a50"/><stop offset=".75" stop-color="#7c164a"/><stop offset="1" stop-color="#63103a"/></linearGradient>
    <linearGradient id="rcWallShade" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#3d0822" stop-opacity=".35"/><stop offset=".12" stop-color="#3d0822" stop-opacity="0"/><stop offset=".85" stop-color="#3d0822" stop-opacity="0"/><stop offset="1" stop-color="#3d0822" stop-opacity=".25"/></linearGradient>
    <linearGradient id="rcFloor" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#e2cfae"/><stop offset="1" stop-color="#f1e3c8"/></linearGradient>
    <linearGradient id="rcGold" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#8d5d1f"/><stop offset=".3" stop-color="#f6dc93"/><stop offset=".5" stop-color="#b8883a"/><stop offset=".72" stop-color="#fbe8a8"/><stop offset="1" stop-color="#93642a"/></linearGradient>
    <linearGradient id="rcGoldDeep" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#c89a48"/><stop offset=".5" stop-color="#9a6a22"/><stop offset="1" stop-color="#b8873a"/></linearGradient>
    <linearGradient id="rcGoldV" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f6dc93"/><stop offset="1" stop-color="#a87a30"/></linearGradient>
    <linearGradient id="rcSlab" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fbfaf8"/><stop offset="1" stop-color="#ece8e4"/></linearGradient>
    <linearGradient id="rcDeskShade" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#2a0516" stop-opacity=".25"/><stop offset=".55" stop-color="#2a0516" stop-opacity="0"/><stop offset=".8" stop-color="#ffffff" stop-opacity=".07"/><stop offset="1" stop-color="#2a0516" stop-opacity=".45"/></linearGradient>
    <linearGradient id="rcSofa" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#d49aa2"/><stop offset="1" stop-color="#b8737e"/></linearGradient>
    <linearGradient id="rcDoor" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#cfd3d6" stop-opacity=".9"/><stop offset=".5" stop-color="#e7e9ea" stop-opacity=".85"/><stop offset="1" stop-color="#c3c7ca" stop-opacity=".9"/></linearGradient>
    <radialGradient id="rcHalo"><stop offset="0" stop-color="#ffffff" stop-opacity=".55"/><stop offset="1" stop-color="#ffffff" stop-opacity="0"/></radialGradient>
    <radialGradient id="rcVignette" cx=".5" cy=".45" r=".75"><stop offset=".6" stop-color="#2a0516" stop-opacity="0"/><stop offset="1" stop-color="#2a0516" stop-opacity=".35"/></radialGradient>
    <pattern id="rcFlute" width="13" height="20" patternUnits="userSpaceOnUse">
      <rect width="13" height="20" fill="#7a1446"/><rect x="0" width="3.5" height="20" fill="#9a2a60" opacity=".55"/><rect x="8.5" width="4.5" height="20" fill="#4a0828" opacity=".5"/>
    </pattern>
    <filter id="rcBlur14" x="-30%" y="-30%" width="160%" height="160%"><feGaussianBlur stdDeviation="14"/></filter>
    <filter id="rcBlur6" x="-30%" y="-30%" width="160%" height="160%"><feGaussianBlur stdDeviation="6"/></filter>
    <filter id="rcSpark" x="-40%" y="-40%" width="180%" height="180%">
      <feGaussianBlur in="SourceGraphic" stdDeviation="2.4" result="b"/>
      <feMerge><feMergeNode in="b"/><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
    </filter>
    <filter id="rcEmboss" x="-10%" y="-10%" width="120%" height="120%"><feDropShadow dx="1.5" dy="2" stdDeviation="1.6" flood-color="#5b3a10" flood-opacity=".45"/></filter>
    <clipPath id="rcClipA"><path d="{{ $A }}"/></clipPath>
    <clipPath id="rcClipB"><path d="{{ $B }}"/></clipPath>
    <clipPath id="rcClipC"><path d="{{ $C }}"/></clipPath>
    <clipPath id="rcClipDesk"><path d="{{ $deskFace }}"/></clipPath>
    <linearGradient id="rcFaceShade" gradientUnits="userSpaceOnUse" x1="-10" y1="0" x2="502" y2="0"><stop offset="0" stop-color="#2a0516" stop-opacity=".18"/><stop offset=".7" stop-color="#2a0516" stop-opacity="0"/><stop offset=".86" stop-color="#ffffff" stop-opacity=".06"/><stop offset="1" stop-color="#2a0516" stop-opacity=".42"/></linearGradient>
    <linearGradient id="rcVelvet" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#c7959a"/><stop offset="1" stop-color="#a7747b"/></linearGradient>
    <linearGradient id="rcWood" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#3b2318"/><stop offset=".5" stop-color="#5a3826"/><stop offset="1" stop-color="#36201a"/></linearGradient>
    <mask id="rcMonoMask" maskUnits="userSpaceOnUse" x="0" y="0" width="1000" height="1000"><image href="{{ $mono }}" x="159" y="470" width="172" height="249"/></mask>
    <mask id="rcMonoDoor" maskUnits="userSpaceOnUse" x="0" y="0" width="1000" height="1000"><image href="{{ $mono }}" x="439" y="640" width="70" height="101"/></mask>
    <mask id="rcMonoMural" maskUnits="userSpaceOnUse" x="0" y="0" width="1000" height="1000"><image href="{{ $mono }}" x="846" y="420" width="160" height="232"/></mask>
    <mask id="rcLetters" maskUnits="userSpaceOnUse" x="0" y="0" width="1000" height="1000"><image href="{{ $letters }}" x="584" y="548" width="194" height="74.6"/></mask>
    <symbol id="rcChand" viewBox="-140 -140 280 280" overflow="visible">
      <circle r="118" fill="url(#rcHalo)" opacity=".7"/>
      <path d="{{ $rays }}" stroke="#d9c39a" stroke-width=".7" stroke-opacity=".7" fill="none"/>
      <g fill="#c49a58">{!! $discs !!}</g>
      <g fill="#fbfcff" stroke="#c9d2de" stroke-width=".35" filter="url(#rcSpark)">{!! $crystals !!}</g>
      <circle r="9" fill="#ffffff" filter="url(#rcSpark)"/>
    </symbol>
  </defs>

  {{-- room --}}
  <rect width="1000" height="262" fill="url(#rcCeil)"/>
  <ellipse cx="300" cy="120" rx="260" ry="70" fill="#ffffff" opacity=".55" filter="url(#rcBlur14)"/>
  <ellipse cx="760" cy="160" rx="220" ry="60" fill="#d9d6df" opacity=".45" filter="url(#rcBlur14)"/>
  <rect y="255" width="1000" height="595" fill="url(#rcWall)"/>
  <rect y="255" width="1000" height="595" fill="url(#rcWallShade)"/>
  <rect y="845" width="1000" height="155" fill="url(#rcFloor)"/>
  <path d="{{ $planks }}" stroke="#c9b08a" stroke-width="1.2" opacity=".55"/>
  <rect y="843" width="1000" height="5" fill="#d9a63c" opacity=".6"/>

  {{-- downlights --}}
  <g fill="#ffffff">
    <ellipse cx="190" cy="214" rx="20" ry="6"/><ellipse cx="620" cy="242" rx="16" ry="5"/><ellipse cx="815" cy="226" rx="14" ry="4.5"/>
  </g>
  <g fill="#ffffff" opacity=".7" filter="url(#rcBlur6)">
    <ellipse cx="190" cy="214" rx="34" ry="12"/><ellipse cx="620" cy="242" rx="28" ry="10"/><ellipse cx="815" cy="226" rx="24" ry="9"/>
  </g>

  {{-- marble mural wall with the gold face line-art --}}
  <image href="{{ $marble }}" x="828" y="255" width="190" height="590" preserveAspectRatio="xMidYMid slice"/>
  <rect x="846" y="420" width="160" height="232" fill="#b98a4a" mask="url(#rcMonoMural)" opacity=".5"/>
  <rect x="818" y="255" width="14" height="590" fill="#3d0822" opacity=".35" filter="url(#rcBlur6)"/>

  {{-- warm LED light spilling onto the plum wall --}}
  <g fill="none" stroke="#ffd25a" filter="url(#rcBlur14)" opacity=".75">
    <path d="{{ $A }}" stroke-width="30"/><path d="{{ $B }}" stroke-width="22"/><path d="{{ $C }}" stroke-width="28"/>
  </g>

  {{-- arch A: damask + gold monogram --}}
  <g clip-path="url(#rcClipA)">
    <image href="{{ $damask }}" x="110" y="330" width="270" height="515" preserveAspectRatio="xMidYMid slice"/>
    <rect x="110" y="330" width="270" height="515" fill="#fbf6ea" opacity=".5"/>
    <path d="{{ $A }}" fill="none" stroke="#ffd65c" stroke-width="34" opacity=".8" filter="url(#rcBlur14)"/>
  </g>
  <path d="{{ $A }}" fill="none" stroke="#fff0a8" stroke-width="4"/>
  <g filter="url(#rcEmboss)"><rect x="159" y="470" width="172" height="249" fill="url(#rcGold)" mask="url(#rcMonoMask)"/></g>

  {{-- arch B: lit doorway with frosted glass door --}}
  <g clip-path="url(#rcClipB)">
    <rect x="420" y="398" width="108" height="447" fill="#f4f1ea"/>
    <path d="{{ $B }}" fill="none" stroke="#ffd65c" stroke-width="26" opacity=".8" filter="url(#rcBlur14)"/>
    <rect x="432" y="560" width="84" height="285" fill="url(#rcDoor)" opacity=".7" stroke="#b9bdc1" stroke-width="1.5"/>
    <path d="M440 570 L468 570 L444 640 Z" fill="#ffffff" opacity=".35"/>
    <rect x="439" y="640" width="70" height="101" fill="#8b7468" mask="url(#rcMonoDoor)" opacity=".55"/>
    <rect x="510" y="690" width="3" height="46" rx="1.5" fill="#9aa0a5"/>
  </g>
  <path d="{{ $B }}" fill="none" stroke="#fff0a8" stroke-width="3.5"/>

  {{-- arch C: damask + gold "FAB AESTHETICS — BY DR SAMREEN KHAN" --}}
  <g clip-path="url(#rcClipC)">
    <image href="{{ $damask }}" x="568" y="420" width="226" height="425" preserveAspectRatio="xMidYMid slice"/>
    <rect x="568" y="420" width="226" height="425" fill="#fbf6ea" opacity=".5"/>
    <path d="{{ $C }}" fill="none" stroke="#ffd65c" stroke-width="32" opacity=".8" filter="url(#rcBlur14)"/>
  </g>
  <path d="{{ $C }}" fill="none" stroke="#fff0a8" stroke-width="4"/>
  <g filter="url(#rcEmboss)"><rect x="584" y="548" width="194" height="75" fill="url(#rcGoldDeep)" mask="url(#rcLetters)"/></g>

  {{-- lounge (as in the clinic): round fringed rug, curved channel-tufted sofa on a gold plinth,
       scalloped shell armchair on black/gold legs, oval marble table on a dark wood X base --}}
  <g>
    <ellipse cx="860" cy="928" rx="182" ry="44" fill="none" stroke="#efe6d6" stroke-width="9" stroke-dasharray="1.6 2.4"/>
    <ellipse cx="860" cy="928" rx="172" ry="39" fill="#e6dccb"/>
    <ellipse cx="860" cy="928" rx="162" ry="35" fill="#7b3d3f"/>
    <ellipse cx="860" cy="928" rx="152" ry="31" fill="#b9aea3"/>
    <ellipse cx="860" cy="928" rx="140" ry="27" fill="#5f6b78"/>
    <ellipse cx="860" cy="928" rx="96" ry="17" fill="#8c8a91"/>
    <ellipse cx="860" cy="928" rx="50" ry="9" fill="#a78378"/>
  </g>
  <g>
    <path d="M800 764 C800 746 812 738 832 738 L1012 730 L1012 830 L800 830 Z" fill="url(#rcVelvet)"/>
    <path d="M826 742 V818 M852 740 V818 M878 739 V818 M904 738 V818 M930 736 V818 M956 735 V818 M982 734 V818 M1006 732 V818" stroke="#93626a" stroke-width="1.6" opacity=".55"/>
    <path d="M790 790 C790 768 800 758 814 760 C826 762 828 780 826 800 L824 870 L792 870 Z" fill="#c08c92"/>
    <path d="M816 762 C809 770 806 784 806 800" stroke="#a9767d" stroke-width="2" fill="none"/>
    <path d="M800 818 Q906 810 1012 816 L1012 842 Q906 836 800 846 Z" fill="#c6949a"/>
    <path d="M800 846 Q906 836 1012 842 L1012 884 Q906 878 800 878 Z" fill="#ad7c82"/>
    <path d="M824 845 V878 M850 843 V878 M876 841 V878 M902 840 V878 M928 840 V879 M954 840 V880 M980 840 V881 M1006 841 V882" stroke="#8f5e66" stroke-width="1.4" opacity=".5"/>
    <path d="M792 870 L824 870 Q906 878 1012 884 L1012 893 Q906 887 822 880 L792 880 Z" fill="url(#rcGoldV)"/>
    <rect x="834" y="756" width="52" height="46" rx="9" fill="#a8747b" transform="rotate(-6 860 779)"/>
    <path d="M846 764 L876 760" stroke="#c49299" stroke-width="2" opacity=".6"/>
    <ellipse cx="968" cy="800" rx="30" ry="15" fill="#b98288"/>
    <path d="M944 800 Q968 790 992 800" stroke="#d3a3a8" stroke-width="2" fill="none" opacity=".7"/>
  </g>
  <g>
    <path d="M598 830 C588 790 590 742 606 722 Q611 704 620 714 Q626 698 634 710 Q641 696 648 710 Q656 698 662 714 Q671 704 676 722 C692 742 694 790 684 830 Z" fill="url(#rcVelvet)"/>
    <path d="M641 822 C626 790 616 750 612 724 M641 822 C632 786 628 748 627 714 M641 822 V712 M641 822 C650 786 654 748 655 714 M641 822 C656 790 666 750 670 724" stroke="#93626a" stroke-width="1.6" fill="none" opacity=".6"/>
    <path d="M598 830 C590 800 590 770 598 752 C606 756 610 790 608 832 Z" fill="#c9989d"/>
    <path d="M684 830 C692 800 692 770 684 752 C676 756 672 790 674 832 Z" fill="#c9989d"/>
    <path d="M604 812 Q641 800 678 812 L680 830 Q641 840 602 830 Z" fill="#cc9ca1"/>
    <path d="M602 830 Q641 840 680 830 L680 850 Q641 860 602 850 Z" fill="#a9767d"/>
    <path d="M612 852 L606 890 M670 852 L676 890" stroke="#1d1715" stroke-width="5.5" stroke-linecap="round"/>
    <path d="M606.6 884 L606 891 M675.4 884 L676 891" stroke="#d9a63c" stroke-width="5.5"/>
    <path d="M624 852 L626 874 M658 852 L656 874" stroke="#1d1715" stroke-width="4"/>
  </g>
  <g>
    <path d="M780 890 V938 M924 890 V938" stroke="url(#rcWood)" stroke-width="10"/>
    <path d="M808 884 V930 M896 884 V930" stroke="#3b2318" stroke-width="8"/>
    <path d="M784 928 L900 910 M920 928 L804 910" stroke="#4a2c1f" stroke-width="6"/>
    <ellipse cx="852" cy="884" rx="86" ry="17" fill="#d9d3cd"/>
    <ellipse cx="852" cy="880" rx="86" ry="17" fill="#f7f4f0"/>
    <path d="M790 878 C812 872 826 886 850 880 M870 884 C888 878 904 884 918 878" stroke="#d6cfc7" stroke-width="1.2" fill="none"/>
    <ellipse cx="814" cy="874" rx="30" ry="6" fill="#c9cdd2"/>
    <rect x="806" y="854" width="7" height="18" rx="2" fill="#dfe9f1"/><rect x="815" y="854" width="7" height="18" rx="2" fill="#dfe9f1"/>
    <rect x="806" y="858" width="7" height="4" fill="#3d7cc0"/><rect x="815" y="858" width="7" height="4" fill="#3d7cc0"/>
    <path d="M824 872 L840 862 L846 872 Z" fill="#f3e6c8"/>
    <ellipse cx="880" cy="874" rx="13" ry="4" fill="#c9a258"/>
    <path d="M870 872 C866 860 872 852 878 846 M880 872 C880 860 884 850 890 844 M884 872 C890 864 894 858 900 856" stroke="#4f7a35" stroke-width="2.4" fill="none"/>
    <path d="M876 852 l-7 -4 M884 848 l7 -5 M893 857 l6 -2 M872 860 l-6 1" stroke="#5f8f42" stroke-width="3" stroke-linecap="round"/>
  </g>

  {{-- chandeliers --}}
  <path d="M480 0 V112" stroke="#cdb07a" stroke-width="3"/>
  <path d="M470 78 Q480 58 490 78 Q492 96 480 104 Q468 96 470 78 Z" fill="url(#rcGold)"/>
  <use href="#rcChand" x="350" y="88" width="260" height="260"/>
  <path d="M905 230 V318" stroke="#cdb07a" stroke-width="2"/>
  <path d="M900 300 Q905 290 910 300 Q911 309 905 313 Q899 309 900 300 Z" fill="url(#rcGold)"/>
  <use href="#rcChand" x="841" y="306" width="128" height="128"/>

  {{-- reception desk (as in the clinic): thick white marble top, finely fluted plum front that curves away at the
       right end, gold plinth along the bottom; on the counter: pink flowers, the gold figurine, wire basket, brochure --}}
  <path d="M296 740 L298 676 C298 664 306 658 318 658 L380 658 C392 658 400 664 400 676 L402 738 Z" fill="#1f1b1f"/>
  <path d="M316 668 V730 M349 664 V732 M382 668 V730" stroke="#353035" stroke-width="2.4"/>
  <g transform="translate(46 664)">
    <path d="M26 30 V52 M22 34 L14 44 M30 34 L38 46" stroke="#86906a" stroke-width="1.4"/>
    <path d="M16 70 C10 58 16 50 22 48 L30 48 C36 50 42 58 36 70 Z" fill="#e8b2bd" opacity=".55" stroke="#d99aa7" stroke-width="1"/>
    <g fill="#f2c6cf">
      <circle cx="12" cy="20" r="9"/><circle cx="24" cy="10" r="11"/><circle cx="38" cy="18" r="10"/><circle cx="20" cy="28" r="9"/><circle cx="34" cy="30" r="8"/><circle cx="6" cy="30" r="6"/><circle cx="46" cy="28" r="6"/>
    </g>
    <g fill="#ffffff" opacity=".7"><circle cx="16" cy="16" r="1.6"/><circle cx="27" cy="8" r="1.6"/><circle cx="36" cy="22" r="1.6"/><circle cx="22" cy="26" r="1.4"/><circle cx="10" cy="26" r="1.4"/><circle cx="42" cy="16" r="1.4"/></g>
  </g>
  <g transform="translate(118 670)">
    <ellipse cx="28" cy="58" rx="27" ry="6" fill="#a87a2c"/>
    <path d="M4 56 C0 40 8 30 18 28 L38 28 C48 30 56 40 52 56 Z" fill="url(#rcGold)"/>
    <ellipse cx="28" cy="44" rx="13" ry="11" fill="#f3d58a" opacity=".55"/>
    <path d="M10 36 C16 46 40 46 46 36" stroke="#9b6c26" stroke-width="2.4" fill="none"/>
    <circle cx="28" cy="20" r="10.5" fill="url(#rcGold)"/>
    <path d="M23 22 Q28 26 33 22" stroke="#7c5418" stroke-width="1.3" fill="none"/>
    <path d="M44 34 L50 12 M50 12 C54 10 56 14 52 16" stroke="#c9993f" stroke-width="3.4" stroke-linecap="round" fill="none"/>
    <path d="M47 18 L49 34" stroke="#c0392b" stroke-width="1.8"/>
  </g>
  <g transform="translate(232 698)">
    <path d="M0 6 L86 2 L80 26 L8 28 Z" fill="#cdbb9f" opacity=".85"/>
    <path d="M8 6 L14 27 M20 5 L24 27 M32 5 L34 27 M44 4 L44 27 M56 4 L54 27 M68 3 L64 26 M78 3 L74 26 M2 14 L82 12 M4 21 L80 19" stroke="#8f7a5c" stroke-width="1" opacity=".8"/>
  </g>
  <path d="M330 726 L384 720 L392 726 L338 732 Z" fill="#f4dfe3"/>
  <path d="M-10 730 L470 716 C512 716 516 744 488 748 L-10 770 Z" fill="url(#rcSlab)"/>
  <path d="M60 740 C120 734 180 744 240 736 M300 738 C350 730 400 740 450 728" stroke="#e3ddd6" stroke-width="1.2" fill="none"/>
  <path d="M-10 770 L488 748 C500 748 506 752 504 758 L502 768 C500 762 494 760 488 760 L-10 790 Z" fill="#dcd5cf"/>
  <g clip-path="url(#rcClipDesk)">
    <rect x="-10" y="740" width="520" height="300" fill="#741142"/>
    <path d="{{ $ribDark }}" stroke="#4a0727" stroke-width="2" opacity=".5"/>
    <path d="{{ $ribLight }}" stroke="#a53a70" stroke-width="1.1" opacity=".4"/>
    <rect x="-10" y="740" width="520" height="300" fill="url(#rcFaceShade)"/>
    <path d="M-10 790 L488 760 L502 770 L502 784 L-10 806 Z" fill="#2a0516" opacity=".28"/>
  </g>
  <path d="M502 872 C494 902 400 926 260 940 L-10 962 L-10 976 L260 954 C404 940 500 916 510 880 Z" fill="url(#rcGoldV)"/>
  <path d="M-10 976 L260 954 C404 940 500 916 510 880" stroke="#c9b08a" stroke-width="1" fill="none" opacity=".6"/>

  <rect width="1000" height="1000" fill="url(#rcVignette)"/>
</svg>
