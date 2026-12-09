-- Test data for the Dota 2 Championship Portal database
-- Insert order follows foreign keys: parents first, then children.

-- Roles
INSERT INTO Role (name) VALUES
    ('Guest'),
    ('Participant'),
    ('Judge'),
    ('Admin');

-- Tournaments
INSERT INTO Tournament (title, prizePool, format, startDate, endDate, status) VALUES
    ('Chernihiv Open 2026', 50000.00, 'Single Elimination', '2026-09-01', '2026-09-07', 'Finished'),
    ('Autumn Cup 2026', 25000.00, 'Single Elimination', '2026-10-15', '2026-10-25', 'Ongoing'),
    ('Winter Masters 2026', 100000.00, 'Double Elimination', '2026-12-01', '2026-12-10', 'Upcoming');

-- Heroes
INSERT INTO Hero (name, localizedName, primaryAttr) VALUES
    ('npc_dota_hero_axe', 'Axe', 'strength'),
    ('npc_dota_hero_juggernaut', 'Juggernaut', 'agility'),
    ('npc_dota_hero_invoker', 'Invoker', 'universal'),
    ('npc_dota_hero_pudge', 'Pudge', 'strength'),
    ('npc_dota_hero_crystal_maiden', 'Crystal Maiden', 'intelligence'),
    ('npc_dota_hero_phantom_assassin', 'Phantom Assassin', 'agility'),
    ('npc_dota_hero_lion', 'Lion', 'intelligence'),
    ('npc_dota_hero_sven', 'Sven', 'strength'),
    ('npc_dota_hero_drow_ranger', 'Drow Ranger', 'agility'),
    ('npc_dota_hero_zeus', 'Zeus', 'intelligence'),
    ('npc_dota_hero_tidehunter', 'Tidehunter', 'strength'),
    ('npc_dota_hero_antimage', 'Anti-Mage', 'agility'),
    ('npc_dota_hero_lina', 'Lina', 'intelligence'),
    ('npc_dota_hero_earthshaker', 'Earthshaker', 'strength'),
    ('npc_dota_hero_bristleback', 'Bristleback', 'strength'),
    ('npc_dota_hero_windranger', 'Windranger', 'universal'),
    ('npc_dota_hero_shadow_fiend', 'Shadow Fiend', 'agility'),
    ('npc_dota_hero_ogre_magi', 'Ogre Magi', 'strength'),
    ('npc_dota_hero_slark', 'Slark', 'agility'),
    ('npc_dota_hero_dazzle', 'Dazzle', 'universal');

-- Teams (captainId is filled in after players are inserted)
INSERT INTO Team (name, tag, logoUrl, country, captainId) VALUES
    ('Chernihiv Knights', 'CHK', 'https://cdn.example.com/logos/chernihiv_knights.png', 'Ukraine', NULL),
    ('Kyiv Storm', 'KST', 'https://cdn.example.com/logos/kyiv_storm.png', 'Ukraine', NULL),
    ('Lviv Lions', 'LVL', 'https://cdn.example.com/logos/lviv_lions.png', 'Ukraine', NULL),
    ('Warsaw Eagles', 'WEG', 'https://cdn.example.com/logos/warsaw_eagles.png', 'Poland', NULL),
    ('Berlin Bears', 'BRB', 'https://cdn.example.com/logos/berlin_bears.png', 'Germany', NULL),
    ('Stockholm Vikings', 'STV', 'https://cdn.example.com/logos/stockholm_vikings.png', 'Sweden', NULL),
    ('Prague Titans', 'PGT', 'https://cdn.example.com/logos/prague_titans.png', 'Czechia', NULL),
    ('Vilnius Hawks', 'VLH', 'https://cdn.example.com/logos/vilnius_hawks.png', 'Lithuania', NULL);

-- Users (passwordHash holds SHA-256 hashes of sample strings)
INSERT INTO User (username, email, passwordHash, roleId) VALUES
    ('admin', 'admin@dota-portal.com', 'ba8f8bed42c321264e905530dc21f46b8bdc6d6f447bf5f86e02dc7b1f8559e7', 4),
    ('judge_ivan', 'ivan.judge@dota-portal.com', '91d2f8c0e1f7d98a480d0bc1130a1a65e0cdf1c1e27be8bbf961dcbfbc1b9a07', 3),
    ('judge_olena', 'olena.judge@dota-portal.com', '9be620bbb76db1addc8409d7920c2628df4913f4682812599c92e45aaa532289', 3),
    ('cap_chernihiv', 'captain@chernihivknights.com', '994c5f25c014ff99d1e8c03b667c20d7ec8a69dd6fefe3d7bcc469c51dc5fe94', 2),
    ('cap_kyiv', 'captain@kyivstorm.com', '578c432bf007960abc06cc737b5eb807fafe8b7901e8abd470627085ca5bf415', 2),
    ('cap_lviv', 'captain@lvivlions.com', '9409675b138c2990b291f68181768be6c6f4587c225d90d471296f2e8906834a', 2),
    ('fan_dmytro', 'dmytro@example.com', '5e085ccfce7f2d6c98761e5d0586808173a97a23b5f2836312f80a7e571fd7df', 1),
    ('fan_sofia', 'sofia@example.com', 'e4d72c9de613cc03a39eba47c7d15bf8aca7b8ab2c5e951c227f2041bc260ac7', 1);

-- Players (5 per team)
INSERT INTO Player (teamId, nickname, realName, steamId, dotaRole, mmr) VALUES
    (1, 'Frost', 'Andrii Kravchenko', '76561198000100521', 'Carry', 8248),
    (1, 'Wraith', 'Pavlo Hrytsenko', '76561198000100633', 'Mid', 7757),
    (1, 'Cyclone', 'Denys Petrenko', '76561198000101276', 'Offlane', 7939),
    (1, 'Ghost', 'Taras Polishchuk', '76561198000101869', 'Support', 7321),
    (1, 'Mono', 'Vitalii Kozak', '76561198000102671', 'Support', 7773),
    (2, 'Blaze', 'Mykola Polishchuk', '76561198000103469', 'Carry', 8401),
    (2, 'Nova', 'Mykola Shevchenko', '76561198000103478', 'Mid', 8557),
    (2, 'Echo', 'Andrii Kovalenko', '76561198000103779', 'Offlane', 7000),
    (2, 'Raven', 'Mykola Melnyk', '76561198000104620', 'Support', 7603),
    (2, 'Zen', 'Mykola Moroz', '76561198000104948', 'Support', 6630),
    (3, 'Fang', 'Taras Tkachenko', '76561198000105311', 'Carry', 7930),
    (3, 'Viper', 'Roman Savchenko', '76561198000106081', 'Mid', 8351),
    (3, 'Storm', 'Pavlo Kovalenko', '76561198000106828', 'Offlane', 7497),
    (3, 'Atlas', 'Andrii Marchenko', '76561198000107385', 'Support', 6798),
    (3, 'Sage', 'Ivan Lysenko', '76561198000107536', 'Support', 7995),
    (4, 'Hawk', 'Pavlo Kozak', '76561198000108276', 'Carry', 8382),
    (4, 'Pixel', 'Ivan Melnyk', '76561198000109151', 'Mid', 8755),
    (4, 'Rush', 'Bohdan Kravchenko', '76561198000109630', 'Offlane', 7664),
    (4, 'Onyx', 'Andrii Savchenko', '76561198000110549', 'Support', 7399),
    (4, 'Dusk', 'Artem Lysenko', '76561198000111444', 'Support', 6438),
    (5, 'Titan', 'Taras Marchenko', '76561198000112272', 'Carry', 8736),
    (5, 'Rogue', 'Vitalii Petrenko', '76561198000113175', 'Mid', 8305),
    (5, 'Spark', 'Taras Zaitsev', '76561198000113719', 'Offlane', 7329),
    (5, 'Haze', 'Vitalii Savchenko', '76561198000114303', 'Support', 7181),
    (5, 'Pilot', 'Artem Marchenko', '76561198000115134', 'Support', 6251),
    (6, 'Axiom', 'Yurii Shevchenko', '76561198000115925', 'Carry', 7464),
    (6, 'Nord', 'Vitalii Melnyk', '76561198000116653', 'Mid', 8371),
    (6, 'Flux', 'Denys Moroz', '76561198000116765', 'Offlane', 8269),
    (6, 'Wolf', 'Yurii Savchenko', '76561198000117253', 'Support', 6491),
    (6, 'Ember', 'Mykola Zaitsev', '76561198000117494', 'Support', 7940),
    (7, 'Cobra', 'Denys Kovalenko', '76561198000118142', 'Carry', 8635),
    (7, 'Drift', 'Mykola Kozak', '76561198000118707', 'Mid', 7814),
    (7, 'Ion', 'Artem Savchenko', '76561198000119399', 'Offlane', 7430),
    (7, 'Kite', 'Artem Polishchuk', '76561198000120068', 'Support', 7227),
    (7, 'Rune', 'Serhii Lysenko', '76561198000120899', 'Support', 7023),
    (8, 'Falcon', 'Taras Shevchenko', '76561198000121207', 'Carry', 7750),
    (8, 'Quill', 'Oleksandr Melnyk', '76561198000121367', 'Mid', 8642),
    (8, 'Shade', 'Artem Zaitsev', '76561198000121875', 'Offlane', 7537),
    (8, 'Bolt', 'Denys Shevchenko', '76561198000122148', 'Support', 7618),
    (8, 'Orion', 'Mykola Lysenko', '76561198000122678', 'Support', 7770);

-- Captains: the first player of each team
UPDATE Team SET captainId = 1 WHERE id = 1;
UPDATE Team SET captainId = 6 WHERE id = 2;
UPDATE Team SET captainId = 11 WHERE id = 3;
UPDATE Team SET captainId = 16 WHERE id = 4;
UPDATE Team SET captainId = 21 WHERE id = 5;
UPDATE Team SET captainId = 26 WHERE id = 6;
UPDATE Team SET captainId = 31 WHERE id = 7;
UPDATE Team SET captainId = 36 WHERE id = 8;

-- Matches (matches without a winner are not played yet)
INSERT INTO `Match` (tournamentId, team1Id, team2Id, winnerTeamId, bestOf, stage, status, scheduledAt) VALUES
    (1, 1, 2, 2, 1, 'Quarterfinal', 'Finished', '2026-09-01 12:00:00'),
    (1, 3, 4, 3, 1, 'Quarterfinal', 'Finished', '2026-09-01 15:00:00'),
    (1, 5, 6, 5, 1, 'Quarterfinal', 'Finished', '2026-09-02 12:00:00'),
    (1, 7, 8, 8, 1, 'Quarterfinal', 'Finished', '2026-09-02 15:00:00'),
    (1, 2, 3, 2, 3, 'Semifinal', 'Finished', '2026-09-04 16:00:00'),
    (1, 5, 8, 8, 3, 'Semifinal', 'Finished', '2026-09-05 16:00:00'),
    (1, 2, 8, 2, 5, 'Final', 'Finished', '2026-09-07 18:00:00'),
    (2, 1, 3, NULL, 3, 'Semifinal', 'Live', '2026-10-20 17:00:00'),
    (2, 2, 4, NULL, 3, 'Semifinal', 'Scheduled', '2026-10-21 17:00:00'),
    (3, 5, 6, NULL, 5, 'Group Stage', 'Scheduled', '2026-12-01 15:00:00');

-- Game maps (played maps of finished matches)
INSERT INTO GameMap (matchId, mapNumber, radiantTeamId, direTeamId, winnerTeamId, durationSeconds) VALUES
    (1, 1, 1, 2, 2, 3278),
    (2, 1, 3, 4, 3, 2108),
    (3, 1, 5, 6, 5, 1822),
    (4, 1, 7, 8, 8, 1761),
    (5, 1, 2, 3, 2, 2950),
    (5, 2, 3, 2, 3, 2629),
    (5, 3, 2, 3, 2, 3091),
    (6, 1, 5, 8, 8, 2425),
    (6, 2, 8, 5, 8, 3526),
    (7, 1, 2, 8, 2, 2045),
    (7, 2, 8, 2, 2, 2379),
    (7, 3, 2, 8, 8, 3166),
    (7, 4, 8, 2, 2, 2093);

-- Player statistics per map (requires the PlayerGameStat table)
INSERT INTO PlayerGameStat (gameMapId, playerId, heroId, kills, deaths, assists, netWorth, gpm, xpm) VALUES
    (1, 1, 18, 8, 11, 11, 18999, 347, 752),
    (1, 2, 2, 11, 9, 5, 26625, 487, 635),
    (1, 3, 10, 9, 11, 5, 19188, 351, 454),
    (1, 4, 11, 8, 5, 10, 8755, 160, 611),
    (1, 5, 15, 2, 6, 16, 10030, 183, 697),
    (1, 6, 16, 7, 7, 12, 23399, 428, 459),
    (1, 7, 13, 7, 9, 9, 29888, 547, 733),
    (1, 8, 19, 18, 5, 6, 27942, 511, 622),
    (1, 9, 8, 5, 3, 26, 13381, 244, 593),
    (1, 10, 9, 5, 6, 14, 17417, 318, 639),
    (2, 11, 17, 12, 9, 4, 19419, 552, 547),
    (2, 12, 7, 17, 7, 8, 26375, 750, 442),
    (2, 13, 13, 14, 4, 11, 28365, 807, 458),
    (2, 14, 1, 6, 7, 23, 16106, 458, 614),
    (2, 15, 4, 6, 8, 12, 15483, 440, 397),
    (2, 16, 19, 7, 5, 14, 18840, 536, 711),
    (2, 17, 2, 12, 8, 4, 23402, 666, 627),
    (2, 18, 20, 15, 7, 14, 16335, 464, 710),
    (2, 19, 6, 4, 7, 26, 15328, 436, 462),
    (2, 20, 11, 3, 11, 22, 10234, 291, 652),
    (3, 21, 13, 14, 9, 6, 24337, 801, 607),
    (3, 22, 10, 8, 6, 12, 32051, 1055, 428),
    (3, 23, 6, 10, 3, 7, 19080, 628, 612),
    (3, 24, 12, 8, 4, 23, 15465, 509, 393),
    (3, 25, 18, 8, 5, 15, 13881, 457, 436),
    (3, 26, 5, 13, 8, 8, 25106, 826, 671),
    (3, 27, 8, 8, 7, 13, 20392, 671, 431),
    (3, 28, 14, 16, 11, 8, 17579, 578, 467),
    (3, 29, 7, 2, 10, 11, 14218, 468, 749),
    (3, 30, 15, 3, 10, 13, 12150, 400, 521),
    (4, 31, 10, 4, 8, 4, 17580, 598, 391),
    (4, 32, 11, 8, 10, 5, 17537, 597, 541),
    (4, 33, 6, 16, 5, 11, 25949, 884, 586),
    (4, 34, 9, 6, 12, 16, 12866, 438, 598),
    (4, 35, 17, 2, 9, 21, 15055, 512, 579),
    (4, 36, 2, 11, 8, 9, 19944, 679, 392),
    (4, 37, 1, 11, 3, 9, 23744, 808, 532),
    (4, 38, 7, 19, 2, 10, 24224, 825, 657),
    (4, 39, 5, 8, 2, 16, 15594, 531, 749),
    (4, 40, 13, 4, 3, 15, 16070, 547, 440),
    (5, 6, 20, 19, 5, 10, 29855, 607, 776),
    (5, 7, 10, 9, 2, 6, 27895, 567, 718),
    (5, 8, 1, 18, 8, 12, 30202, 614, 510),
    (5, 9, 14, 5, 2, 17, 11191, 227, 521),
    (5, 10, 5, 10, 7, 23, 13161, 267, 450),
    (5, 11, 6, 14, 7, 13, 17465, 355, 663),
    (5, 12, 7, 4, 9, 14, 29496, 599, 554),
    (5, 13, 17, 14, 10, 12, 28362, 576, 408),
    (5, 14, 13, 1, 5, 17, 11854, 241, 493),
    (5, 15, 4, 3, 10, 22, 13793, 280, 499),
    (6, 11, 11, 16, 4, 8, 22078, 503, 701),
    (6, 12, 7, 13, 2, 6, 26943, 614, 561),
    (6, 13, 12, 15, 2, 10, 32031, 731, 707),
    (6, 14, 18, 5, 7, 12, 13449, 306, 659),
    (6, 15, 15, 7, 3, 14, 16854, 384, 389),
    (6, 6, 20, 12, 9, 7, 29923, 682, 673),
    (6, 7, 8, 4, 7, 10, 22235, 507, 640),
    (6, 8, 9, 5, 11, 5, 18324, 418, 550),
    (6, 9, 14, 5, 8, 19, 8340, 190, 463),
    (6, 10, 16, 5, 9, 19, 12433, 283, 562),
    (7, 6, 7, 18, 4, 12, 19483, 378, 541),
    (7, 7, 1, 15, 2, 6, 21685, 420, 439),
    (7, 8, 16, 15, 2, 14, 30540, 592, 571),
    (7, 9, 14, 4, 5, 21, 13479, 261, 652),
    (7, 10, 12, 5, 3, 17, 12036, 233, 547),
    (7, 11, 13, 11, 6, 5, 29716, 576, 575),
    (7, 12, 15, 8, 6, 13, 20939, 406, 558),
    (7, 13, 17, 11, 8, 11, 17981, 349, 563),
    (7, 14, 9, 8, 6, 28, 10827, 210, 415),
    (7, 15, 3, 2, 9, 25, 14373, 278, 515),
    (8, 21, 6, 9, 12, 6, 19219, 475, 492),
    (8, 22, 11, 15, 10, 9, 28432, 703, 589),
    (8, 23, 14, 16, 8, 13, 22252, 550, 459),
    (8, 24, 17, 8, 7, 28, 13380, 331, 600),
    (8, 25, 19, 5, 6, 20, 14845, 367, 543),
    (8, 36, 20, 11, 4, 11, 23319, 576, 659),
    (8, 37, 12, 17, 7, 8, 22838, 565, 453),
    (8, 38, 16, 15, 6, 5, 23389, 578, 674),
    (8, 39, 8, 10, 2, 22, 14272, 353, 661),
    (8, 40, 7, 8, 3, 23, 13759, 340, 727),
    (9, 36, 18, 7, 6, 8, 28157, 479, 446),
    (9, 37, 17, 12, 8, 13, 29557, 502, 778),
    (9, 38, 7, 19, 9, 11, 32948, 560, 553),
    (9, 39, 14, 3, 5, 11, 17203, 292, 705),
    (9, 40, 12, 4, 2, 18, 13675, 232, 779),
    (9, 21, 11, 7, 9, 11, 24436, 415, 698),
    (9, 22, 6, 14, 8, 9, 17294, 294, 655),
    (9, 23, 1, 16, 7, 4, 17566, 298, 548),
    (9, 24, 20, 4, 7, 24, 9690, 164, 741),
    (9, 25, 3, 5, 11, 12, 12649, 215, 744),
    (10, 6, 4, 14, 7, 14, 29863, 876, 555),
    (10, 7, 1, 12, 9, 9, 28938, 849, 510),
    (10, 8, 9, 14, 6, 9, 32745, 960, 398),
    (10, 9, 14, 10, 9, 14, 11178, 327, 567),
    (10, 10, 2, 7, 7, 24, 12628, 370, 520),
    (10, 36, 3, 12, 8, 10, 20981, 615, 677),
    (10, 37, 18, 4, 9, 10, 17057, 500, 627),
    (10, 38, 12, 13, 10, 5, 29976, 879, 630),
    (10, 39, 17, 6, 7, 20, 10949, 321, 419),
    (10, 40, 20, 3, 11, 18, 15896, 466, 702),
    (11, 36, 1, 7, 12, 8, 28710, 724, 449),
    (11, 37, 15, 12, 10, 14, 29772, 750, 566),
    (11, 38, 8, 14, 8, 10, 24727, 623, 457),
    (11, 39, 7, 3, 5, 14, 9075, 228, 721),
    (11, 40, 14, 1, 9, 18, 14467, 364, 471),
    (11, 6, 9, 9, 7, 8, 27852, 702, 445),
    (11, 7, 16, 14, 2, 6, 22056, 556, 764),
    (11, 8, 19, 9, 8, 14, 21521, 542, 708),
    (11, 9, 3, 10, 2, 27, 18843, 475, 533),
    (11, 10, 13, 6, 3, 26, 13983, 352, 618),
    (12, 6, 5, 13, 5, 8, 21386, 405, 463),
    (12, 7, 11, 12, 6, 7, 29376, 556, 596),
    (12, 8, 20, 14, 7, 10, 19267, 365, 503),
    (12, 9, 17, 4, 10, 25, 9742, 184, 461),
    (12, 10, 2, 7, 10, 23, 11763, 222, 740),
    (12, 36, 8, 10, 9, 8, 29311, 555, 666),
    (12, 37, 1, 16, 5, 11, 20503, 388, 758),
    (12, 38, 14, 10, 3, 5, 31387, 594, 561),
    (12, 39, 16, 5, 5, 13, 12410, 235, 708),
    (12, 40, 6, 9, 8, 16, 18368, 348, 395),
    (13, 36, 9, 11, 7, 6, 17760, 509, 666),
    (13, 37, 10, 7, 11, 9, 23471, 672, 691),
    (13, 38, 12, 14, 10, 13, 16790, 481, 766),
    (13, 39, 13, 5, 12, 12, 11776, 337, 557),
    (13, 40, 1, 2, 5, 18, 10431, 299, 421),
    (13, 6, 8, 16, 9, 4, 20150, 577, 668),
    (13, 7, 20, 8, 9, 10, 32093, 920, 694),
    (13, 8, 15, 14, 4, 12, 19359, 554, 543),
    (13, 9, 5, 5, 8, 10, 11861, 340, 427),
    (13, 10, 6, 5, 6, 27, 18049, 517, 389);


-- extra data for 3 lab
INSERT INTO Tournament (title, prizePool, format, startDate, endDate, status) VALUES
    ('The International 2026', 2500000.00, 'Double Elimination', '2026-08-13', '2026-08-23', 'Finished'),
    ('BLAST Slam 2026', 300000.00, 'Group Stage', '2026-06-10', '2026-06-18', 'Finished'),
    ('DreamLeague Season 27', 400000.00, 'Double Elimination', '2026-05-02', '2026-05-11', 'Finished'),
    ('ESL One Birmingham 2026', 500000.00, 'Single Elimination', '2026-07-08', '2026-07-12', 'Finished'),
    ('PGL Wallachia Season 7', 150000.00, 'Group Stage', '2026-11-03', '2026-11-12', 'Ongoing'),
    ('Riyadh Masters 2027', 1000000.00, 'Double Elimination', '2027-01-15', '2027-01-25', 'Upcoming'),
    ('FISSURE Universe Episode 5', 200000.00, 'Single Elimination', '2027-02-10', '2027-02-16', 'Upcoming');

INSERT INTO Team (name, tag, logoUrl, country, captainId) VALUES
    ('Odesa Sharks', 'ODS', 'https://cdn.example.com/logos/odesa_sharks.png', 'Ukraine', NULL),
    ('Bucharest Dragons', 'BCD', 'https://cdn.example.com/logos/bucharest_dragons.png', 'Romania', NULL);

INSERT INTO Player (teamId, nickname, realName, steamId, dotaRole, mmr) VALUES
    (9, 'Tide', 'Oleh Hordiienko', '76561198000123311', 'Carry', 8120),
    (9, 'Mirage', 'Yaroslav Bondar', '76561198000123902', 'Mid', 8466),
    (9, 'Anchor', 'Dmytro Rudenko', '76561198000124457', 'Offlane', 7712),
    (9, 'Reef', 'Maksym Tkachuk', '76561198000124981', 'Support', 7058),
    (9, 'Coral', 'Illia Sydorenko', '76561198000125634', 'Support', 6874),
    (10, 'Drako', 'Andrei Popescu', '76561198000126218', 'Carry', 8590),
    (10, 'Vlad', 'Mihai Ionescu', '76561198000126743', 'Mid', 8203),
    (10, 'Karpat', 'Cristian Dumitru', '76561198000127355', 'Offlane', 7481),
    (10, 'Lupu', 'Radu Stan', '76561198000127889', 'Support', 7166),
    (10, 'Bran', 'Florin Munteanu', '76561198000128426', 'Support', 6702);

UPDATE Team SET captainId = 41 WHERE id = 9;
UPDATE Team SET captainId = 46 WHERE id = 10;

INSERT INTO User (username, email, passwordHash, roleId) VALUES
    ('cap_odesa', 'captain@odesasharks.com', 'bc7d0e850ea6d49df586237e286c7cfb3719aa71a4ed201b80dba52df2fc6997', 2),
    ('fan_oleksandr', 'oleksandr@example.com', 'd0a697ef5e5899139254e7a5f3e98648ab99e0646bb8119c830648326dc9a77e', 1);

INSERT INTO `Match` (tournamentId, team1Id, team2Id, winnerTeamId, bestOf, stage, status, scheduledAt) VALUES
    (4, 10, 4, 10, 3, 'Semifinal', 'Finished', '2026-08-20 16:00:00'),
    (4, 7, 6, 7, 3, 'Semifinal', 'Finished', '2026-08-20 19:00:00'),
    (4, 10, 7, 10, 5, 'Final', 'Finished', '2026-08-23 18:00:00'),
    (7, 9, 1, 9, 3, 'Quarterfinal', 'Finished', '2026-07-09 14:00:00'),
    (8, 4, 5, NULL, 3, 'Group Stage', 'Live', '2026-11-05 15:00:00'),
    (8, 9, 10, NULL, 3, 'Group Stage', 'Scheduled', '2026-11-06 15:00:00');
