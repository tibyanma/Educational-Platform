<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - Ahfad University For Women</title>
    <link rel="stylesheet" href="../style.css"> 
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 0;
        }
        header {
            background: url('images/OIP (7).jfif') no-repeat center center/cover;
            color: #1690A7;
            padding: 130px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            font-size: 2.5em;
        }
        main {
            padding: 20px;
            max-width: 1200px;
            margin: auto;
        }
        section {
            background: white;
            margin-bottom: 20px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        section img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin-top: 15px;
        }
        section h2 {
            color: #1690A7;
        }
        footer {
            text-align: center;
            padding: 10px;
            background-color: #1690A7;
            color: white;
        }
        form label {
            display: block;
            margin: 10px 0 5px;
        }
        form input, form textarea, form button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        form button {
            background-color: #1690A7;
            color: white;
            border: none;
            cursor: pointer;
        }
        form button:hover {
            background-color: #106d89;
        }
        .contact-info p {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 5px 0;
        }
        .contact-info img {
            width: 20px;
        }
        .back-to-main {
            text-align: center;
            margin-top: 20px;
        }
        .back-to-main img {
            width: 50px;
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        .back-to-main img:hover {
            transform: scale(1.1); 
        }
    </style>
</head>
<body>
    <header>
    </header>
    <main>
        <section>
        <h1>About Us :- </h1>
            <h2>Our Mission</h2>
            <p>Ahfad University for Women (AUW) is dedicated to providing quality education for women to enhance their roles in national and rural development and to promote equity within Sudanese society and empowering women through education and innovation for a better future,  This mission is achieved through a blend of academic programs, professional training, research, and community outreach activities.  </p>
            <img src="images/mission.jpeg" alt="Mission Image" loading="lazy">
        </section>
        <section>
            <h2>History</h2>
            <p>Ahfad University for Women (AUW), located in Omdurman, Sudan, has a rich history rooted in the advancement of women’s education. The institution’s origins trace back to 1907 when Sheikh Babiker Badri, a pioneering social activist, established the first secular school for girls in Rufa’a, challenging prevailing norms that limited educational opportunities for females.</p>
            <img src="images/history.jpeg" alt="Historic Image" loading="lazy">
        </section>
        <section>
            <h2>Achievements</h2>
            <p>Ranked among the top institutions for women's education, the university has produced thousands of graduates who are leading change worldwide.</p>
            <img src="images/achievements.jpeg" alt="Achievements Image" loading="lazy">
        </section>
        <section>
            <h2>Contact Us</h2>
            <div class="contact-info">
                <p><img src="images/phone.jpg" alt="Phone Icon"> <strong>Phone:</strong> +123-456-789</p>
                <p><img src="images/email.jpg" alt="Email Icon"> <strong>Email:</strong> <a href="mailto:contact@ahfaduniversity.edu">contact@ahfaduniversity.edu</a></p>
                <p><img src="images/facebook-icon.png" alt="Facebook Icon"> <strong>Facebook:</strong> <a href="https://facebook.com/ahfaduniversity" target="_blank">Ahfad University Official</a></p>
                <p><img src="images/address.jpg" alt="Address Icon"> <strong>Address:</strong> Ahfad University, Omdurman, Sudan</p>
            </div>
        </section>
        <section>
            <h2>Send Us a Message</h2>
            <form action="contact_process.php" method="post">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                <label for="message">Message:</label>
                <textarea id="message" name="message" required></textarea>
                <button type="submit">Send Message</button>
            </form>
        </section>
        <div class="back-to-main">
            <a href="index.php">
                <img src="images/arrow.jpg" alt="Back to Main Page">
            </a>
        </div>
    </main>
    <footer>
        <p>&copy; 2025 Ahfad University For Women</p>
    </footer>
</body>
</html>
