SELECT * FROM sports_events
SELECT * FROM events
SELECT * FROM exhibits
SELECT * FROM conference
SELECT * FROM music_events
SELECT * FROM user_privileges
DELETE FROM music_events
DELETE FROM conference;
 
INSERT INTO events(event_name,event_date,event_type,event_location,event_capacity)
VALUES ('Music festival','2023-04-15','music','city park', 980)
RETURNING event_id;

CREATE TABLE music_event (
	music_event_id SERIAL PRIMARY KEY,
	event_name VARCHAR(100) NOT NULL,
	event_date DATE NOT NULL,
	event_location VARCHAR(50)NOT NULL,
	event_capacity INTEGER NOT NULL,
	music_genre VARCHAR(50)NOT NULL
);
SELECT * FROM music_event
ALTER TABLE music_event
ADD COLUMN event_type VARCHAR(50)NOT NULL;

INSERT INTO music_event (event_name,event_date,event_location,event_capacity, music_genre,event_type)
SELECT event_name, event_date,event_location, event_capacity,'' AS music_genre, event_type
FROM events;

DROP TABLE events CASCADE;
ALTER TABLE music_event RENAME TO events
SELECT * FROM events

ALTER TABLE events
RENAME COLUMN music_event_id TO event_id

CREATE TABLE sports_event(
	event_id INTEGER PRIMARY KEY,
	sports_type VARCHAR(50)NOT NULL,
	FOREIGN KEY (event_id) REFERENCES events(event_id)
	);

SELECT * FROM sports_event

CREATE TABLE music_event(
	event_id INTEGER PRIMARY KEY,
	music_genre VARCHAR(50)NOT NULL,
	FOREIGN KEY (event_id) REFERENCES events(event_id)
	);
	
SELECT * FROM music_event

CREATE TABLE conference(
	event_id INTEGER PRIMARY KEY,
	conference_topic VARCHAR(50)NOT NULL,
	FOREIGN KEY (event_id) REFERENCES events(event_id)
	);
	
SELECT * FROM conference	

CREATE TABLE exhibitions(
	event_id INTEGER PRIMARY KEY,
	exhibit_type VARCHAR(50)NOT NULL,
	FOREIGN KEY (event_id) REFERENCES events(event_id)
	);
	
SELECT * FROM exhibitions	

INSERT INTO sports_event (event_id,sports_type)
VALUES (4,'Soccer');
 SELECT * FROM sports_event
 SELECT * FROM events
 
 INSERT INTO conference (event_id,conference_topic)
VALUES (5,'Career Talk');
SELECT * FROM conference

 INSERT INTO music_event (event_id,music_genre)
VALUES (2,'Rock'),
        (3,'Jazz'),
		(7,'Dancehall'),
		(8,'Riddim');
		
SELECT * FROM music_event
SELECT * FROM exhibitions
SELECT * FROM events
INSERT INTO exhibitions(event_id, exhibit_type)
VALUES (6, 'Motorcade');
SELECT * FROM user_privileges

ALTER TABLE user_privileges ALTER COLUMN user_id SET DEFAULT nextval('user_privileges_user_id_seq');
ALTER TABLE user_privileges ADD COLUMN privilege_levels VARCHAR(50);

UPDATE user_privileges SET privilege_levels = CASE privilege_level
   WHEN 1 THEN 'admin'
   WHEN 2 THEN 'moderator'
   WHEN 3 THEN 'user'
   ELSE 'unknown'
  END; 
  
 ALTER TABLE user_privileges DROP COLUMN privilege_level 
 
 --creating the users table
 CREATE TABLE users(
	 id SERIAL PRIMARY KEY NOT NULL,
	 username VARCHAR(50)NOT NULL,
	 email VARCHAR(100)NOT NULL,
	 password VARCHAR(100)NOT NULL,
	 registration_date TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
 );
 

		
SELECT * FROM users		
DELETE FROM users;

--Enable extension pgcrypto
CREATE EXTENSION IF NOT EXISTS pgcrypto;

--Modifying table to include hashed passwords
ALTER TABLE users ADD COLUMN hashed_password VARCHAR(100);
UPDATE users SET hashed_password = crypt(password, gen_salt('bf'));

 INSERT INTO users (username, email, password)
 VALUES ('john_doe','john@gmail.com','fukumean'),
        ('jane_smith','jane2@gmail.com','uncharted101'),
		('praying_mantis','mantis12@gmail.com','crazyhooker');
		
SELECT * FROM users		
SELECT * FROM pg_extension WHERE extname = 'pgcrypto';