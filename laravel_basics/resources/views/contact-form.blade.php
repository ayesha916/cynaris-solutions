<!DOCTYPE html>
<html>
<head>
    <title>Contact Form</title>
</head>
<body>
    <h1>Contact Us</h1>

    <form action="/contact" method="POST">
        @csrf

        <label>Enter your name:</label>
        <input type="text" name="name" required>

        <button type="submit">Submit</button>
    </form>
</body>
</html>