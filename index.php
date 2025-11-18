<!DOCTYPE html>
<html>
<head>
  <title>Events Booking System</title>
  <style>
   .form-container {
      max-width: 400px;
      margin: 0 auto;
      padding: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .form-heading {
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 20px;
    }
    .form-label {
      display: block;
      font-weight: bold;
      margin-bottom: 5px;
    }
    .form-input {
      width: 100%;
      padding: 5px;
      font-size: 16px;
      border-radius: 3px;
      border: 1px solid #ccc;
      margin-bottom: 5px;
    }
    .form-submit {
      padding: 10px 20px;
      font-size: 18px;
      background-color: #4CAF50;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .form-submit:hover {
      background-color: #45a049;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Events Booking System</h1>

    <!-- User Registration Form -->
    <div class="form-container">
    <h2>User Registration</h2>
    <form action="register.php" method="POST">
      <!-- User registration form fields (username, email, password) -->
      <label class="form-label" for="username">Username:</label>
      <input class="form-input" type="text" id="username" name="username" required>
      
      <label class="form-label" for="email">Email:</label>
      <input class="form-input" type="email" id="email" name="email" required>
      
      <label class="form-label" for="password">Password:</label>
      <input class="form-input" type="password" id="password" name="password" required>
      
      <button class="form-submit" type="submit">Register</button>
    </form>
    </div>
    <!-- Event Selection Form -->
    <h2>Select an Event</h2>
    <form action="events_handler.php" method="POST">
      <label for="event">Choose an event:</label>
      <select id="event" name="event" required>
        <option value="">Select an event</option>
        <option value="conference">Conference</option>
        <option value="exhibition">Exhibition</option>
        <option value="music">Music Event</option>
        <option value="sports">Sports Event</option>
      </select>

      <!-- common event fields -->
      <label for="event_name">Event Name:</label>
        <input type="text" id="event_name" name="event_name" required>

        <label for="event_date">Event Date:</label>
        <input type="date" id="event_date" name="event_date" required> 

        <label for="event_location">Event Location:</label>
        <input type="text" id="event_location" name="event_location" required>

        <label for="event_capacity">Event Capacity:</label>
        <input type="int" id="event_capacity" name="event_capacity" required>

        <label for="event_type">Event Type:</label>
        <input type="text" id="event_type" name="event_type" required>

      <!-- Additional fields for conference event -->
      <div id="conference_fields" style="display: none;">
        <label for="conference_topic">Conference Topic:</label>
        <input type="text" id="conference_topic" name="conference_topic">

        <label for="conference_location">Conference Location:</label>
        <input type="text" id="conference_location" name="conference_location">
      </div>

      <!-- Additional fields for exhibition event -->
      <div id="exhibition_fields" style="display: none;">
        <label for="exhibit_type">Exhibit Type:</label>
        <input type="text" id="exhibit_type" name="exhibit_type">

        <label for="event_location">Exhibit Location:</label>
        <input type="text" id="event_location" name="event_location">
      </div>

      <!-- Additional fields for music event -->
      <div id="music_fields" style="display: none;">
        <label for="music_genre">Music Genre:</label>
        <input type="text" id="music_genre" name="music_genre">

        <label for="event_location">Music_location:</label>
        <input type="text" id="event_location" name="event_location">
      </div>

      <!-- Additional fields for sports event -->
      <div id="sports_fields" style="display: none;">
        <label for="sports_type">Sports Type:</label>
        <input type="text" id="sports_type" name="sports_type">

        <label for="event_location">Sport Location:</label>
        <input type="text" id="event_location" name="event_location">
      </div>

      <input type="submit" value="Book Event">
    </form>
  </div>

  <script>
    // Show/hide additional fields based on the selected event type
    document.getElementById('event').addEventListener('change', function () {
      var eventType = this.value;
      var conferenceFields = document.getElementById('conference_fields');
      var exhibitionFields = document.getElementById('exhibition_fields');
      var musicFields = document.getElementById('music_fields');
      var sportsFields = document.getElementById('sports_fields');

      // Hide all additional fields first
      conferenceFields.style.display = 'none';
      exhibitionFields.style.display = 'none';
      musicFields.style.display = 'none';
      sportsFields.style.display = 'none';

      // Show the additional fields corresponding to the selected event type
      switch (eventType) {
        case 'conference':
          conferenceFields.style.display = 'block';
          break;
        case 'exhibition':
          exhibitionFields.style.display = 'block';
          break;
        case 'music':
          musicFields.style.display = 'block';
          break;
        case 'sports':
          sportsFields.style.display = 'block';
          break;
        default:
          // Hide all fields if no event type is selected
          break;
      }
    });
  </script>
</body>
</html>

