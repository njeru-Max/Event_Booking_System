<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Call the connectToDatabase() function from database.php to get the database connection
    $conn = connectToDatabase();

    // Retrieve the selected event type from the form
    $event = $_POST["event"];

    //common event data
    $eventName = $_POST["event_name"];
    $eventDate = $_POST["event_date"];
    $eventLocation = $_POST["event_location"];
    $eventCapacity = $_POST["event_capacity"];
    $event_type = $_POST["event_type"];
    //insert query for events table
    $query = "INSERT INTO events (event_name, event_date, event_location, event_capacity, event_type)VALUES ($1,$2,$3,$4,$5)";
    $stmt = pg_prepare($conn, "insert_event", $query);
    $result = pg_execute($conn, "insert_event", [$eventName, $eventDate, $eventLocation, $eventCapacity, $eventType]);

    //chack if insertion was succesful and display a message
    if (!$result) {
        echo "<p>Event booking successful!";
    } else {
        echo "<p>Error: Event not booked.";
    }
    // Switch-case to handle different event types
    switch ($event) {
        case "conference":
            // Handle conference event and insert data into the conference table
            $conferenceTopic = $_POST["conference_topic"];
            

            // Prepare and execute the INSERT query for the conference table
            $query = "INSERT INTO conference (topic) VALUES ($1)";
            $stmt = pg_prepare($conn, "insert_conference", $query);
            $result = pg_execute($conn, "insert_conference", array($conferenceTopic));
            break;

        case "exhibition":
            // Handle exhibition event and insert data into the exhibition table
            $exhibitionType = $_POST["exhibition_type"];
           

            // Prepare and execute the INSERT query for the exhibition table
            $query = "INSERT INTO exhibition (type) VALUES ($1)";
            $stmt = pg_prepare($conn, "insert_exhibition", $query);
            $result = pg_execute($conn, "insert_exhibition", array($exhibitionType));
            break;

        case "music":
            // Handle music event and insert data into the music_event table
            $musicGenre = $_POST["music_genre"];

            // Prepare and execute the INSERT query for the music_event table
            $query = "INSERT INTO music_event ( genre) VALUES ($1)";
            $stmt = pg_prepare($conn, "insert_music_event", $query);
            $result = pg_execute($conn, "insert_music_event", [$musicGenre]);
            break;

        case "sports":
            // Handle sports event and insert data into the sports_event table
            $sportsType = $_POST["sports_type"];
            

            // Prepare and execute the INSERT query for the sports_event table
            $query = "INSERT INTO sports_event (type) VALUES ($1, $2, $3)";
            $stmt = pg_prepare($conn, "insert_sports_event", $query);
            $result = pg_execute($conn, "insert_sports_event", array($sportsType));
            break;

        default:
            // Handle an invalid or empty event selection
            echo "Invalid event selection.";
            break;
    }

    // Check if the insertion was successful and display a message
    if ($result) {
        echo "Event booking successful!";
    } else {
        echo "Error: Event booking failed.";
    }

    // Close the database connection when done
    pg_close($conn);
}
?>
