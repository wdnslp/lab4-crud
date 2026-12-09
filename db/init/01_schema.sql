SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS PlayerGameStat;
DROP TABLE IF EXISTS Hero;
DROP TABLE IF EXISTS GameMap;
DROP TABLE IF EXISTS Player;
DROP TABLE IF EXISTS `Match`;
DROP TABLE IF EXISTS User;
DROP TABLE IF EXISTS Role;
DROP TABLE IF EXISTS Team;
DROP TABLE IF EXISTS Tournament;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE Tournament (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    prizePool DECIMAL(12,2) NOT NULL,
    format VARCHAR(30) NOT NULL,
    startDate DATE NOT NULL,
    endDate DATE NOT NULL,
    status VARCHAR(20) NOT NULL,
    CHECK (prizePool >= 0)
);

CREATE TABLE Team (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    tag VARCHAR(10) NOT NULL,
    logoUrl VARCHAR(100),
    country VARCHAR(30) NOT NULL,
    captainId INT NULL
);

CREATE TABLE Role (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE User (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    passwordHash VARCHAR(100) NOT NULL,
    roleId INT NOT NULL,
    FOREIGN KEY (roleId) REFERENCES Role(id)
);

CREATE TABLE `Match` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tournamentId INT NOT NULL,
    team1Id INT NOT NULL,
    team2Id INT NOT NULL,
    winnerTeamId INT NULL,
    bestOf TINYINT NOT NULL,
    stage VARCHAR(30) NOT NULL,
    status VARCHAR(30) NOT NULL,
    scheduledAt DATETIME NOT NULL,
    FOREIGN KEY (tournamentId) REFERENCES Tournament(id),
    FOREIGN KEY (team1Id) REFERENCES Team(id),
    FOREIGN KEY (team2Id) REFERENCES Team(id),
    FOREIGN KEY (winnerTeamId) REFERENCES Team(id),
    CHECK (bestOf IN (1, 3, 5))
);

CREATE TABLE Player (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teamId INT NOT NULL,
    nickname VARCHAR(100) NOT NULL,
    realName VARCHAR(100) NOT NULL,
    steamId VARCHAR(32) NOT NULL UNIQUE,
    dotaRole VARCHAR(20) NOT NULL,
    mmr INT NOT NULL,
    FOREIGN KEY (teamId) REFERENCES Team(id),
    CHECK (dotaRole IN ('Carry', 'Mid', 'Offlane', 'Support'))
);

ALTER TABLE Team
    ADD FOREIGN KEY (captainId) REFERENCES Player(id);

CREATE TABLE GameMap (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matchId INT NOT NULL,
    mapNumber INT NOT NULL,
    radiantTeamId INT NOT NULL,
    direTeamId INT NOT NULL,
    winnerTeamId INT NOT NULL,
    durationSeconds INT NOT NULL,
    FOREIGN KEY (matchId) REFERENCES `Match`(id),
    FOREIGN KEY (radiantTeamId) REFERENCES Team(id),
    FOREIGN KEY (direTeamId) REFERENCES Team(id),
    FOREIGN KEY (winnerTeamId) REFERENCES Team(id),
    CHECK (durationSeconds > 0)
);

CREATE TABLE Hero (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    localizedName VARCHAR(30) NOT NULL,
    primaryAttr VARCHAR(15) NOT NULL,
    CHECK (primaryAttr IN ('strength', 'agility', 'intelligence', 'universal'))
);

CREATE TABLE PlayerGameStat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gameMapId INT NOT NULL,
    playerId INT NOT NULL,
    heroId INT NOT NULL,
    kills SMALLINT NOT NULL,
    deaths SMALLINT NOT NULL,
    assists SMALLINT NOT NULL,
    netWorth INT NOT NULL,
    gpm SMALLINT NOT NULL,
    xpm SMALLINT NOT NULL,
    FOREIGN KEY (gameMapId) REFERENCES GameMap(id),
    FOREIGN KEY (playerId) REFERENCES Player(id),
    FOREIGN KEY (heroId) REFERENCES Hero(id),
    CHECK (kills >= 0 AND netWorth >= 0)
);

