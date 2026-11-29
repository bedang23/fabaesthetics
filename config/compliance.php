<?php

/*
|--------------------------------------------------------------------------
| Medical advertising compliance
|--------------------------------------------------------------------------
| Drug brand names must not appear anywhere on the public website (NMC / medical
| council guideline). The admin panel refuses to save these words, the SEO dashboard
| flags them, and `php artisan content:compliance` scans the database and every
| rendered page (`--fix` rewrites existing content with the rules below).
*/

return [

    // Matched case-insensitively anywhere: text, URLs, image names, structured data
    'banned_terms' => ['botox', 'dysport', 'xeomin'],

    // Used when a banned term appears inside a slug / URL path
    'slug_replacements' => ['botox' => 'anti-wrinkle'],

    /*
     | Text rewrites for existing content, applied in order (case-insensitive, `~` delimiters).
     | `_` in a pattern means "one or more spaces, incl. &nbsp;". The replacement gets a capital
     | first letter only at the start of a sentence / heading (brand names are always capitalised).
     */
    'rules' => [
        // Brand comparison sentence on the old treatment page: drop it
        '~Many brands make botulinum toxin, but [^<]*?from Europe\.~' => '',
        '~micro(?:-|_)botox~'                         => 'micro-dose anti-wrinkle treatment',
        '~meso(?:-|_)botox~'                          => 'meso anti-wrinkle treatment',
        '~baby_botox~'                                => 'baby anti-wrinkle treatment',
        '~botox_(&amp;|&|and)_fillers?~'              => 'anti-wrinkle injections $1 fillers',
        '~botox_anti-wrinkle_(injections?)~'          => 'anti-wrinkle $1',
        '~botox_lip_flip~'                            => 'anti-wrinkle lip flip',
        '~botox_(facelift|face_lift)~'                => 'anti-wrinkle facelift',
        '~botox_brow(?:_)?lift~'                      => 'anti-wrinkle brow lift',
        '~botox_for_hyperhidrosis~'                   => 'injection treatment for hyperhidrosis',
        '~inject_botox~'                              => 'inject the anti-wrinkle medicine',
        '~botox_needle~'                              => 'injection needle',
        '~botox(?:-|_)(injections?)~'                 => 'anti-wrinkle $1',
        '~botox_(treatments?|procedures?|sessions?|results?|aftercare|costs?|prices?|experts?|clinics?|doctors?|training|techniques?|care|advice)\b~' => 'anti-wrinkle $1',
        '~botox_are\b~'                               => 'anti-wrinkle injections are',
        '~\bbotox\b~'                                 => 'anti-wrinkle treatment',
        '~\b(dysport|xeomin)\b~'                      => 'other approved products',
    ],
];
