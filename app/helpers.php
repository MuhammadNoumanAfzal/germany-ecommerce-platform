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

                // Actions & Buttons
                'action.add_to_cart' => ['de' => 'IN DEN WARENKORB', 'nl' => 'IN WINKELWAGEN', 'en' => 'ADD TO CART'],
                'action.buy_now' => ['de' => 'DIREKT ZUR KASSE', 'nl' => 'DIRECT BESTELLEN', 'en' => 'BUY IT NOW'],
                'action.view_piece' => ['de' => 'Meisterstück Ansehen', 'nl' => 'Meesterwerk Bekijken', 'en' => 'View Creation'],
            ];
        }

        $active = $lang ?: (isset($_COOKIE['mehaaj_lang']) ? $_COOKIE['mehaaj_lang'] : (request() ? request()->cookie('mehaaj_lang') : 'de'));
        if (!in_array($active, ['de', 'nl', 'en'])) $active = 'de';

        return $translations[$key][$active] ?? $translations[$key]['de'] ?? $key;
    }
}
