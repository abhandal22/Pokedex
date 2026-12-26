/*DROP TABLES*/ 

DROP TABLE Poke_Found_In;
DROP TABLE Gym_Leader_Found_R1;
DROP TABLE Gym_Leader_Found_R2;
DROP TABLE Learns;
DROP TABLE Moves_R1;
DROP TABLE Moves_R2;
DROP TABLE Variant_Pokemon_R1;
DROP TABLE Variant_Pokemon_R2;
DROP TABLE Mythic;
DROP TABLE Legendary_Mascot;
DROP TABLE Pokemon_Trains_R1;
DROP TABLE Pokemon_Trains_R2;
DROP TABLE Trainer_Belongs_Originates_R1;
DROP TABLE Trainer_Belongs_Originates_R2;
DROP TABLE Faction_R1;
DROP TABLE Faction_R2;
ALTER TABLE Region_TakesPlace_R1 DROP COLUMN numGeneration;
DROP TABLE Generation_TakesPlace;
DROP TABLE Region_TakesPlace_R1;
DROP TABLE Region_TakesPlace_R2;

/*CREATE TABLES*/ 
CREATE TABLE Region_TakesPlace_R1(
            capital VARCHAR(30) PRIMARY KEY,
            rName VARCHAR(30),
            weather CHAR(10)
        );

CREATE TABLE Region_TakesPlace_R2(
            weather CHAR(10) PRIMARY KEY,
            frequentType CHAR(10)
        );

CREATE TABLE Faction_R1 (
            fName VARCHAR(30) PRIMARY KEY,
            leader VARCHAR(30)
        );

CREATE TABLE Faction_R2 (
            leader VARCHAR(30) PRIMARY KEY,
            pokemonOnly INT
        );

CREATE TABLE Trainer_Belongs_Originates_R1 (
            trainerID INT PRIMARY KEY,
            name VARCHAR(30),
            numBadges INT,
            fName VARCHAR(30),
            capital VARCHAR(30) NOT NULL,
            FOREIGN KEY (fName) REFERENCES Faction_R1(fName), 
            FOREIGN KEY (capital) REFERENCES Region_TakesPlace_R1(capital) 
        );

CREATE TABLE Trainer_Belongs_Originates_R2 (
            numBadges INT PRIMARY KEY,
            levelLimit INT
        );

CREATE TABLE Pokemon_Trains_R1 (
            pokedexNum INT PRIMARY KEY,
            pName VARCHAR(30) UNIQUE NOT NULL, 
            pType1 CHAR(10) NOT NULL,
            pType2 CHAR(10),
            captured CHAR(3),
            numCurrentEvolution INT,
            numOfEvolutions INT,
            characteristic VARCHAR(30),
            trainerID INT,
            FOREIGN KEY (trainerID) REFERENCES Trainer_Belongs_Originates_R1 (trainerID) 
        );

CREATE TABLE Pokemon_Trains_R2 (
            characteristic VARCHAR(30) PRIMARY KEY,
            bIV CHAR(20)
       );

CREATE TABLE Variant_Pokemon_R1 (
            pokedexNum INT,
            vName VARCHAR(30),
            vType1 CHAR(10) NOT NULL,
            vType2 CHAR(10),
            captured CHAR(3),
            characteristic VARCHAR(30),
            PRIMARY KEY (vName, pokedexNum),
            FOREIGN KEY (pokedexNum) REFERENCES Pokemon_Trains_R1(pokedexNum) ON DELETE CASCADE
        );

CREATE TABLE Variant_Pokemon_R2 (
            characteristic VARCHAR(30) PRIMARY KEY,
            bIV CHAR(20)
        );

CREATE TABLE Mythic (
            pokedexNum INT PRIMARY KEY,
            item VARCHAR(30),
            FOREIGN KEY (pokedexNum) REFERENCES Pokemon_Trains_R1(pokedexNum) ON DELETE CASCADE
        );

CREATE TABLE Generation_TakesPlace(
            numGeneration INT PRIMARY KEY,
            numOfPokemon INT,
            capital VARCHAR(30) NOT NULL,
            UNIQUE (capital), 
            FOREIGN KEY (capital) REFERENCES Region_TakesPlace_R1(capital) 
        );

ALTER TABLE Region_TakesPlace_R1 ADD numGeneration INT;
ALTER TABLE Region_TakesPlace_R1 ADD CONSTRAINT UGen UNIQUE (numGeneration);
ALTER TABLE Region_TakesPlace_R1 ADD CONSTRAINT FGen FOREIGN KEY (numGeneration) REFERENCES Generation_TakesPlace(numGeneration);


CREATE TABLE Legendary_Mascot (
            pokedexNum INT PRIMARY KEY,
            eventOnly INT,
            numGeneration INT,
            FOREIGN KEY (pokedexNum) REFERENCES Pokemon_Trains_R1(pokedexNum) ON DELETE CASCADE,
            FOREIGN KEY (numGeneration) REFERENCES Generation_TakesPlace(numGeneration) 
        );

CREATE TABLE Moves_R1 (
            mName VARCHAR(30) PRIMARY KEY,
            mType CHAR(10),
            powerPoints INT
        );

CREATE TABLE Moves_R2  (
            mType CHAR(10) PRIMARY KEY,
            effective CHAR(10),
            weak CHAR(10)
        );

CREATE TABLE Learns (
            pokedexNum INT,
            mName VARCHAR(30),
            PRIMARY KEY (pokedexNum, mName),
            FOREIGN KEY (pokedexNum) REFERENCES Pokemon_Trains_R1(pokedexNum) ON DELETE CASCADE, 
            FOREIGN KEY (mName) REFERENCES Moves_R1(mName)
        );

CREATE TABLE Gym_Leader_Found_R1 (
            leaderID INT PRIMARY KEY,
            name VARCHAR(30),
            defeated CHAR(3),
            badgeName VARCHAR(30),
            capital VARCHAR(30) NOT NULL,
            FOREIGN KEY(capital) REFERENCES Region_TakesPlace_R1    
            (capital)
       );

CREATE TABLE Gym_Leader_Found_R2 (
            badgeName VARCHAR(30) PRIMARY KEY,
            sType VARCHAR(30)
       );

CREATE TABLE Poke_Found_In (
            pokedexNum INT,
            capital VARCHAR(30),
            PRIMARY KEY (pokedexNum, capital),
            FOREIGN KEY (pokedexNum) REFERENCES Pokemon_Trains_R1 ON DELETE CASCADE,
            FOREIGN KEY (capital) REFERENCES Region_TakesPlace_R1
       );

/*INSERTS*/

/*INSERTS For Region_TakesPlace_R1, Generation_TakesPlace, and related set up*/

INSERT INTO Region_TakesPlace_R1(capital, rName, weather, numGeneration) VALUES ('Saffron', 'Kanto', 'Mild', null);
INSERT INTO Region_TakesPlace_R1(capital, rName, weather, numGeneration) VALUES ('Mauville', 'Hoenn', 'Dry', null);
INSERT INTO Region_TakesPlace_R1(capital, rName, weather, numGeneration) VALUES ('Jubilife', 'Sinnoh', 'Snowy', null);
INSERT INTO Region_TakesPlace_R1(capital, rName, weather, numGeneration) VALUES ('Castelia', 'Unova', 'Rainy', null);
INSERT INTO Region_TakesPlace_R1(capital, rName, weather, numGeneration) VALUES ('Hauoli', 'Alola', 'Hot', null);
INSERT INTO Region_TakesPlace_R1(capital, rName, weather, numGeneration) VALUES ('Wyndon', 'Galar', 'Rainy', null);
INSERT INTO Region_TakesPlace_R1(capital, rName, weather, numGeneration) VALUES ('Great Crater', 'Paldea', 'Hot', null);

INSERT INTO Generation_TakesPlace(numGeneration, numOfPokemon, capital) VALUES (1, 151, 'Saffron');
INSERT INTO Generation_TakesPlace(numGeneration, numOfPokemon, capital) VALUES (3, 135, 'Mauville');
INSERT INTO Generation_TakesPlace(numGeneration, numOfPokemon, capital) VALUES (4, 107, 'Jubilife');
INSERT INTO Generation_TakesPlace(numGeneration, numOfPokemon, capital) VALUES (5, 156, 'Castelia');
INSERT INTO Generation_TakesPlace(numGeneration, numOfPokemon, capital) VALUES (7, 86, 'Hauoli');
INSERT INTO Generation_TakesPlace(numGeneration, numOfPokemon, capital) VALUES (8, 96, 'Wyndon');
INSERT INTO Generation_TakesPlace(numGeneration, numOfPokemon, capital) VALUES (9, 120, 'Great Crater');

UPDATE Region_TakesPlace_R1 SET numGeneration = 1 WHERE capital = 'Saffron';
UPDATE Region_TakesPlace_R1 SET numGeneration = 3 WHERE capital = 'Mauville';
UPDATE Region_TakesPlace_R1 SET numGeneration = 4 WHERE capital = 'Jubilife';
UPDATE Region_TakesPlace_R1 SET numGeneration = 5 WHERE capital = 'Castelia';
UPDATE Region_TakesPlace_R1 SET numGeneration = 7 WHERE capital = 'Hauoli';
UPDATE Region_TakesPlace_R1 SET numGeneration = 8 WHERE capital = 'Wyndon';
UPDATE Region_TakesPlace_R1 SET numGeneration = 9 WHERE capital = 'Great Crater';

ALTER TABLE Region_TakesPlace_R1 MODIFY numGeneration int NOT NULL;

/*INSERTS For Region_TakesPlace_R2*/

INSERT INTO Region_TakesPlace_R2(weather, frequentType) VALUES ('Mild', 'Normal');
INSERT INTO Region_TakesPlace_R2(weather, frequentType) VALUES ('Dry', 'Ground');
INSERT INTO Region_TakesPlace_R2(weather, frequentType) VALUES ('Snowy', 'Ice');
INSERT INTO Region_TakesPlace_R2(weather, frequentType) VALUES ('Rainy', 'Water');
INSERT INTO Region_TakesPlace_R2(weather, frequentType) VALUES ('Hot', 'Fire');

/*INSERTS For Faction_R1*/

INSERT INTO Faction_R1(fName, leader) VALUES ('Team Rocket', 'Giovanni');
INSERT INTO Faction_R1(fName, leader) VALUES ('Team Magma', 'Maxie');
INSERT INTO Faction_R1(fName, leader) VALUES ('Team Aqua', 'Archie');
INSERT INTO Faction_R1(fName, leader) VALUES ('Team Galactic', 'Cyrus');
INSERT INTO Faction_R1(fName, leader) VALUES ('Team Skull', 'Guzma');
INSERT INTO Faction_R1(fName, leader) VALUES ('Team Meanies', 'Gengar');

/*INSERTS For Faction_R2*/

INSERT INTO Faction_R2(leader, pokemonOnly) VALUES ('Giovanni', 0);
INSERT INTO Faction_R2(leader, pokemonOnly) VALUES ('Maxie', 0);
INSERT INTO Faction_R2(leader, pokemonOnly) VALUES ('Archie', 0);
INSERT INTO Faction_R2(leader, pokemonOnly) VALUES ('Cyrus', 0);
INSERT INTO Faction_R2(leader, pokemonOnly) VALUES ('Guzma', 0);
INSERT INTO Faction_R2(leader, pokemonOnly) VALUES ('Gengar', 1);

/*INSERTS For Trainer_Belongs_Originates_R1*/

INSERT INTO Trainer_Belongs_Originates_R1(trainerID, name, numBadges, fName, capital) 
        VALUES (1, 'Ash', 53, null, 'Saffron');
INSERT INTO Trainer_Belongs_Originates_R1(trainerID, name, numBadges, fName, capital) 
        VALUES (2, 'Dawn', 10, null, 'Jubilife');
INSERT INTO Trainer_Belongs_Originates_R1(trainerID, name, numBadges, fName, capital) 
        VALUES (3, 'James', 0, 'Team Rocket', 'Saffron');
INSERT INTO Trainer_Belongs_Originates_R1(trainerID, name, numBadges, fName, capital) 
        VALUES (4, 'Maxie', 5, 'Team Magma', 'Mauville');
INSERT INTO Trainer_Belongs_Originates_R1(trainerID, name, numBadges, fName, capital) 
        VALUES (5, 'Archie', 6, 'Team Aqua', 'Mauville');
INSERT INTO Trainer_Belongs_Originates_R1(trainerID, name, numBadges, fName, capital) 
        VALUES (6, 'Cyrus', 7, 'Team Galactic', 'Jubilife');
INSERT INTO Trainer_Belongs_Originates_R1(trainerID, name, numBadges, fName, capital) 
        VALUES (7, 'Guzma', 16, 'Team Skull', 'Hauoli');
INSERT INTO Trainer_Belongs_Originates_R1(trainerID, name, numBadges, fName, capital) 
        VALUES (8, 'Jessie', 15, 'Team Rocket', 'Saffron');
INSERT INTO Trainer_Belongs_Originates_R1(trainerID, name, numBadges, fName, capital) 
        VALUES (9, 'Bill', 16, 'Team Rocket', 'Jubilife');
INSERT INTO Trainer_Belongs_Originates_R1(trainerID, name, numBadges, fName, capital) 
        VALUES (10, 'Tim', 16, 'Team Magma', 'Hauoli');
INSERT INTO Trainer_Belongs_Originates_R1(trainerID, name, numBadges, fName, capital) 
        VALUES (11, 'Liko', 15, 'Team Galactic', 'Wyndon');

/*INSERTS For Trainer_Belongs_Originates_R2*/

INSERT INTO Trainer_Belongs_Originates_R2(numBadges, levelLimit) VALUES (0, 20);
INSERT INTO Trainer_Belongs_Originates_R2(numBadges, levelLimit) VALUES (1, 25);
INSERT INTO Trainer_Belongs_Originates_R2(numBadges, levelLimit) VALUES (2, 30);
INSERT INTO Trainer_Belongs_Originates_R2(numBadges, levelLimit) VALUES (3, 35);
INSERT INTO Trainer_Belongs_Originates_R2(numBadges, levelLimit) VALUES (4, 40);
INSERT INTO Trainer_Belongs_Originates_R2(numBadges, levelLimit) VALUES (5, 45);
INSERT INTO Trainer_Belongs_Originates_R2(numBadges, levelLimit) VALUES (6, 50);
INSERT INTO Trainer_Belongs_Originates_R2(numBadges, levelLimit) VALUES (7, 55);
INSERT INTO Trainer_Belongs_Originates_R2(numBadges, levelLimit) VALUES (8, 100);

/*INSERTS For Pokemon_Trains_R1*/

INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2,
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (6, 'Charizard', 'Fire', 'Flying', 'Yes', 3, 3, 'Loves to eat', 11);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2,
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (10, 'Caterpie', 'Bug', null, 'Yes', 1, 3, 'Loves to eat', 8);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2,
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (19, 'Rattata', 'Normal', null, 'No', 1, 2, 'Sturdy body', 8);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2,
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (56, 'Mankey', 'Fighting', null, 'No', 1, 3, 'Highly curious', 7);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2,
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (61, 'Poliwhirl', 'Water', null, 'No', 2, 3, 'Strong willed', 6);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2,
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (77, 'Ponyta', 'Fire', null, 'No', 1, 2, 'Sturdy body', 6);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2,
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (86, 'Seel', 'Water', null, 'No', 1, 2, 'Sturdy body', 5);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2,
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (104, 'Cubone', 'Ground', null, 'No', 1, 2, 'Proud of its power', 7);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2,
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (102, 'Exeggcute', 'Grass', 'Psychic', 'No', 1, 2, 'Loves to eat', 7);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2,
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (126, 'Magmar', 'Fire', null, 'No', 2, 3, 'Highly curious', 4);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2,
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (25, 'Pikachu', 'Electric', null, 'No', 2, 3, 'Proud of its power', 1);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2,
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (80, 'Slowbro', 'Water', 'Psychic', 'No', 2, 2, 'Loves to eat', 1);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (393, 'Piplup', 'Water', null, 'No', 1, 3, 'Sturdy body', 2);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (52, 'Meowth', 'Normal', null, 'No', 1, 2, 'Highly curious', 3);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (262, 'Mightyena', 'Dark', null, 'No', 1, 2, 'Strong willed', 4);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (319, 'Sharpedo', 'Water', 'Dark', 'No', 2, 2, 'Likes to run', 5);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (130, 'Gyarados', 'Water', 'Flying', 'No', 2, 2, 'Loves to eat', 6);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (127, 'Pinsir', 'Bug', 'Flying', 'No', 1, 1, 'Proud of its power', 7);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (151, 'Mew', 'Psychic', null, 'Yes', 1, 1, 'Likes to run', 3);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (251, 'Celebi', 'Psychic', 'Grass', 'No', 1, 1, 'Strong willed', null);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (386, 'Deoxys', 'Psychic', null, 'No', 1, 1, 'Highly curious', null);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (490, 'Manaphy', 'Water', null, 'No', 1, 1, 'Loves to eat', 5);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (491, 'Darkrai', 'Dark', null, 'No', 1, 1, 'Strong willed', null);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (483, 'Dialga', 'Steel', 'Dragon', 'No', 1, 1, 'Proud of its power', 10);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (484, 'Palkia', 'Water', 'Dragon', 'No', 1, 1, 'Strong willed', 5);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (493, 'Arceus', 'Normal', null, 'No', 1, 1, 'Likes to run', null);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (381, 'Latios', 'Dragon', 'Psychic', 'No', 1, 1, 'Highly curious', 1);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (789, 'Cosmog', 'Psychic', null, 'No', 1, 3, 'Highly curious', 10);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (800, 'Necrozma', 'Psychic', null, 'No', 1, 1, 'Strong willed', null);
INSERT INTO Pokemon_Trains_R1(pokedexNum, pName, pType1, pType2, 
        captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) 
        VALUES (898, 'Calyrex', 'Psychic', 'Grass', 'No', 1, 1, 'Likes to run', null);

/*INSERTS For Pokemon_Trains_R2*/

INSERT INTO Pokemon_Trains_R2(characteristic, bIV) VALUES ('Loves to eat', 'HP');
INSERT INTO Pokemon_Trains_R2(characteristic, bIV) VALUES ('Proud of its power', 'Attack');
INSERT INTO Pokemon_Trains_R2(characteristic, bIV) VALUES ('Sturdy body', 'Defense');
INSERT INTO Pokemon_Trains_R2(characteristic, bIV) VALUES ('Highly curious', 'Special Attack');
INSERT INTO Pokemon_Trains_R2(characteristic, bIV) VALUES ('Strong willed', 'Special Defense');
INSERT INTO Pokemon_Trains_R2(characteristic, bIV) VALUES ('Likes to run', 'Speed');

/*INSERTS For Variant_Pokemon_R1*/

INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (6, 'Mega', 'Fire', 'Dragon', 'No', 'Proud of its power');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (6, 'Alolan', 'Fire', 'Water', 'No', 'Strong willed');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (6, 'Galarian', 'Fire', 'Flying', 'No', 'Highly curious');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (52, 'Alolan', 'Dark', null, 'No', 'Sturdy body');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (52, 'Galarian', 'Steel', null, 'No', 'Likes to run');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (80, 'Galarian', 'Poison', 'Psychic', 'No', 'Sturdy body');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (80, 'Mega', 'Water', 'Psychic', 'No', 'Loves to eat');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (130, 'Mega', 'Water', 'Dark', 'No', 'Highly curious');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (319, 'Mega', 'Water', 'Dark', 'No', 'Sturdy body');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (381, 'Mega', 'Dragon', 'Psychic', 'Yes', 'Strong willed');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (381, 'Alolan', 'Dragon', 'Water', 'No', 'Likes to run');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (381, 'Galarian', 'Dragon', 'Steel', 'No', 'Proud of its power');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (800, 'Mega', 'Psychic', 'Dragon', 'No', 'Strong willed');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (800, 'Alolan', 'Psychic', 'Steel', 'No', 'Likes to run');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (800, 'Galarian', 'Psychic', 'Ghost', 'No', 'Proud of its power');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (898, 'Mega', 'Psychic', 'Ice', 'No', 'Likes to run');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (898, 'Galarian', 'Psychic', 'Ghost', 'No', 'Strong willed');
INSERT INTO Variant_Pokemon_R1(pokedexNum, vName, vType1, vType2, captured, characteristic) 
        VALUES (898, 'Alolan', 'Psychic', 'Fire', 'No', 'Proud of its power');

/*INSERTS For Variant_Pokemon_R2*/

INSERT INTO Variant_Pokemon_R2(characteristic, bIV) VALUES ('Loves to eat', 'HP');
INSERT INTO Variant_Pokemon_R2(characteristic, bIV) VALUES ('Proud of its power', 'Attack');
INSERT INTO Variant_Pokemon_R2(characteristic, bIV) VALUES ('Sturdy body', 'Defense');
INSERT INTO Variant_Pokemon_R2(characteristic, bIV) VALUES ('Highly curious', 'Special Attack');
INSERT INTO Variant_Pokemon_R2(characteristic, bIV) VALUES ('Strong willed', 'Special Defense');
INSERT INTO Variant_Pokemon_R2(characteristic, bIV) VALUES ('Likes to run', 'Speed');

/*INSERTS For Mythic*/

INSERT INTO Mythic(pokedexNum, item) VALUES (151, 'Old Sea Map');
INSERT INTO Mythic(pokedexNum, item) VALUES (251, 'GS Ball');
INSERT INTO Mythic(pokedexNum, item) VALUES (386, 'AuroraTicket');
INSERT INTO Mythic(pokedexNum, item) VALUES (490, 'Manaphy Egg');
INSERT INTO Mythic(pokedexNum, item) VALUES (491, 'Member Card');

/*INSERTS For Legendary_Mascot*/

INSERT INTO Legendary_Mascot(pokedexNum, eventOnly, numGeneration) VALUES (483, 0, 4);
INSERT INTO Legendary_Mascot(pokedexNum, eventOnly, numGeneration) VALUES (484, 0, 4);
INSERT INTO Legendary_Mascot(pokedexNum, eventOnly, numGeneration) VALUES (493, 1, null);
INSERT INTO Legendary_Mascot(pokedexNum, eventOnly, numGeneration) VALUES (381, 0, null);
INSERT INTO Legendary_Mascot(pokedexNum, eventOnly, numGeneration) VALUES (789, 0, 7);

/*INSERTS For Moves_R1*/

INSERT INTO Moves_R1(mName, mType, powerPoints) VALUES ('Karate Chop', 'Fighting', 25);
INSERT INTO Moves_R1(mName, mType, powerPoints) VALUES ('Pin Missile', 'Bug', 15);
INSERT INTO Moves_R1(mName, mType, powerPoints) VALUES ('Ice Punch', 'Ice', 15);
INSERT INTO Moves_R1(mName, mType, powerPoints) VALUES ('Sand Attack', 'Ground', 15);
INSERT INTO Moves_R1(mName, mType, powerPoints) VALUES ('Poison Sting', 'Poison', 35);
INSERT INTO Moves_R1(mName, mType, powerPoints) VALUES ('Flamethrower', 'Fire', 15);
INSERT INTO Moves_R1(mName, mType, powerPoints) VALUES ('Psybeam', 'Psychic', 20);
INSERT INTO Moves_R1(mName, mType, powerPoints) VALUES ('Bubble Beam', 'Water', 20);
INSERT INTO Moves_R1(mName, mType, powerPoints) VALUES ('Thunderbolt', 'Electric', 15);
INSERT INTO Moves_R1(mName, mType, powerPoints) VALUES ('Bite', 'Dark', 25);
INSERT INTO Moves_R1(mName, mType, powerPoints) VALUES ('Leafage', 'Grass', 40);
INSERT INTO Moves_R1(mName, mType, powerPoints) VALUES ('Metal Claw', 'Steel', 35);
INSERT INTO Moves_R1(mName, mType, powerPoints) VALUES ('Dragon Claw', 'Dragon', 15);

/*INSERTS For Moves_R2*/

INSERT INTO Moves_R2(mType, effective, weak) VALUES ('Fighting', 'Ice', 'Poison');
INSERT INTO Moves_R2(mType, effective, weak) VALUES ('Bug', 'Grass', 'Fire');
INSERT INTO Moves_R2(mType, effective, weak) VALUES ('Ice', 'Ground', 'Water');
INSERT INTO Moves_R2(mType, effective, weak) VALUES ('Ground', 'Fire', 'Grass');
INSERT INTO Moves_R2(mType, effective, weak) VALUES ('Poison', 'Fairy', 'Poison');
INSERT INTO Moves_R2(mType, effective, weak) VALUES ('Fire', 'Grass', 'Water');
INSERT INTO Moves_R2(mType, effective, weak) VALUES ('Psychic', 'Fighting', 'Steel');
INSERT INTO Moves_R2(mType, effective, weak) VALUES ('Water', 'Fire', 'Grass');
INSERT INTO Moves_R2(mType, effective, weak) VALUES ('Electric', 'Flying', 'Dragon');
INSERT INTO Moves_R2(mType, effective, weak) VALUES ('Dark', 'Psychic', 'Fighting');
INSERT INTO Moves_R2(mType, effective, weak) VALUES ('Grass', 'Water', 'Fire');
INSERT INTO Moves_R2(mType, effective, weak) VALUES ('Steel', 'Ice', 'Electric');
INSERT INTO Moves_R2(mType, effective, weak) VALUES ('Dragon', 'Dragon', 'Steel');
INSERT INTO Moves_R2(mType, effective, weak) VALUES ('Normal', 'Normal', 'Normal');
INSERT INTO Moves_R2(mType, effective, weak) VALUES ('Flying', 'Grass', 'Electric');

/*INSERTS For Learns*/

INSERT INTO Learns(pokedexNum, mName) VALUES (127, 'Pin Missile');
INSERT INTO Learns(pokedexNum, mName) VALUES (6, 'Flamethrower');
INSERT INTO Learns(pokedexNum, mName) VALUES (151, 'Psybeam');
INSERT INTO Learns(pokedexNum, mName) VALUES (484, 'Bubble Beam');
INSERT INTO Learns(pokedexNum, mName) VALUES (25, 'Thunderbolt');
INSERT INTO Learns(pokedexNum, mName) VALUES (393, 'Bubble Beam');
INSERT INTO Learns(pokedexNum, mName) VALUES (52, 'Bite');
INSERT INTO Learns(pokedexNum, mName) VALUES (262, 'Bite');
INSERT INTO Learns(pokedexNum, mName) VALUES (319, 'Bubble Beam');
INSERT INTO Learns(pokedexNum, mName) VALUES (130, 'Bubble Beam');
INSERT INTO Learns(pokedexNum, mName) VALUES (251, 'Leafage');
INSERT INTO Learns(pokedexNum, mName) VALUES (386, 'Psybeam');
INSERT INTO Learns(pokedexNum, mName) VALUES (490, 'Bubble Beam');
INSERT INTO Learns(pokedexNum, mName) VALUES (491, 'Bite');
INSERT INTO Learns(pokedexNum, mName) VALUES (483, 'Metal Claw');
INSERT INTO Learns(pokedexNum, mName) VALUES (493, 'Thunderbolt');
INSERT INTO Learns(pokedexNum, mName) VALUES (381, 'Dragon Claw');
INSERT INTO Learns(pokedexNum, mName) VALUES (789, 'Psybeam');
INSERT INTO Learns(pokedexNum, mName) VALUES (10, 'Bite');
INSERT INTO Learns(pokedexNum, mName) VALUES (19, 'Bite');
INSERT INTO Learns(pokedexNum, mName) VALUES (56, 'Karate Chop');
INSERT INTO Learns(pokedexNum, mName) VALUES (61, 'Bubble Beam');
INSERT INTO Learns(pokedexNum, mName) VALUES (77, 'Flamethrower');
INSERT INTO Learns(pokedexNum, mName) VALUES (86, 'Bubble Beam');
INSERT INTO Learns(pokedexNum, mName) VALUES (104, 'Sand Attack');
INSERT INTO Learns(pokedexNum, mName) VALUES (102, 'Leafage');
INSERT INTO Learns(pokedexNum, mName) VALUES (126, 'Flamethrower');
INSERT INTO Learns(pokedexNum, mName) VALUES (80, 'Bubble Beam');
INSERT INTO Learns(pokedexNum, mName) VALUES (800, 'Psybeam');
INSERT INTO Learns(pokedexNum, mName) VALUES (898, 'Psybeam');

/*INSERTS For Gym_Leader_Found_R1*/

INSERT INTO Gym_Leader_Found_R1(leaderID, name, defeated, badgeName, capital) 
        VALUES (1, 'Blaine', 'Yes', 'Volcano Badge', 'Saffron');
INSERT INTO Gym_Leader_Found_R1(leaderID, name, defeated, badgeName, capital) 
        VALUES (2, 'Roxanne', 'No', 'Stone Badge', 'Mauville');
INSERT INTO Gym_Leader_Found_R1(leaderID, name, defeated, badgeName, capital) 
        VALUES (3, 'Wallace', 'No', 'Rain Badge', 'Mauville');
INSERT INTO Gym_Leader_Found_R1(leaderID, name, defeated, badgeName, capital) 
        VALUES (4, 'Candice', 'Yes', 'Icicle Badge', 'Jubilife');
INSERT INTO Gym_Leader_Found_R1(leaderID, name, defeated, badgeName, capital) 
        VALUES (5, 'Milo', 'No', 'Grass Badge', 'Wyndon');
INSERT INTO Gym_Leader_Found_R1(leaderID, name, defeated, badgeName, capital) 
        VALUES (6, 'Brassius', 'Yes', 'Grass Badge', 'Great Crater');

/*INSERTS For Gym_Leader_Found_R2*/

INSERT INTO Gym_Leader_Found_R2(badgeName, sType) VALUES ('Volcano Badge', 'Fire');
INSERT INTO Gym_Leader_Found_R2(badgeName, sType) VALUES ('Stone Badge', 'Rock');
INSERT INTO Gym_Leader_Found_R2(badgeName, sType) VALUES ('Rain Badge', 'Water');
INSERT INTO Gym_Leader_Found_R2(badgeName, sType) VALUES ('Icicle Badge', 'Ice');
INSERT INTO Gym_Leader_Found_R2(badgeName, sType) VALUES ('Grass Badge', 'Grass');

/*INSERTS For Poke_Found_In*/

INSERT INTO Poke_Found_In(pokedexNum, capital) VALUES (25, 'Saffron');
INSERT INTO Poke_Found_In(pokedexNum, capital) VALUES (6, 'Saffron');
INSERT INTO Poke_Found_In(pokedexNum, capital) VALUES (393, 'Jubilife');
INSERT INTO Poke_Found_In(pokedexNum, capital) VALUES (789, 'Hauoli');
INSERT INTO Poke_Found_In(pokedexNum, capital) VALUES (381, 'Mauville');

commit;
