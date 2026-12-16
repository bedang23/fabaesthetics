<?php

/*
|--------------------------------------------------------------------------
| Clinic profile — single source of truth for NAP, tracking and home content
|--------------------------------------------------------------------------
| Used by every page template and by the JSON-LD structured data. Keep the
| name / address / phone identical to the Google Business Profile listing.
*/

return [

    'name'        => 'Fab Aesthetics',
    'timezone'    => 'Asia/Kolkata', // dates in the admin panel (stored in UTC)
    'legal_name'  => 'Fab Aesthetics – Dr. Samreen Khan',
    'tagline'     => 'Skin, Hair & Aesthetic Clinic in Andheri West, Mumbai',
    'url'         => env('APP_URL', 'https://fabaesthetics.in'),
    'logo'        => 'assets/images/logo.png',
    'default_og'  => 'assets/images/og-default.jpg', // 1200x630, reception signage
    'founded'     => null,

    'doctor' => [
        'name'        => 'Dr. Samreen Khan',
        'role'        => 'Clinical Head & Aesthetic Cosmetologist',
        'image'       => 'assets/images/dr-samreen-khan-portrait.jpg', // portrait, at the new clinic
        'headshot'    => 'assets/images/dr-samreen-khan-headshot.jpg', // square, for round author avatars
        'alma_mater'  => 'Maharashtra University of Health Sciences (MUHS), Nashik',
        'short'       => 'Dr. Samreen Khan is the clinical head at Fab Aesthetics. She has graduated from the prestigious Maharashtra University of Health Sciences (MUHS), Nasik and is a proud “Gold medalist”. She is an internationally trained aesthetic cosmetologist.',
        'long'        => 'Dr. Samreen has worked with renowned surgeons across the country. She routinely hosts her own staff, honing their skills through training by renowned cosmetology dermatologists and surgeons on a periodic basis. Dr. Samreen Khan specializes in non-invasive aesthetic cosmetology procedures. She has expertise in anti-ageing treatments, skin rejuvenation treatments, laser treatments, eyebrow reshaping, fillers and lip lightening to name a few. We provide a wide range of skincare and minimally invasive procedures, all performed to the highest of medical standards.',
        'credentials' => ['Gold Medalist – MUHS', 'Internationally trained aesthetic cosmetologist', 'Specialist in non-invasive aesthetic procedures'],
        'expertise'   => ['Anti-ageing', 'Skin rejuvenation', 'Laser treatments', 'Dermal fillers', 'Thread lifts', 'Eyebrow reshaping', 'Lip lightening', 'Hair restoration'],
    ],

    'phone'         => '+918433966645',
    'phone_display' => '+91 84339 66645',
    'whatsapp'      => '918433966645',
    'whatsapp_text' => 'Hi Fab Aesthetics, I would like to book a consultation.',
    'email'         => 'info@fabaesthetics.in',

    'address' => [
        'line1'    => 'Unit no. 110, 1st floor, Vicino Mega Mall',
        'line2'    => 'Off New Link Road, Oshiwara',
        'locality' => 'Andheri West',
        'city'     => 'Mumbai',
        'region'   => 'Maharashtra',
        'postcode' => '400102',
        'country'  => 'IN',
    ],
    'map_link'  => 'https://maps.app.goo.gl/UxFP5oBspH9DALYy9',
    'map_embed' => 'https://www.google.com/maps?q=Fab+Aesthetics+Dr+Samreen+Khan+Vicino+Mega+Mall+Oshiwara+Andheri+West+Mumbai&output=embed',
    // Set real coordinates / hours to enrich the LocalBusiness schema (left out while unknown)
    'geo'   => null, // ['lat' => 19.14, 'lng' => 72.83]
    'hours' => null, // [['days' => ['Monday','Tuesday'], 'opens' => '11:00', 'closes' => '20:00']]
    'area_served' => ['Andheri West', 'Oshiwara', 'Lokhandwala', 'Jogeshwari', 'Goregaon', 'Versova', 'Juhu', 'Mumbai'],

    'social' => [
        'instagram' => 'https://www.instagram.com/fabaestheticsmumbai',
        'facebook'  => 'https://www.facebook.com/share/zgPr6E4zjWT5gbgb/',
        'youtube'   => 'https://youtube.com/@skinclinicmumbai-fabaesthe1467',
    ],

    'tracking' => [
        'ga4'                   => env('GA4_ID', 'G-YV396CZQPD'),
        'google_ads'            => env('GOOGLE_ADS_ID', 'AW-660912399'),
        'ads_conversion_label'  => env('GOOGLE_ADS_CONVERSION_LABEL'), // e.g. AbCdEfGh123 → fires on /form-success
        'google_verification'   => 'd7HHs-5r-f4iQC9k4KoR8Q7_qQ7_1LN3pDFp78QHi0c',
        'facebook_verification' => 'zw8ct27kxgrjqd0i9lmyp3c1fdipyy',
    ],

    'rating' => ['value' => '4.9', 'count' => 195, 'source' => 'Google'],

    'reviews' => [
        ['name' => 'Twinkle Matta', 'text' => 'Best Dermatologist in town! Couldn’t go to any other doctor. My skin went from bad to fab in no time.', 'topic' => 'Skin care'],
        ['name' => 'Nida Shaikh', 'text' => 'I did my pigmentation treatment at Fab Aesthetics clinic. Thank you Dr. Samreen Khan for your proper guidance. My face is much better now. Highly recommended.', 'topic' => 'Pigmentation'],
    ],

    'celebrities' => [
        ['name' => 'Dixita Patel', 'image' => 'assets/images/celebs/dixita-patel.jpg'],
        ['name' => 'Richa Rathore', 'image' => 'assets/images/celebs/richa-rathore.jpg'],
        ['name' => 'Sonam Arora', 'image' => 'assets/images/celebs/sonam-arora.jpg'],
    ],

    'team_photo' => [
        'image'   => 'assets/images/clinic/team-opening-day.jpg',
        'alt'     => 'Dr. Samreen Khan with the Fab Aesthetics team at the clinic opening',
        'caption' => 'Dr. Samreen and the team at the opening of the clinic',
    ],

    'clinic_photos' => [
        ['image' => 'assets/images/clinic/reception-lounge.jpg', 'alt' => 'Reception and waiting lounge at Fab Aesthetics, Andheri West'],
        ['image' => 'assets/images/clinic/consultation-room.jpg', 'alt' => 'Consultation room at Fab Aesthetics clinic, Oshiwara'],
        ['image' => 'assets/images/clinic/treatment-suite.jpg', 'alt' => 'Private treatment suite at Fab Aesthetics'],
    ],

    // Real patient results (keys match service slugs so pages can cross-link)
    'before_after' => [
        ['title' => 'Anti-Wrinkle Injections', 'service' => 'anti-wrinkle-treatment', 'image' => 'assets/images/before-after/anti-wrinkle.jpg'],
        ['title' => 'Lip Filler', 'service' => 'lip-filler', 'image' => 'assets/images/before-after/lip-filler.jpg'],
        ['title' => 'Cheek Lift', 'service' => 'cheek-filler', 'image' => 'assets/images/before-after/cheek-lift.jpg'],
        ['title' => 'Nose Filler', 'service' => 'nose-filler', 'image' => 'assets/images/before-after/nose-filler.jpg'],
        ['title' => 'Thread Lift', 'service' => 'thread-lift-face', 'image' => 'assets/images/before-after/thread-lift.jpg'],
        ['title' => 'Hand Filler', 'service' => 'hand-filler', 'image' => 'assets/images/before-after/hand-filler.jpg'],
    ],

    // YouTube videos — rendered as click-to-load facades (no iframe until the visitor presses play)
    'videos' => [
        ['id' => 'LuX8SFtAV70', 'title' => 'Explore Fab Aesthetics: Dr. Samreen Khan’s Vision and Journey', 'date' => '2024-08-24', 'duration' => 109,
         'description' => 'To provide personalized and advanced skincare solutions, enhancing the natural beauty and health of every patient — a dedicated pursuit of excellence in dermatology, blending cutting-edge treatments with compassionate care.'],
        ['id' => 'B0VkyEChv6Y', 'title' => 'Vampire Facial Treatment with Dr. Samreen Khan', 'date' => '2024-08-24', 'duration' => 45, 'service' => 'vampire-facial',
         'description' => 'Discover the rejuvenating effects of the Vampire Facial with Dr. Samreen Khan at Fab Aesthetics — an advanced treatment that revitalizes your skin and enhances your natural glow.'],
        ['id' => '5cKSxW5XXQM', 'title' => 'Glow with Hydrafacial by Dr. Samreen Khan', 'date' => '2024-09-26', 'duration' => 79, 'service' => 'hydrafacial',
         'description' => 'Hydrafacial is a non-invasive treatment that cleanses, exfoliates and hydrates your skin, leaving it fresh and radiant. Whether you’re looking to combat acne, reduce fine lines or simply pamper your skin, it suits all skin types.'],
        ['id' => 't60kzrVw3Cc', 'title' => 'Laser Facial Treatment by Dr. Samreen Khan', 'date' => '2024-09-26', 'duration' => 65, 'service' => 'carbon-facial',
         'description' => 'A non-invasive laser facial that targets fine lines, pigmentation and acne scars for a radiant, youthful glow. Dr. Khan explains how the laser improves skin texture and tone.'],
        ['id' => 'RH9c8W6whBs', 'title' => 'Dermapen 4 Treatment by Dr. Samreen Khan', 'date' => '2024-08-24', 'duration' => 49, 'service' => 'dermapen',
         'description' => 'Dermapen 4 reduces fine lines, wrinkles and acne scars while promoting collagen production for a smoother, more youthful complexion.'],
        ['id' => 'a6hatTJIVKo', 'title' => 'Skin Transformation – Client Success Story', 'date' => '2024-08-24', 'duration' => 62,
         'description' => 'A Fab Aesthetics client shares her skin transformation journey with Dr. Samreen Khan.'],
        ['id' => 'raC-DvuEaj4', 'title' => 'Client Testimonial: Exceptional Care and Warmth at Fab Aesthetics', 'date' => '2024-08-24', 'duration' => 158,
         'description' => 'Having successfully treated patients for more than a decade, we would like to share what our clients say about us.'],
    ],

    'stats' => [
        ['value' => '10+', 'label' => 'Years of clinical experience'],
        ['value' => '4.9★', 'label' => 'Google rating from 195+ reviews'],
        ['value' => '55+', 'label' => 'Advanced skin & hair treatments'],
        ['value' => 'Gold', 'label' => 'Medalist, MUHS'],
    ],

    // Home page FAQs (also emitted as FAQPage structured data)
    'faqs' => [
        ['q' => 'Where is Fab Aesthetics located?', 'a' => 'Fab Aesthetics – Dr. Samreen Khan is at Unit no. 110, 1st floor, Vicino Mega Mall, Off New Link Road, Oshiwara, Andheri West, Mumbai 400102 — easily reachable from Lokhandwala, Jogeshwari, Goregaon, Versova and Juhu.'],
        ['q' => 'Who performs the treatments?', 'a' => 'Treatments are planned and led by Dr. Samreen Khan, the clinical head of Fab Aesthetics — a Gold Medalist from MUHS and an internationally trained aesthetic cosmetologist who specialises in non-invasive aesthetic procedures.'],
        ['q' => 'Which treatments do you offer?', 'a' => 'We offer advanced skin treatments (acne, acne scars, pigmentation, dark circles), anti-ageing injectables (anti-wrinkle injections and dermal fillers), thread lifts, HIFU and radio-frequency skin tightening, medi-facials such as Hydrafacial, microneedling and Dermapen, laser hair reduction, hair-fall and hair-regrowth treatments, and brow & lip micropigmentation.'],
        ['q' => 'How do I book a consultation?', 'a' => 'Call or WhatsApp us on +91 84339 66645, email info@fabaesthetics.in, or fill in the appointment form on this website. Our team will confirm a convenient slot with Dr. Samreen Khan.'],
        ['q' => 'Do I need a consultation before a treatment?', 'a' => 'Yes. Every plan starts with a consultation to assess and identify your skin or hair concern, so we can recommend the right treatment, number of sessions and aftercare for the best results.'],
        ['q' => 'Are your treatments affordable?', 'a' => 'Our team aims to provide the best of service at the most affordable rates. The cost depends on the treatment and number of sessions you need — we share a clear, personalised quote after your consultation.'],
    ],
];
