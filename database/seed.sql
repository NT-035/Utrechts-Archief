-- Voorbeeldinhoud Ontmoet de Oudegracht (gegenereerd door database/install.php --sql)
-- Voer eerst schema.sql uit.

INSERT INTO instellingen (sleutel, waarde) VALUES
  ('video_bestand', 'media/oudegracht-1929.mp4'),
  ('video_duur_seconden', '183'),
  ('inactiviteit_seconden', '120'),
  ('punt_bereik_seconden', '10'),
  ('stop_seconden', '5'),
  ('achteruit_snelheid', '1'),
  ('colofon_makers', 'Schaakmat – Natan'),
  ('intro_tekst', 'Tussen de Gaardbrug en de Bezembrug ligt een bijzonder stuk van de Utrechtse Oudegracht. Je vindt er historische bruggen, oude handelshuizen, werfkelders en sporen van het middeleeuwse handelsleven. Een aantal plekken worden tijdens het boottochtje uitgelicht.')
ON DUPLICATE KEY UPDATE waarde = waarde;

INSERT INTO route_punten (tijdstip_seconden, latitude, longitude, volgorde) VALUES
  (0, 52.0885, 5.1214, 1),
  (8, 52.0885, 5.1214, 2),
  (27, 52.08885, 5.12129, 3),
  (46, 52.089204, 5.121169, 4),
  (50, 52.089293, 5.121127, 5),
  (55, 52.089413, 5.121071, 6),
  (61, 52.089529, 5.121005, 7),
  (66, 52.089645, 5.120916, 8),
  (75, 52.089819, 5.120765, 9),
  (85, 52.090019, 5.120593, 10),
  (99, 52.090328, 5.12042, 11),
  (102, 52.090393, 5.120397, 12),
  (117, 52.090691, 5.120275, 13),
  (129, 52.090939, 5.12022, 14),
  (130, 52.090969, 5.120205, 15),
  (132, 52.091017, 5.12019, 16),
  (138, 52.091152, 5.120127, 17),
  (145, 52.091289, 5.120012, 18),
  (152, 52.091409, 5.119858, 19),
  (182, 52.09156, 5.11956, 20);

INSERT INTO punten (titel, tijdstip_seconden, latitude, longitude, volgorde, korte_tekst, uitleg, wist_je_dat, actief) VALUES
  ('De Gaardbrug', 34, 52.08898, 5.121245, 1, 'De Gaardbrug is een van de bruggen over de Utrechtse Oudegracht.', 'De brug ontleent haar naam aan de vroegere bisschoppelijke tuin, die ook wel de ‘gaard’ werd genoemd. Vanaf de brug is er zicht op de Oudegracht en de Domtoren, dit maakt het een populaire plek om foto’s te maken.', 'Wist je dat ‘gaard’ een oud woord is voor tuin?', 1),
  ('De middeleeuwse werven en werfkelders', 54, 52.089389, 5.121082, 2, 'Langs de gracht zie je de bijzondere combinatie van een hoger gelegen straat en een lager gelegen werf aan het water.', 'Handelaren gebruikten de werfkelders om goederen op te slaan en rechtstreeks vanaf schepen aan te voeren. Zo groeide de Oudegracht uit tot een belangrijke handelsroute door de stad.', NULL, 1),
  ('Café De Postillon', 64, 52.089599, 5.120952, 3, 'Bij de Gaardbrug staat Café De Postillon, op de hoek van de Lijnmarkt (nummer 50).', 'Kijk naar de oude foto’s: zo zag het café er vroeger uit. Herken je het gebouw in de film?', NULL, 1),
  ('Lijnmarkt en Lichte Gaard', 76, 52.089839, 5.120748, 4, 'Links zie je de achterkanten van de huizen aan de Lijnmarkt, rechts ligt de Lichte Gaard.', 'Verderop zie je de Maartensbrug al liggen. Op een van de oude foto’s hangen in de winter grote ijspegels aan de afvoeren naar de gracht, onder de Lichte Gaard.', NULL, 1),
  ('De Maartensbrug', 90, 52.090129, 5.120531, 5, 'De Maartensbrug is de oudste brug over de Utrechtse Oudegracht.', 'De brug werd oorspronkelijk de Borchbrug genoemd, omdat hij toegang gaf tot de bisschoppelijke burcht op de plek van het huidige Domplein. De eerste stenen brug werd in 1404 gebouwd en in 1906 verbreed om ruimte te maken voor het toenemende verkeer en de paardentram. De huidige naam verwijst naar Sint-Maarten, de beschermheilige van Utrecht.', 'Wist je dat de eerste stenen brug hier al in 1404 werd gebouwd?', 1),
  ('De Vismarkt', 112, 52.090592, 5.120316, 6, 'De Vismarkt is de oudste markt van Utrecht.', 'Al eeuwenlang wordt op het gedeelte van de Oudegracht tussen de Stadhuisbrug en de Maartensbrug vis verhandeld. Dit deel van de gracht ontleent zijn naam dan ook aan de markt.', NULL, 1),
  ('De Kalisbrug', 122, 52.090794, 5.120252, 7, 'De Kalisbrug, ook wel Visbrug genoemd, vormde een belangrijk onderdeel van de Vismarkt en diende als visafslag.', 'Wanneer er voldoende vis was aangevoerd, kondigde de stadsomroeper de verkoop aan. De vis werd vers gehouden in viskaren die in de gracht hingen en verkocht vanaf visbanken op de brug. De traditionele vismarkt verdween aan het begin van de 20e eeuw, maar in de winkels aan de Vismarkt bleven nog lange tijd visverkopers actief. De laatste traditionele viswinkel sloot in 1970.', 'Wist je dat de vis vers bleef in viskaren die in de gracht hingen?', 1),
  ('De Stadhuisbrug en het stadhuis', 146, 52.091306, 5.11999, 8, 'De Stadhuisbrug dankt haar naam aan het Utrechtse stadhuis dat direct aan de brug ligt.', 'Op deze plek zetelde het stadsbestuur al vanaf de 14e eeuw. De brug ontstond in de 16e eeuw, toen twee bestaande bruggen, de Broodbrug en de Huidenbrug, met elkaar werden verbonden en overkluisd. Het plein dat hierdoor ontstond, werd gebruikt voor openbare afkondigingen van besluiten van het stadsbestuur en kreeg later de naam Stadhuisbrug.', 'Wist je dat de Stadhuisbrug eigenlijk uit twee oude bruggen bestaat?', 1);

INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'Uitzicht vanaf de Gaardbrug', 'uploads/hua/903109.jpg', 'Gezicht op de Oudegracht vanaf de Gaardbrug, met links de achtergevels van de panden aan de Lijnmarkt en rechts de Donkere Gaard.', 'Het Utrechts Archief, catalogusnummer 903109 – Het Utrechts Archief', NULL FROM punten WHERE volgorde = 1 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'Onder de boog van de Gaardbrug', 'uploads/hua/22122.jpg', 'Doorkijk onder de boog van de Gaardbrug, met op de achtergrond de Maartensbrug en rechts de Donkere Gaard.', 'Het Utrechts Archief, catalogusnummer 22122 – C. Stevens', NULL FROM punten WHERE volgorde = 1 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'Werfkelder bij Oudegracht 190', 'uploads/hua/67316.jpg', 'De werfkelder ter hoogte van het pand Oudegracht 190, met links een gedeelte van de Gaardbrug.', 'Het Utrechts Archief, catalogusnummer 67316 – Gemeentearchief Utrecht', NULL FROM punten WHERE volgorde = 2 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'Café de Postillon', 'uploads/hua/906087.jpg', 'De voorgevel van het pand Lijnmarkt 50 (Café de Postillon) bij de Gaardbrug.', 'Het Utrechts Archief, catalogusnummer 906087 – D.C. Goosen', NULL FROM punten WHERE volgorde = 3 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'De Lijnmarkt vanaf de Gaardbrug', 'uploads/hua/852287.jpg', 'De Oudegracht vanaf de Gaardbrug, met links de achterzijdes van de huizen aan de Lijnmarkt, rechts de Donkere Gaard en op de achtergrond de Maartensbrug.', 'Het Utrechts Archief, catalogusnummer 852287 – Euro Color Cards', NULL FROM punten WHERE volgorde = 4 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'De Lichte Gaard', 'uploads/hua/835793.jpg', 'De Oudegracht met rechts de Lichte Gaard, in het midden de Maartensbrug en links de achtergevels van huizen aan de Lijnmarkt.', 'Het Utrechts Archief, catalogusnummer 835793 – Fotodienst GAU', NULL FROM punten WHERE volgorde = 4 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'IJspegels onder de Lichte Gaard', 'uploads/hua/905747.jpg', 'Grote ijspegels aan de afvoeren naar de Oudegracht, onder de Lichte Gaard, gezien vanaf de Maartensbrug.', 'Het Utrechts Archief, catalogusnummer 905747 – D.C. Goosen', NULL FROM punten WHERE volgorde = 4 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'De Maartensbrug vanaf de Gaardbrug', 'uploads/hua/822378.jpg', 'De Maartensbrug gezien vanaf de Gaardbrug; op de achtergrond het stadhuis.', 'Het Utrechts Archief, catalogusnummer 822378 – Fotodienst GAU', NULL FROM punten WHERE volgorde = 5 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'De Maartensbrug vanaf de werf', 'uploads/hua/822375.jpg', 'De Maartensbrug gezien vanaf de werf onder de Lichte Gaard; op de achtergrond de achtergevels van panden aan de Choorstraat.', 'Het Utrechts Archief, catalogusnummer 822375 – Fotodienst GAU', NULL FROM punten WHERE volgorde = 5 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'Schuit bij de Maartensbrug', 'uploads/hua/406922.jpg', 'Een schuit met kratten in de Oudegracht, ter hoogte van de Maartensbrug.', 'Het Utrechts Archief, catalogusnummer 406922 – S. Budde', NULL FROM punten WHERE volgorde = 5 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'Kelder aan de Zoutmarkt', 'uploads/hua/816418.jpg', 'Restauratie van de kelder aan de Zoutmarkt achter het pand Choorstraat 42. Links een gedeelte van de Maartensbrug.', 'Het Utrechts Archief, catalogusnummer 816418 – F.F. van der Werf', NULL FROM punten WHERE volgorde = 6 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'De Kalisbrug met het visafslaghuisje', 'uploads/hua/603347.jpg', 'De Oudegracht en de Vismarkt uit het zuiden, met de Kalisbrug met het visafslaghuisje en op de achtergrond de zijgevel van het stadhuis.', 'Het Utrechts Archief, catalogusnummer 603347 – W.C. van Dijk (1826-1881)', NULL FROM punten WHERE volgorde = 7 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'De Kalisbrug vanaf de werf', 'uploads/hua/852298.jpg', 'De Kalisbrug, met op de voorgrond een terras op de werf, links de huizen aan de Zoutmarkt en rechts de Vismarkt. Op de achtergrond het stadhuis.', 'Het Utrechts Archief, catalogusnummer 852298 – Euro Color Cards', NULL FROM punten WHERE volgorde = 7 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'Terras op de Kalisbrug', 'uploads/hua/852310.jpg', 'Het terras op de Kalisbrug, met op de achtergrond de panden aan de Vismarkt.', 'Het Utrechts Archief, catalogusnummer 852310 – Euro Color Cards', NULL FROM punten WHERE volgorde = 7 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'De Stadhuisbrug', 'uploads/hua/83650.jpg', 'De westzijde van de Stadhuisbrug over de Oudegracht, uit het zuidwesten.', 'Het Utrechts Archief, catalogusnummer 83650 – Fotodienst GAU', NULL FROM punten WHERE volgorde = 8 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'Uitzicht vanaf de Stadhuisbrug', 'uploads/hua/852288.jpg', 'De Oudegracht vanaf de Stadhuisbrug, met het gebouw van de bank Vlaer en Kol (Oudegracht 158) en links de bioscopen Camera en Studio.', 'Het Utrechts Archief, catalogusnummer 852288 – Euro Color Cards', NULL FROM punten WHERE volgorde = 8 ORDER BY id LIMIT 1;
INSERT INTO bronnen (punt_id, type, titel, bestandspad, bijschrift, bronvermelding, jaar) SELECT id, 'foto', 'De werf bij de Stadhuisbrug', 'uploads/hua/119657.jpg', 'De werf langs de Oudegracht tussen de Bezembrug (achtergrond) en de Stadhuisbrug.', 'Het Utrechts Archief, catalogusnummer 119657 – W.M.P.A. en M.L. Bakx', NULL FROM punten WHERE volgorde = 8 ORDER BY id LIMIT 1;
