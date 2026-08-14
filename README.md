QuizKrig is a competitive quiz web application built with PHP, MySQL, JavaScript, HTML, and CSS. The site lets users create an account, log in, answer a daily true/false quiz, collect points, and compare scores with friends through group leaderboards.

The project was built as a full-stack web programming assignment and focuses on practical backend logic, session-based authentication, database interaction, and dynamic frontend behavior.

The project opened doors in:
- Building a complete PHP web application with multiple pages and shared includes.
- Handling user registration, login, logout, and protected routes with PHP sessions.
- Storing and reading application data with MySQL through PDO.
- Hashing passwords before saving users and verifying passwords during login.
- Creating group-based competition with invite codes and ranked leaderboards.
- Fetching quiz questions from an external API using JavaScript.
- Saving daily quiz data in a JSON file so all users receive the same question set for the day.
- Updating user scores and preventing repeated completed quiz attempts on the same day.

Features:

**Account system**  
Users can register, log in, and access protected pages after authentication. Passwords are hashed before storage.

**Daily quiz**  
The quiz presents 10 true/false questions. The frontend checks answers, tracks the score, and sends the result to the backend when the quiz is completed.

**Score tracking**  
Each completed quiz adds points to the user's total score and stores the date the quiz was played.

**Groups and leaderboard**  
Users can create a group or join one with a group code. Group members are displayed in a leaderboard ordered by score.

## Tech Stack

- PHP
- MySQL
- PDO
- JavaScript
- HTML
- CSS
- Open Trivia Database API

This project has been hosted in a school server.
