Here is a simple introduction to the project you just built. This project is a simple, self-contained web chat application. It allows users to create real accounts, log in, send messages, and customize their chat experience. It is designed to be lightweight and easy to run on almost any web server that supports PHP.
⚙️ How It Works (Technology)
The project is built in two main parts:
🔹 The Frontend (Client-Side)
This is everything you see and interact with in your browser:
HTML: Provides the structure for the login page, chat room, and settings page.
Tailwind CSS: Used for all the styling (colors, layout, buttons).
JavaScript: This is the "brain" of the frontend. It handles clicking buttons, sending messages to the server, and automatically checking for new messages every 2 seconds.
🔹 The Backend (Server-Side)
This is the "engine" that runs on the server (using XAMPP). It is invisible to the user:
PHP: This is the backend language. It receives requests from your JavaScript (like "log me in" or "send this message").
JSON Files: Instead of a complex database, this project uses two simple text files (users.json and messages.json) to store all user accounts and chat messages.
🌟 Key Features
User Account System: Users can create a real account ("Create Profile") or log in with an existing one.
Secure Passwords: Passwords are hashed (encrypted) before being stored in users.json, so no one can see the real password.
Persistent Login: The app uses PHP Sessions to keep you logged in. If you leave the page and come back (or press the "Back" button), it remembers who you are and keeps you in the chat.
🔧 Profile Customization
Profile Picture: Users can upload their own profile picture from the settings page.
Chat Wallpaper: Users can change the chat room background from a list of presets.
💬 Real-Time Chat
The app uses polling, where the JavaScript asks the server (getMessages.php) every 2 seconds if there are any new messages.
🧹 Chat Management
Users can clear the entire chat history for everyone from the settings menu.
🚀 How to Run It
This is not a Node.js project. It must be run on a PHP server like XAMPP or WAMP. You just need to place all the files inside the htdocs folder and start the Apache server.
⚠️ Limitations
No Real Video/Audio Calls: As we discussed, the video and audio call buttons are just demos. A real-time video call requires a different kind of server (like Node.js with WebRTC), which cannot be built with this PHP polling system.



