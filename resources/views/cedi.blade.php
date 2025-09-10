<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Cedi App</title>
  @vite(['resources/sass/malvar.scss', 'resources/js/malvar.js'])
</head>
<body>
  <nav class="navbar">
    <a href="#home" class="nav-link active">Home</a>
    <a href="#about" class="nav-link">About Us</a>
    <a href="#contact" class="nav-link">Contact Us</a>
  </nav>

  <div id="home" class="page active">
    <h1>Welcome to Home 🎉</h1>
    <p>This is the homepage of your Cedi App.</p>
  </div>

  <div id="about" class="page">
    <h1>About Us</h1>
    <p>We are building a Laravel app with JavaScript and some cool effects ✨</p>
  </div>

  <div id="contact" class="page">
    <h1>Contact Us</h1>
    <p>Email us at <a href="mailto:test@example.com">test@example.com</a></p>
  </div>
</body>
</html>
