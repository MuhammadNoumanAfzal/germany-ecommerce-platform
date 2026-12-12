<?php

if (!function_exists('__m')) {
    function __m($key, $lang = null) {
        static $translations = null;
        if ($translations === null) {
            $translations = [
                // Navbar
                'nav.home' => ['de' => 'Startseite', 'nl' => 'Home', 'en' => 'Home'],
                'nav.collections' => ['de' => 'Kollektionen', 'nl' => 'Collecties', 'en' => 'Collections'],
                'nav.shop_all' => ['de' => 'Alle Meisterstücke', 'nl' => 'Alle Producten', 'en' => 'Shop All'],
                'nav.deals' => ['de' => 'Angebote', 'nl' => 'Aanbiedingen', 'en' => 'Deals'],
                'nav.about' => ['de' => 'Über Uns', 'nl' => 'Over Ons', 'en' => 'About'],
                'nav.gifting' => ['de' => 'Geschenke', 'nl' => 'Cadeaus', 'en' => 'Gifting'],
                'nav.our_story' => ['de' => 'Über Uns', 'nl' => 'Over Ons', 'en' => 'About'],
                'nav.contact' => ['de' => 'Kontakt', 'nl' => 'Contact', 'en' => 'Contact'],
                'nav.track_order' => ['de' => 'Sendungsverfolgung', 'nl' => 'Bestelling Volgen', 'en' => 'Track Order'],
                'nav.search_placeholder' => ['de' => 'Meisterstücke, Duffles, Gürtel suchen...', 'nl' => 'Zoek creaties, tassen, riemen...', 'en' => 'Search creations, duffles, belts...'],
                'nav.all_collections' => ['de' => 'Alle Meisterstücke ansehen', 'nl' => 'Alle collecties bekijken', 'en' => 'Explore All Creations'],
                'nav.view_collection' => ['de' => 'Kollektion Ansehen', 'nl' => 'Collectie Bekijken', 'en' => 'View Collection'],
                'nav.bag' => ['de' => 'Warenkorb', 'nl' => 'Winkelmand', 'en' => 'Bag'],

                // Hero Slider
                'hero.badge' => ['de' => 'Maison MEHAAJ • Deutschland & EU', 'nl' => 'Maison MEHAAJ • Duitsland & EU', 'en' => 'Maison MEHAAJ • Germany & EU'],
                'hero.title_1' => ['de' => 'Luxus in Ihrer Tasche.', 'nl' => 'Luxe in uw zak.', 'en' => 'Luxury in your pocket.'],
                'hero.subtitle_1' => ['de' => 'Die Brown Swiss Edition.', 'nl' => 'De Brown Swiss Editie.', 'en' => 'The Brown Swiss Edit.'],
                'hero.desc_1' => [
                    'de' => 'Handgefertigte Weekender aus Fellleder und maßgefertigte Lederaccessoires für anspruchsvolle europäische Reisende. Meisterlich verarbeitet für Ihre feinsten Reisen.',
                    'nl' => 'Handgemaakte weekendtassen van koeienhuid en lederen accessoires voor veeleisende Europese reizigers. Vervaardigd met meesterschap voor uw mooiste reizen.',
                    'en' => 'Handcrafted hair-on cowhide weekender bags and bespoke leather accessories sculpted for discerning European travelers. Engineered with enduring artistry to accompany your finest journeys.'
                ],
                'hero.explore' => ['de' => 'Kollektion Entdecken', 'nl' => 'Collectie Ontdekken', 'en' => 'Explore Collection'],
                'hero.weekenders' => ['de' => 'Die Weekender', 'nl' => 'De Weekendtassen', 'en' => 'The Weekenders'],
                'hero.pill_1' => ['de' => '100% Echtes Vollnarben-Fellleder', 'nl' => '100% Echte Koeienhuid', 'en' => '100% Genuine Hair-on Hide'],
                'hero.pill_2' => ['de' => 'Klimaneutraler DHL Expressversand (DE & EU)', 'nl' => 'Snelle levering in Duitsland & EU', 'en' => 'Fast Delivery Across Germany & EU'],

                // Slide 2: Holstein Friesian
                'hero.badge_2' => ['de' => 'Haute Couture Runway • Herbst / Winter', 'nl' => 'Haute Couture Runway • Herfst / Winter', 'en' => 'Couture Runway • Autumn / Winter'],
                'hero.title_2' => ['de' => 'Monochrome Eleganz.', 'nl' => 'Monochrome Elegantie.', 'en' => 'Monochrome Elegance.'],
                'hero.subtitle_2' => ['de' => 'Holstein Friesian Totes.', 'nl' => 'Holstein Friesian Tassen.', 'en' => 'Holstein Friesian Totes.'],
                'hero.desc_2' => [
                    'de' => 'Markante schwarz-weiße Naturfell-Silhouetten, handgefertigt mit strukturierten Ledergriffen und edlen Palladium-Beschlägen. Ein Meisterwerk moderner europäischer Haute Maroquinerie.',
                    'nl' => 'Gewaagde zwart-witte silhouetten van natuurlijke koeienhuid, vervaardigd met gestructureerde lederen handvatten en palladium details. Een meesterwerk van moderne Europese haute couture.',
                    'en' => 'Bold black-and-white natural cowhide silhouettes sculpted with structured white leather handles and palladium fittings. A statement piece of modern European high couture.'
                ],
                'hero.discover_totes' => ['de' => 'Totes Entdecken', 'nl' => 'Tassen Ontdekken', 'en' => 'Discover Totes'],
                'hero.view_lookbook' => ['de' => 'Lookbook Ansehen', 'nl' => 'Lookbook Bekijken', 'en' => 'View Lookbook'],
                'hero.pill_texture' => ['de' => 'Reine Naturfell-Struktur', 'nl' => 'Puur Koeienhuid Reliëf', 'en' => 'Pure Hair-On Hide Texture'],
                'hero.pill_mastercraft' => ['de' => 'Traditionelle Meisterhandarbeit', 'nl' => 'Ambachtelijk Meesterschap', 'en' => 'Artisanal Mastercraft'],

                // Slide 3: Wallets
                'hero.badge_3' => ['de' => 'Die Signatur • Luxus in Ihrer Tasche', 'nl' => 'De Signatuur • Luxe in uw zak', 'en' => 'The Signature • Luxury In Your Pocket'],
                'hero.title_3' => ['de' => 'Schlank in der Tasche.', 'nl' => 'Slank in de zak.', 'en' => 'Slim in Pocket.'],
                'hero.subtitle_3' => ['de' => 'Ein Erbstück in der Hand.', 'nl' => 'Een erfstuk in de hand.', 'en' => 'Heirloom in Hand.'],
                'hero.desc_3' => [
                    'de' => 'Handpolierte Bifold-Geldbörsen und schlanke Kartenetuis aus pflanzlich gegerbtem Vollnarbenleder. Zertifizierter RFID-Schutz für mühelose Eleganz ohne aufzutragen.',
                    'nl' => 'Handgepolijste bifold portemonnees en slanke pashouders van plantaardig gelooid volnerfleer. Gecertificeerde RFID-bescherming voor moeiteloos dagelijks gemak.',
                    'en' => 'Hand-burnished bifold wallets and slim cardholders sculpted from full-grain vegetable-tanned hides. Certified RFID protection tailored for effortless everyday carry without bulk.'
                ],
                'hero.shop_wallets' => ['de' => 'Geldbörsen & Sets', 'nl' => 'Portemonnees & Sets', 'en' => 'Shop Wallets & Sets'],
                'hero.curated_sets' => ['de' => 'Kuratierte Sets', 'nl' => 'Samengestelde Sets', 'en' => 'Curated Sets'],

                // Actions & Buttons
                'action.add_to_cart' => ['de' => 'IN DEN WARENKORB', 'nl' => 'IN WINKELWAGEN', 'en' => 'ADD TO CART'],
                'action.buy_now' => ['de' => 'DIREKT ZUR KASSE', 'nl' => 'DIRECT BESTELLEN', 'en' => 'BUY IT NOW'],
                'action.view_piece' => ['de' => 'Meisterstück Ansehen', 'nl' => 'Meesterwerk Bekijken', 'en' => 'View Creation'],
            ];
        }

        $active = $lang ?: (isset($_COOKIE['mehaaj_lang']) ? $_COOKIE['mehaaj_lang'] : (request() ? request()->cookie('mehaaj_lang') : 'en'));
        if (!in_array($active, ['de', 'nl', 'en'])) $active = 'en';

        return $translations[$key][$active] ?? $translations[$key]['en'] ?? $key;
    }
}
