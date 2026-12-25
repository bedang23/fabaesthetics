<?php

/*
|--------------------------------------------------------------------------
| Design 5 treatment menu (client's own list, Nov 2026)
|--------------------------------------------------------------------------
| Design-5 only (not shared with design1–4). 'slug' links an item to an existing
| service page in the database; items without a page open the booking modal.
*/

return [

    // Home hero visual: 'reception' (the clinic's reception drawn as SVG: plum wall, lit arches, monogram, sign,
    // chandeliers, fluted desk — client's choice Dec 2026), 'arch' (just the lit sign arch),
    // 'photo' (clinic photo crossfade, design-5) or 'illustration' (generic SVG reception, design-5b/6)
    'hero' => env('D5_HERO', 'reception'),

    // Colour/typography theme: 'atelier' (espresso & bronze, design-5/5b) or 'brand' (client brand book Nov 2026:
    // Deep Blush / Cashmere / Rich Wood / Dust / Olive / Concrete, Gambetta + Inter → design-6)
    'theme' => env('D5_THEME', 'brand'),

    // Logo file per placement and theme (brand files are the client's official exports)
    'logos' => [
        'atelier' => [
            'header' => 'assets/images/logo.png', 'footer' => 'assets/images/logo.png',
            'hero' => 'd5/img/logo-champagne.png', 'mirror' => 'd5/img/logo-champagne.png', 'modal' => 'd5/img/logo-champagne.png',
        ],
        'brand' => [
            'header' => 'd5/img/brand/logo-horizontal-blush.png', 'footer' => 'd5/img/brand/logo-horizontal-pink.png',
            'hero' => 'd5/img/brand/logo-stacked-pink.png', 'mirror' => 'd5/img/brand/monogram-pink.png', 'modal' => 'd5/img/brand/logo-stacked-pink.png',
        ],
    ],

    // Home "signature" row — client asked for exactly these four, in this order.
    'signature' => [
        ['name' => 'Skin Booster', 'slug' => 'skin-booster', 'tag' => 'Hydrate · Glow',
         'text' => 'Micro-injections of hyaluronic acid and nourishing actives that hydrate from within, restore elasticity and give skin a lasting, lit-from-within glow.'],
        ['name' => 'Anti-Wrinkle', 'slug' => 'anti-wrinkle-treatment', 'tag' => 'Smooth · Refresh',
         'text' => 'Precise, natural-looking anti-wrinkle injections that soften frown lines, forehead lines and crow’s feet while keeping your expressions you.'],
        ['name' => 'Dermal Filler', 'slug' => 'dermal-filler', 'tag' => 'Restore · Define',
         'text' => 'Hyaluronic acid fillers to restore lost volume and subtly define the lips, cheeks, chin and jawline — balanced to your features.'],
        ['name' => 'Thread Lift', 'slug' => 'thread-lift-face', 'tag' => 'Lift · Contour',
         'text' => 'Dissolvable threads that lift sagging skin and stimulate fresh collagen for a firmer, contoured face — without surgery.'],
    ],

    // Filter chips on the services grid.
    'categories' => [
        'lift'     => ['label' => 'Lift & Tighten',      'icon' => 'lift'],
        'boost'    => ['label' => 'Skin Boosters',       'icon' => 'face'],
        'glow'     => ['label' => 'Glow & Facials',      'icon' => 'sparkle'],
        'peel'     => ['label' => 'Peels',               'icon' => 'drop'],
        'hair'     => ['label' => 'Hair & Regen',        'icon' => 'hair'],
        'laser'    => ['label' => 'Laser',               'icon' => 'laser'],
        'brows'    => ['label' => 'Brows & Lips',        'icon' => 'brow'],
        'wellness' => ['label' => 'Wellness',            'icon' => 'check'],
    ],

    // "Our services — Skin tightening, face lift & beyond" (client's handwritten list)
    'services' => [
        ['name' => 'HIFU', 'cat' => 'lift', 'slug' => 'hifu',
         'text' => 'High-intensity focused ultrasound that lifts the jawline, cheeks and neck by building deep collagen — no needles, no downtime.'],
        ['name' => 'RF (Radiofrequency)', 'cat' => 'lift', 'slug' => 'radio-frequency',
         'text' => 'Gentle radiofrequency warmth that firms loose skin, softens fine lines and sharpens facial contours over a course of sessions.'],
        ['name' => 'MNRF', 'cat' => 'lift', 'slug' => 'microneedling-rf',
         'text' => 'Microneedling combined with radiofrequency to smooth acne scars, tighten pores and firm the skin.'],
        ['name' => 'Butt Lift', 'cat' => 'lift', 'slug' => null,
         'text' => 'Non-surgical lifting and contouring with collagen-stimulating injectables for fuller, more lifted curves.'],
        ['name' => 'Microneedling', 'cat' => 'lift', 'slug' => 'microneedling',
         'text' => 'Collagen-induction therapy that refines texture, scars and open pores for smoother, healthier skin.'],

        ['name' => 'Profhilo', 'cat' => 'boost', 'slug' => null,
         'text' => 'An injectable hyaluronic acid bio-remodeller that deeply hydrates and tightens lax skin on the face and neck.'],
        ['name' => 'Skinvive', 'cat' => 'boost', 'slug' => null,
         'text' => 'Micro-droplet hyaluronic acid that smooths texture and leaves a lasting, dewy glow.'],
        ['name' => 'Vital', 'cat' => 'boost', 'slug' => null,
         'text' => 'A fine hyaluronic acid booster that improves hydration, elasticity and radiance from within.'],
        ['name' => 'NCTF', 'cat' => 'boost', 'slug' => null,
         'text' => 'A poly-revitalising skin booster with hyaluronic acid, vitamins and amino acids that revives dull, tired skin.'],
        ['name' => 'Mesohyal Booster', 'cat' => 'boost', 'slug' => null,
         'text' => 'Hyaluronic acid mesotherapy for deep hydration, plumpness and a fresh, even tone.'],
        ['name' => 'Lumi Eyes', 'cat' => 'boost', 'slug' => null,
         'text' => 'A dedicated under-eye booster that targets dark circles, fine lines and crepey skin around the eyes.'],
        ['name' => 'Lumi Naju', 'cat' => 'boost', 'slug' => null,
         'text' => 'A Lumi skin-booster protocol for luminous, hydrated and visibly even-toned skin.'],

        ['name' => 'Glow Mesoinfusion', 'cat' => 'glow', 'slug' => null,
         'text' => 'Needle-free infusion of vitamins, antioxidants and hyaluronic acid for an instant, event-ready glow.'],
        ['name' => 'Hydrafacial', 'cat' => 'glow', 'slug' => 'hydrafacial',
         'text' => 'Cleanse, exfoliate, extract and hydrate in one relaxing session for instantly fresh, clear skin.'],
        ['name' => 'Dermaplaning', 'cat' => 'glow', 'slug' => null,
         'text' => 'Precise blade exfoliation that lifts dead skin and peach fuzz for a smooth, luminous base.'],
        ['name' => 'Pink Glow', 'cat' => 'glow', 'slug' => null,
         'text' => 'A brightening treatment that refreshes dull, tired skin and leaves a soft, rosy glow.'],

        ['name' => 'Cosmelan Peel', 'cat' => 'peel', 'slug' => null,
         'text' => 'A professional depigmentation peel for stubborn melasma, dark spots and uneven skin tone.'],
        ['name' => 'Yellow Peel', 'cat' => 'peel', 'slug' => null,
         'text' => 'A retinol-based peel that brightens, refines texture and fades pigmentation with minimal downtime.'],
        ['name' => 'Inno Peel', 'cat' => 'peel', 'slug' => null,
         'text' => 'Medical-grade peels that target acne, dullness and pigmentation for clearer, brighter skin.'],

        ['name' => 'PRP', 'cat' => 'hair', 'slug' => null,
         'text' => 'Platelet-rich plasma from your own blood to naturally stimulate hair growth and skin renewal.'],
        ['name' => 'GFC', 'cat' => 'hair', 'slug' => 'gfc-hair-treatment',
         'text' => 'Growth factor concentrate that strengthens roots, reduces hair fall and improves density.'],
        ['name' => 'Hair Advanced Growth Therapy', 'cat' => 'hair', 'slug' => 'hair-regrowth-treatment',
         'text' => 'A customised protocol of scalp boosters and regenerative treatments for thinning hair and hair fall.'],
        ['name' => 'Exosomes', 'cat' => 'hair', 'slug' => null,
         'text' => 'Next-generation regenerative therapy that supports hair density and skin repair.'],

        ['name' => 'Laser Hair Removal', 'cat' => 'laser', 'slug' => 'laser-hair-removal',
         'text' => 'Long-lasting reduction of unwanted hair on the face and body with medical-grade laser technology.'],
        ['name' => 'Pico Laser', 'cat' => 'laser', 'slug' => null,
         'text' => 'Ultra-short pulse laser that breaks down pigmentation, melasma and acne marks with minimal downtime.'],

        ['name' => 'Microblading', 'cat' => 'brows', 'slug' => 'eyebrow-microblading',
         'text' => 'Hair-like semi-permanent strokes that fill, shape and define brows for a natural, groomed look.'],
        ['name' => 'Lip Blush', 'cat' => 'brows', 'slug' => 'lip-micropigmentation',
         'text' => 'A soft semi-permanent tint that evens lip colour and enhances shape and definition.'],

        ['name' => 'NAD+', 'cat' => 'wellness', 'slug' => null,
         'text' => 'NAD+ therapy to support cellular energy, repair and healthy ageing from within.'],
        ['name' => 'IV Glutathione', 'cat' => 'wellness', 'slug' => null,
         'text' => 'An antioxidant drip that supports a brighter, more even complexion and overall wellness.'],
    ],
];
