-- Main table for events
CREATE TABLE events (
    event_id SERIAL PRIMARY KEY,
    event_name VARCHAR(255),
    event_date DATE,
    event_type VARCHAR(255),
    event_location VARCHAR(255)
);

-- Table for user privileges
CREATE TABLE user_privileges (
    user_id SERIAL PRIMARY KEY,
    username VARCHAR(255),
    password VARCHAR(255),
    privilege_level INT
);

-- Inherited table for music events
CREATE TABLE music_events (
    music_genre VARCHAR(255),
    event_id INT REFERENCES events(event_id)
) INHERITS (events);

-- Inherited table for sports events
CREATE TABLE sports_events (
    sport_type VARCHAR(255),
    event_id INT REFERENCES events(event_id)
) INHERITS (events);

ALTER TABLE events
ADD COLUMN event_capacity INTEGER 

SELECT * FROM events;

--Inherited table for conference
CREATE TABLE conference(
	conference_topic VARCHAR(50),
	event_id INT REFERENCES events(event_id)
)INHERITS (events);

SELECT * FROM conference;
SELECT * FROM sports_events;
ALTER TABLE events
UPDATE events SET event_id = DEFAULT;
 
 CREATE TABLE exhibits(
	 exhibit_title VARCHAR(50),
	 event_id INT REFERENCES events(event_id)
 )INHERITS (events);
 SELECT * FROM exhibits;
 SELECT * FROM events;
 SELECT * FROM music_events;
 
