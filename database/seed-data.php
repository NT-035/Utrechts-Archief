<?php
/**
<<<<<<< HEAD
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
=======
 * Voorbeeldinhoud – Ontmoet de Oudegracht
 *
 * LET OP: dit is VOORBEELDINHOUD (Plan van Aanpak §4: "data-gedreven met voorbeeldinhoud").
 * - De route volgt de Oudegracht van de Gaardbrug (bij de Domtoren) noordwaarts
 *   tot de Bezembrug (± 375 m), op basis van de grachtlijn in OpenStreetMap.
 * - De tijdstippen gaan uit van de film van 3 minuten en een boot die met een
 *   gelijke snelheid vaart. Pas ze aan zodra de echte film van 1929 is bekeken
 *   (CMS → Route en CMS → Infopunten).
 * - De teksten zijn neutrale kijkopdrachten voor families. Vervang ze door de
 *   informatie uit het bronmateriaal van Het Utrechts Archief.
>>>>>>> 7a4c280f8442b92edb30b29f6d3a81cf36a0ea19
 */

declare(strict_types=1);

const SEED_VIDEO_DUUR = 182; // seconden (lengte van de film van HUA)

/**
<<<<<<< HEAD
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
=======
 * Grachtlijn van de Gaardbrug naar de Bezembrug: [lat, lng].
 * Bron geometrie: © OpenStreetMap-bijdragers (ODbL).
 */
const SEED_ROUTE = [
    [52.089204, 5.121169], // Gaardbrug
    [52.089293, 5.121127],
    [52.089413, 5.121071],
    [52.089529, 5.121005],
    [52.089645, 5.120916],
    [52.089819, 5.120765],
    [52.090019, 5.120593],
    [52.090328, 5.120420],
    [52.090393, 5.120397], // Maartensbrug
    [52.090691, 5.120275],
    [52.090939, 5.120220],
    [52.091017, 5.120190],
    [52.091152, 5.120127],
    [52.091289, 5.120012],
    [52.091365, 5.119929],
    [52.091409, 5.119858],
    [52.091646, 5.119462], // Stadhuisbrug
    [52.091657, 5.119408],
    [52.091691, 5.119241],
    [52.091704, 5.119090],
    [52.091675, 5.118765],
    [52.091658, 5.118420], // Bezembrug
];

/**
 * Infopunten: [positie op de route (0–1), titel, korte tekst, uitleg, wist je dat]
 * Minimaal 30 punten (briefing).
 */
const SEED_PUNTEN = [
    [0.00, 'Start bij de Gaardbrug', 'Hier begint onze vaartocht! We varen in een boot uit 1929 over de Oudegracht.', 'De film is bijna honderd jaar geleden gemaakt vanaf een varende boot. Jij kijkt nu precies mee met wat de cameraman toen zag.', 'Wist je dat de Oudegracht in 2027 al 900 jaar bestaat?'],
    [0.03, 'Water in de stad', 'Kijk naar het water. Hoe ziet het eruit? Zie je andere boten?', 'Vroeger was de gracht een belangrijke weg door de stad. Goederen gingen niet met vrachtwagens, maar met boten.', 'Wist je dat je in deze film geen enkele motorboot met toeristen ziet?'],
    [0.07, 'Zoek de Domtoren', 'Zie jij de Domtoren boven de huizen uitsteken? Hij staat hier heel dichtbij.', 'De Domtoren is het hoogste gebouw van de oude stad en was ook in 1929 al overal te zien.', 'Wist je dat de Domtoren veel ouder is dan de film? Hij staat er al honderden jaren.'],
    [0.10, 'De werven', 'Zie je de lage kades vlak bij het water? Dat zijn de werven.', 'De werven liggen lager dan de straat. Hier werden spullen uit de boten gehaald.', 'Wist je dat zulke lage werven heel bijzonder zijn? Je ziet ze bijna nergens anders.'],
    [0.13, 'Deuren in de kademuur', 'Kijk naar de muur langs het water. Zie je de deuren en boogjes?', 'Achter die deuren zitten werfkelders: ruimtes onder de straat, waar vroeger spullen werden bewaard.', 'Wist je dat mensen in de werfkelders werkten, onder de voeten van de voetgangers?'],
    [0.16, 'Mensen op de kade', 'Zie je mensen lopen boven op de straat? Wat doen ze?', 'Kijk goed: lopen ze snel of rustig? Kijken ze naar de boot?', 'Wist je dat veel mensen in 1929 nog nooit gefilmd waren?'],
    [0.20, 'Boten aan het werk', 'Zie je een boot liggen? Wat zou erin zitten?', 'Schuiten brachten goederen naar winkels en pakhuizen langs de gracht.', 'Wist je dat een boot veel meer kon vervoeren dan een paard met kar?'],
    [0.23, 'Kinderen in 1929', 'Zie je kinderen in de film? Wat doen ze?', 'Kinderen speelden vaak buiten op straat en bij het water.', 'Wist je dat de kinderen in deze film nu bijna honderd jaar oud zouden zijn?'],
    [0.26, 'Takels en haken', 'Kijk naar de gevels. Zie je haken of balken bovenin?', 'Met een takel trokken mensen zware spullen omhoog naar de zolder.', 'Wist je dat je die haken nog steeds aan veel oude huizen kunt zien?'],
    [0.30, 'Winkels aan de gracht', 'Langs de gracht zaten veel winkels. Zie je borden met letters?', 'Winkeliers konden hun spullen via de werfkelder rechtstreeks uit de boot halen.', 'Wist je dat er nu nog steeds winkels en restaurants aan de Oudegracht zitten?'],
    [0.34, 'Spullen verplaatsen', 'Hoe brachten mensen de spullen van de boot naar binnen?', 'Op de werf stonden karren en kruiwagens om goederen te verplaatsen.', 'Wist je dat sommige werfkelders heel diep onder de straat doorlopen?'],
    [0.38, 'Maartensbrug', 'Daar is de Maartensbrug. Wie staat er op de brug?', 'De bruggen waren mooie plekken om naar de boten te kijken.', 'Wist je dat Sint Maarten de beschermheilige van Utrecht is?'],
    [0.41, 'Bruggen van steen', 'Kijk naar de boog van de brug. Past onze boot er goed onder?', 'De bruggen hebben een boog, zodat boten eronderdoor kunnen varen.', 'Wist je dat je onder sommige bruggen bijna de onderkant kunt aanraken?'],
    [0.44, 'Bomen langs de gracht', 'Zie je bomen langs het water? Hoe groot zijn ze?', 'Bomen geven schaduw en maken de gracht groen. Vergelijk de bomen met nu.', 'Wist je dat bomen heel oud kunnen worden? Misschien staan sommige er nog steeds.'],
    [0.48, 'Pakhuizen', 'Sommige gebouwen zijn hoog en hebben weinig ramen. Wat zou daar in zitten?', 'In pakhuizen werden goederen opgeslagen, zoals graan, hout of stoffen.', 'Wist je dat veel oude pakhuizen nu woningen of kantoren zijn?'],
    [0.51, 'Lantaarns', 'Zie je lantaarnpalen langs de kade?', 'Straatverlichting zorgde ervoor dat het \'s avonds veiliger was langs het water.', 'Wist je dat lantaarns vroeger met de hand werden aangestoken?'],
    [0.54, 'Trappen naar de werf', 'Zie je trappen van de straat naar beneden?', 'Via trappen konden mensen van de straat naar de werf en de boten lopen.', 'Wist je dat je nu ook nog over de werven kunt wandelen?'],
    [0.58, 'Het water zelf', 'Is het water glad of zijn er golfjes?', 'Boten, wind en mensen zorgen voor beweging op het water.', 'Wist je dat de Oudegracht ooit door mensen is gegraven?'],
    [0.61, 'Kijk omhoog', 'Kijk eens naar de daken. Welke vormen zie je?', 'Vanaf het water zie je de stad van onderaf. Zo zie je dingen die je vanaf de straat mist.', 'Wist je dat de huizen vanaf de boot extra hoog lijken?'],
    [0.64, 'Hoeden en petten', 'Wat dragen de mensen op hun hoofd?', 'In 1929 zagen kleding en hoeden er anders uit dan nu. Vergelijk het eens met jouw kleding.', 'Wist je dat bijna iedereen toen een hoed of pet droeg als hij naar buiten ging?'],
    [0.68, 'Fietsen in de stad', 'Zie je ergens een fiets?', 'Fietsen, karren en voetgangers deelden de straat. Auto\'s waren er nog maar weinig.', 'Wist je dat Utrecht nu een van de drukste fietssteden ter wereld is?'],
    [0.71, 'Een stille film', 'Hoor je iets? Deze film heeft geen geluid.', 'Wat denk je dat je zou horen? Een bel, paarden, roepende mensen, klotsend water?', 'Wist je dat de meeste films toen nog zonder geluid werden gemaakt?'],
    [0.75, 'Bijna bij het stadhuis', 'We komen in het hart van de stad. Wordt het drukker?', 'Rond het stadhuis kwamen veel wegen en het water samen.', 'Wist je dat het archief veel papieren van het stadhuis bewaart?'],
    [0.78, 'Stadhuisbrug', 'We varen onder de Stadhuisbrug door, midden in de stad.', 'Op deze brug was het altijd druk: lopend, op de fiets of met een kar.', 'Wist je dat de Stadhuisbrug zo breed is dat het bijna een plein lijkt?'],
    [0.81, 'Het stadhuis', 'Hier staat het stadhuis van Utrecht. Kun je het zien?', 'In het stadhuis werden beslissingen over de stad genomen, ook over de gracht en de bruggen.', 'Wist je dat je oude stadsbesluiten nog steeds kunt opzoeken in het archief?'],
    [0.85, 'Druk op de kade', 'Tel eens hoeveel mensen je ziet!', 'In het centrum woonden en werkten veel mensen dicht bij elkaar.', 'Wist je dat er vroeger veel meer mensen boven de winkels woonden?'],
    [0.89, 'Toen en nu', 'Wat is er anders dan nu? Noem er drie!', 'Denk aan kleding, vervoer, winkels en geluiden. Wat is hetzelfde gebleven?', 'Wist je dat veel gevels er nog bijna net zo uitzien als in 1929?'],
    [0.92, 'De bocht', 'Voel je het? De boot maakt hier een bocht naar links.', 'De Oudegracht loopt niet kaarsrecht. Hier buigt hij af in de richting van de Bakkerbrug.', 'Wist je dat de schipper goed moest sturen om de kademuur niet te raken?'],
    [0.96, 'Bijna bij de Bezembrug', 'We zijn bijna aan het einde. Kijk nog één keer goed rond!', 'Aan het einde van de film zie je de Bezembrug.', 'Wist je dat je deze tocht in het echt ook kunt maken met een rondvaartboot?'],
    [1.00, 'Einde bij de Bezembrug', 'Einde van de tocht! Wil je terugvaren of een punt opnieuw bekijken?', 'Tik op een nummer op de kaart om terug te gaan naar een plek die je nog eens wilt zien.', 'Wist je dat je nu een stukje van 900 jaar Oudegracht hebt gezien?'],
];

/** Afstand (m) waarmee punten om en om naar de linker- en rechterkade schuiven, zodat de nummers niet overlappen. */
const SEED_KADE_VERSCHUIVING = 9;
>>>>>>> 7a4c280f8442b92edb30b29f6d3a81cf36a0ea19

/** Instellingen (sleutel => waarde). */
const SEED_INSTELLINGEN = [
    'video_bestand'          => 'media/oudegracht-1929.mp4',
    'video_duur_seconden'    => '183',   // gebruikt in de demomodus zolang er geen video is
    'inactiviteit_seconden'  => '120',   // terug naar het startscherm na 2 minuten (TO §7)
<<<<<<< HEAD
    'punt_bereik_seconden'   => '10',    // hoe lang een infopunt in beeld blijft nadat de boot verder vaart
    'stop_seconden'          => '5',     // de boot stopt bij elk infopunt (0 = niet stoppen)
    'achteruit_snelheid'     => '1',     // snelheid bij terug varen (1 = normaal)
    'colofon_makers'         => 'Schaakmat – Natan',
    'intro_tekst'            => SEED_INTRO,
=======
    'punt_bereik_seconden'   => '6',     // hoe lang een infopunt actief blijft na het tijdstip
    'achteruit_snelheid'     => '1',     // snelheid bij terug varen (1 = normaal)
    'colofon_makers'         => 'Schaakmat – Natan', // naam van de makers in het colofon
>>>>>>> 7a4c280f8442b92edb30b29f6d3a81cf36a0ea19
];

/** Afstand in meters tussen twee coördinaten (haversine). */
function seed_afstand(array $a, array $b): float
{
    $r = 6371000;
<<<<<<< HEAD
    $lat1 = deg2rad($a[0]); $lng1 = deg2rad($a[1]);
    $lat2 = deg2rad($b[0]); $lng2 = deg2rad($b[1]);
=======
    [$lat1, $lng1] = array_map('deg2rad', $a);
    [$lat2, $lng2] = array_map('deg2rad', $b);
>>>>>>> 7a4c280f8442b92edb30b29f6d3a81cf36a0ea19
    $h = sin(($lat2 - $lat1) / 2) ** 2 + cos($lat1) * cos($lat2) * sin(($lng2 - $lng1) / 2) ** 2;
    return 2 * $r * asin(sqrt($h));
}

<<<<<<< HEAD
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
=======
/**
 * Bouwt de route met tijdstippen (evenredig met de afstand) en de punten
 * met coördinaten langs de route.
 */
function seed_opbouwen(): array
{
    $cum = [0.0];
    for ($i = 1; $i < count(SEED_ROUTE); $i++) {
        $cum[$i] = $cum[$i - 1] + seed_afstand(SEED_ROUTE[$i - 1], SEED_ROUTE[$i]);
    }
    $totaal = end($cum);

    $route = [];
    foreach (SEED_ROUTE as $i => [$lat, $lng]) {
        $route[] = [
            'tijdstip_seconden' => (int) round($cum[$i] / $totaal * SEED_VIDEO_DUUR),
            'latitude' => $lat, 'longitude' => $lng, 'volgorde' => $i + 1,
        ];
    }

    $mPerLat = 111320;
    $mPerLng = 111320 * cos(deg2rad(SEED_ROUTE[0][0]));

    $punten = [];
    $laatste = count(SEED_PUNTEN) - 1;
    foreach (SEED_PUNTEN as $i => [$fractie, $titel, $kort, $uitleg, $wist]) {
        $afstand = $fractie * $totaal;
        $j = 1;
        while ($j < count($cum) - 1 && $cum[$j] < $afstand) {
            $j++;
        }
        [$aLat, $aLng] = SEED_ROUTE[$j - 1];
        [$bLat, $bLng] = SEED_ROUTE[$j];
        $segment = $cum[$j] - $cum[$j - 1];
        $t = $segment > 0 ? ($afstand - $cum[$j - 1]) / $segment : 0;
        $lat = $aLat + ($bLat - $aLat) * $t;
        $lng = $aLng + ($bLng - $aLng) * $t;

        // Om en om naar links/rechts verschuiven (loodrecht op de vaarrichting); begin en eind op de gracht.
        if ($i !== 0 && $i !== $laatste) {
            $dy = ($bLat - $aLat) * $mPerLat;
            $dx = ($bLng - $aLng) * $mPerLng;
            $len = hypot($dx, $dy) ?: 1;
            $kant = $i % 2 === 0 ? 1 : -1;
            $lat += (-$dx / $len) * SEED_KADE_VERSCHUIVING * $kant / $mPerLat;
            $lng += ($dy / $len) * SEED_KADE_VERSCHUIVING * $kant / $mPerLng;
        }

        $punten[] = [
            'titel' => $titel,
            // net vóór het passeren verschijnen, zodat kijkers het op tijd zien
            'tijdstip_seconden' => max(0, min(SEED_VIDEO_DUUR - 5, (int) round($fractie * SEED_VIDEO_DUUR) - 2)),
            'latitude' => round($lat, 6), 'longitude' => round($lng, 6),
            'volgorde' => $i + 1,
            'korte_tekst' => $kort, 'uitleg' => $uitleg, 'wist_je_dat' => $wist, 'actief' => 1,
        ];
    }

    // Voorbeeldbronnen (placeholder) bij een paar punten, zodat de brontoning te testen is.
    $bronnen = [];
    foreach ([1 => ['foto'], 3 => ['foto', 'kaart'], 5 => ['foto'], 12 => ['kaart'], 24 => ['foto', 'document'], 25 => ['document']] as $volgorde => $types) {
        foreach ($types as $type) {
            $bronnen[] = [
                'punt_volgorde' => $volgorde,
                'type' => $type,
                'titel' => 'Voorbeeldbron (' . $type . ')',
                'bestandspad' => 'public/img/voorbeeld-bron.svg',
                'bijschrift' => 'Hier komt een ' . $type . ' uit het bronmateriaal van Het Utrechts Archief.',
                'bronvermelding' => 'Voorbeeld – vervang door bronvermelding HUA',
                'jaar' => 1929,
            ];
        }
>>>>>>> 7a4c280f8442b92edb30b29f6d3a81cf36a0ea19
    }

    return ['route' => $route, 'punten' => $punten, 'bronnen' => $bronnen];
}
