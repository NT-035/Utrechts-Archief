<?php
/**
 * Inhoud – Ontmoet de Oudegracht
 *
 * Gebaseerd op 'Bronmateriaal_en_info.pdf' van Het Utrechts Archief:
 * - Het fragment van de film start net vóór de Gaardbrug en eindigt bij het stadhuis
 *   onder de Stadhuisbrug.
 * - De bruggen zijn de ijkpunten (1, 2, 3, 5); de tussenliggende plekken hebben een
 *   letter (1a, 1b, …). Bij plekken met meer dan drie afbeeldingen is een selectie gemaakt.
 * - De afbeeldingen komen uit de beeldbank van HUA (hetutrechtsarchief.nl/beeld/…).
 *
 * De tijdstippen zijn afgestemd op de film (± 3 minuten). Controleer en verfijn ze in
 * het CMS met 'Gebruik huidige videotijd'.
 */

declare(strict_types=1);

const SEED_VIDEO_DUUR = 182; // seconden (lengte van de film van HUA)

/**
 * Grachtlijn van net voor de Gaardbrug tot onder de Stadhuisbrug: [lat, lng, tijdstip in s].
 * De tijdstippen van de bruggen zijn afgelezen uit de film; null = evenredig met de afstand ertussen.
 * Geometrie: © OpenStreetMap-bijdragers (ODbL).
 */
const SEED_ROUTE = [
    [52.088500, 5.121400, 0],    // begin van de film (titelkaart)
    [52.088500, 5.121400, 8],
    [52.088850, 5.121290, null],
    [52.089204, 5.121169, 46],   // onder de Gaardbrug
    [52.089293, 5.121127, null],
    [52.089413, 5.121071, null],
    [52.089529, 5.121005, null],
    [52.089645, 5.120916, null],
    [52.089819, 5.120765, null],
    [52.090019, 5.120593, null],
    [52.090328, 5.120420, null],
    [52.090393, 5.120397, 102],  // onder de Maartensbrug
    [52.090691, 5.120275, null],
    [52.090939, 5.120220, null],
    [52.090969, 5.120205, 130],  // onder de Kalisbrug
    [52.091017, 5.120190, null],
    [52.091152, 5.120127, null],
    [52.091289, 5.120012, null],
    [52.091409, 5.119858, 152],  // de Stadhuisbrug in
    [52.091560, 5.119560, 182],  // einde: onder de Stadhuisbrug, bij het stadhuis
];

/** Introductie (startscherm). */
const SEED_INTRO = 'Tussen de Gaardbrug en de Bezembrug ligt een bijzonder stuk van de Utrechtse Oudegracht. '
    . 'Je vindt er historische bruggen, oude handelshuizen, werfkelders en sporen van het middeleeuwse handelsleven. '
    . 'Een aantal plekken worden tijdens het boottochtje uitgelicht.';

/**
 * Infopunten in de volgorde van de route.
 * [code uit het bronmateriaal, titel, tijdstip (s), lat, lng, korte tekst, uitleg, wist je dat]
 */
const SEED_PUNTEN = [
    ['1', 'De Gaardbrug', 34, 52.088980, 5.121245,
        'De Gaardbrug is een van de bruggen over de Utrechtse Oudegracht.',
        'De brug ontleent haar naam aan de vroegere bisschoppelijke tuin, die ook wel de ‘gaard’ werd genoemd. Vanaf de brug is er zicht op de Oudegracht en de Domtoren, dit maakt het een populaire plek om foto’s te maken.',
        'Wist je dat ‘gaard’ een oud woord is voor tuin?'],
    ['1a', 'De middeleeuwse werven en werfkelders', 54, 52.089389, 5.121082,
        'Langs de gracht zie je de bijzondere combinatie van een hoger gelegen straat en een lager gelegen werf aan het water.',
        'Handelaren gebruikten de werfkelders om goederen op te slaan en rechtstreeks vanaf schepen aan te voeren. Zo groeide de Oudegracht uit tot een belangrijke handelsroute door de stad.',
        null],
    ['1b', 'Café De Postillon', 64, 52.089599, 5.120952,
        'Bij de Gaardbrug staat Café De Postillon, op de hoek van de Lijnmarkt (nummer 50).',
        'Kijk naar de oude foto’s: zo zag het café er vroeger uit. Herken je het gebouw in de film?',
        null],
    ['1c', 'Lijnmarkt en Lichte Gaard', 76, 52.089839, 5.120748,
        'Links zie je de achterkanten van de huizen aan de Lijnmarkt, rechts ligt de Lichte Gaard.',
        'Verderop zie je de Maartensbrug al liggen. Op een van de oude foto’s hangen in de winter grote ijspegels aan de afvoeren naar de gracht, onder de Lichte Gaard.',
        null],
    ['2', 'De Maartensbrug', 90, 52.090129, 5.120531,
        'De Maartensbrug is de oudste brug over de Utrechtse Oudegracht.',
        'De brug werd oorspronkelijk de Borchbrug genoemd, omdat hij toegang gaf tot de bisschoppelijke burcht op de plek van het huidige Domplein. De eerste stenen brug werd in 1404 gebouwd en in 1906 verbreed om ruimte te maken voor het toenemende verkeer en de paardentram. De huidige naam verwijst naar Sint-Maarten, de beschermheilige van Utrecht.',
        'Wist je dat de eerste stenen brug hier al in 1404 werd gebouwd?'],
    ['2a', 'De Vismarkt', 112, 52.090592, 5.120316,
        'De Vismarkt is de oudste markt van Utrecht.',
        'Al eeuwenlang wordt op het gedeelte van de Oudegracht tussen de Stadhuisbrug en de Maartensbrug vis verhandeld. Dit deel van de gracht ontleent zijn naam dan ook aan de markt.',
        null],
    ['3', 'De Kalisbrug', 122, 52.090794, 5.120252,
        'De Kalisbrug, ook wel Visbrug genoemd, vormde een belangrijk onderdeel van de Vismarkt en diende als visafslag.',
        'Wanneer er voldoende vis was aangevoerd, kondigde de stadsomroeper de verkoop aan. De vis werd vers gehouden in viskaren die in de gracht hingen en verkocht vanaf visbanken op de brug. De traditionele vismarkt verdween aan het begin van de 20e eeuw, maar in de winkels aan de Vismarkt bleven nog lange tijd visverkopers actief. De laatste traditionele viswinkel sloot in 1970.',
        'Wist je dat de vis vers bleef in viskaren die in de gracht hingen?'],
    ['5', 'De Stadhuisbrug en het stadhuis', 146, 52.091306, 5.119990,
        'De Stadhuisbrug dankt haar naam aan het Utrechtse stadhuis dat direct aan de brug ligt.',
        'Op deze plek zetelde het stadsbestuur al vanaf de 14e eeuw. De brug ontstond in de 16e eeuw, toen twee bestaande bruggen, de Broodbrug en de Huidenbrug, met elkaar werden verbonden en overkluisd. Het plein dat hierdoor ontstond, werd gebruikt voor openbare afkondigingen van besluiten van het stadsbestuur en kreeg later de naam Stadhuisbrug.',
        'Wist je dat de Stadhuisbrug eigenlijk uit twee oude bruggen bestaat?'],
];

/**
 * Bronnen uit de beeldbank van HUA: [code punt, catalogusnummer, titel, bijschrift, maker].
 * Bestanden staan in uploads/hua/<catalogusnummer>.jpg.
 */
const SEED_BRONNEN = [
    ['1', '903109', 'Uitzicht vanaf de Gaardbrug', 'Gezicht op de Oudegracht vanaf de Gaardbrug, met links de achtergevels van de panden aan de Lijnmarkt en rechts de Donkere Gaard.', 'Het Utrechts Archief'],
    ['1', '22122', 'Onder de boog van de Gaardbrug', 'Doorkijk onder de boog van de Gaardbrug, met op de achtergrond de Maartensbrug en rechts de Donkere Gaard.', 'C. Stevens'],
    ['1a', '67316', 'Werfkelder bij Oudegracht 190', 'De werfkelder ter hoogte van het pand Oudegracht 190, met links een gedeelte van de Gaardbrug.', 'Gemeentearchief Utrecht'],
    ['1b', '906087', 'Café de Postillon', 'De voorgevel van het pand Lijnmarkt 50 (Café de Postillon) bij de Gaardbrug.', 'D.C. Goosen'],
    ['1c', '852287', 'De Lijnmarkt vanaf de Gaardbrug', 'De Oudegracht vanaf de Gaardbrug, met links de achterzijdes van de huizen aan de Lijnmarkt, rechts de Donkere Gaard en op de achtergrond de Maartensbrug.', 'Euro Color Cards'],
    ['1c', '835793', 'De Lichte Gaard', 'De Oudegracht met rechts de Lichte Gaard, in het midden de Maartensbrug en links de achtergevels van huizen aan de Lijnmarkt.', 'Fotodienst GAU'],
    ['1c', '905747', 'IJspegels onder de Lichte Gaard', 'Grote ijspegels aan de afvoeren naar de Oudegracht, onder de Lichte Gaard, gezien vanaf de Maartensbrug.', 'D.C. Goosen'],
    ['2', '822378', 'De Maartensbrug vanaf de Gaardbrug', 'De Maartensbrug gezien vanaf de Gaardbrug; op de achtergrond het stadhuis.', 'Fotodienst GAU'],
    ['2', '822375', 'De Maartensbrug vanaf de werf', 'De Maartensbrug gezien vanaf de werf onder de Lichte Gaard; op de achtergrond de achtergevels van panden aan de Choorstraat.', 'Fotodienst GAU'],
    ['2', '406922', 'Schuit bij de Maartensbrug', 'Een schuit met kratten in de Oudegracht, ter hoogte van de Maartensbrug.', 'S. Budde'],
    ['2a', '816418', 'Kelder aan de Zoutmarkt', 'Restauratie van de kelder aan de Zoutmarkt achter het pand Choorstraat 42. Links een gedeelte van de Maartensbrug.', 'F.F. van der Werf'],
    ['3', '603347', 'De Kalisbrug met het visafslaghuisje', 'De Oudegracht en de Vismarkt uit het zuiden, met de Kalisbrug met het visafslaghuisje en op de achtergrond de zijgevel van het stadhuis.', 'W.C. van Dijk (1826-1881)'],
    ['3', '852298', 'De Kalisbrug vanaf de werf', 'De Kalisbrug, met op de voorgrond een terras op de werf, links de huizen aan de Zoutmarkt en rechts de Vismarkt. Op de achtergrond het stadhuis.', 'Euro Color Cards'],
    ['3', '852310', 'Terras op de Kalisbrug', 'Het terras op de Kalisbrug, met op de achtergrond de panden aan de Vismarkt.', 'Euro Color Cards'],
    ['5', '83650', 'De Stadhuisbrug', 'De westzijde van de Stadhuisbrug over de Oudegracht, uit het zuidwesten.', 'Fotodienst GAU'],
    ['5', '852288', 'Uitzicht vanaf de Stadhuisbrug', 'De Oudegracht vanaf de Stadhuisbrug, met het gebouw van de bank Vlaer en Kol (Oudegracht 158) en links de bioscopen Camera en Studio.', 'Euro Color Cards'],
    ['5', '119657', 'De werf bij de Stadhuisbrug', 'De werf langs de Oudegracht tussen de Bezembrug (achtergrond) en de Stadhuisbrug.', 'W.M.P.A. en M.L. Bakx'],
];

/** Instellingen (sleutel => waarde). */
const SEED_INSTELLINGEN = [
    'video_bestand'          => 'media/oudegracht-1929.mp4',
    'video_duur_seconden'    => '183',   // gebruikt in de demomodus zolang er geen video is
    'inactiviteit_seconden'  => '120',   // terug naar het startscherm na 2 minuten (TO §7)
    'punt_bereik_seconden'   => '10',    // hoe lang een infopunt in beeld blijft nadat de boot verder vaart
    'stop_seconden'          => '5',     // de boot stopt bij elk infopunt (0 = niet stoppen)
    'achteruit_snelheid'     => '1',     // snelheid bij terug varen (1 = normaal)
    'colofon_makers'         => 'Schaakmat – Natan',
    'intro_tekst'            => SEED_INTRO,
];

/** Afstand in meters tussen twee coördinaten (haversine). */
function seed_afstand(array $a, array $b): float
{
    $r = 6371000;
    $lat1 = deg2rad($a[0]); $lng1 = deg2rad($a[1]);
    $lat2 = deg2rad($b[0]); $lng2 = deg2rad($b[1]);
    $h = sin(($lat2 - $lat1) / 2) ** 2 + cos($lat1) * cos($lat2) * sin(($lng2 - $lng1) / 2) ** 2;
    return 2 * $r * asin(sqrt($h));
}

/** Bouwt de data in het formaat dat install.php gebruikt. */
function seed_opbouwen(): array
{
    // Ontbrekende tijdstippen (null) invullen naar verhouding van de afstand tussen twee ijkpunten.
    $punten = SEED_ROUTE;
    $cum = [0.0];
    for ($i = 1; $i < count($punten); $i++) {
        $cum[$i] = $cum[$i - 1] + seed_afstand($punten[$i - 1], $punten[$i]);
    }
    $vorige = 0;
    for ($i = 1; $i < count($punten); $i++) {
        if ($punten[$i][2] === null) {
            continue;
        }
        for ($j = $vorige + 1; $j < $i; $j++) {
            $f = ($cum[$i] - $cum[$vorige]) > 0 ? ($cum[$j] - $cum[$vorige]) / ($cum[$i] - $cum[$vorige]) : 0;
            $punten[$j][2] = (int) round($punten[$vorige][2] + $f * ($punten[$i][2] - $punten[$vorige][2]));
        }
        $vorige = $i;
    }

    $route = [];
    foreach ($punten as $i => [$lat, $lng, $t]) {
        $route[] = ['tijdstip_seconden' => $t, 'latitude' => $lat, 'longitude' => $lng, 'volgorde' => $i + 1];
    }

    $punten = [];
    $volgordeVan = [];
    foreach (SEED_PUNTEN as $i => [$code, $titel, $t, $lat, $lng, $kort, $uitleg, $wist]) {
        $volgordeVan[$code] = $i + 1;
        $punten[] = [
            'titel' => $titel, 'tijdstip_seconden' => $t, 'latitude' => $lat, 'longitude' => $lng,
            'volgorde' => $i + 1, 'korte_tekst' => $kort, 'uitleg' => $uitleg, 'wist_je_dat' => $wist, 'actief' => 1,
        ];
    }

    $bronnen = [];
    foreach (SEED_BRONNEN as [$code, $cat, $titel, $bijschrift, $maker]) {
        $bronnen[] = [
            'punt_volgorde'  => $volgordeVan[$code],
            'type'           => 'foto',
            'titel'          => $titel,
            'bestandspad'    => "uploads/hua/$cat.jpg",
            'bijschrift'     => $bijschrift,
            'bronvermelding' => "Het Utrechts Archief, catalogusnummer $cat – $maker",
            'jaar'           => null,
        ];
    }

    return ['route' => $route, 'punten' => $punten, 'bronnen' => $bronnen];
}
