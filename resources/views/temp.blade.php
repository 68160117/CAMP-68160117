<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        header {
            background-color: #2d313c;
            color: white;
            padding: 16px 32px;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
        }

        nav {
            display: flex;
            gap: 24px;
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        main {
            padding: 32px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 24px;
        }
    </style>
</head>

<body>

    <header>
        <h1>My Profile</h1>
    </header>

    <main>

        <div class="profile">
            <img src="PenICON.jpg" alt="penguin" width="300">

            <!-- Profile Information -->
            <div>
                <h1>HELLO, My name is Kullapath Niramonpanich.</h1>
                <p>Burapha University Student</p>
                <p>รหัสนิสิต 68160117</p>
            </div>
        </div>

        <hr>

        <h2>About Me</h2>
        <p>I'm a lazy girl that enjoys playing Minecraft.</p>
        <p>My Favorite Minecraft Youtuber</p>
        <ul>
            <li><a href="https://www.youtube.com/@wemmbumc">Wemmbu</a></li>
            <li><a href="https://www.youtube.com/@saparata">Saparata</a></li>
            <li><a href="https://www.youtube.com/@Wifies">Wifies</a></li>
        </ul>

        <hr>

        <!-- Test -->
        <fogus>test tag</fogus>
        <br>
        <br/>
        <input type="text" placeholder="Who is GAY">

        <br>
        <br/>

        <table border="1">
            <thead>
                <tr>
                    <td>#</td>
                    <td>name</td>
                    <td>tool</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td rowspan="2">1.</td>
                    <td>name</td>
                    <td>tool</td>
                </tr>
                <tr>
                    <td>name</td>
                    <td>tool</td>
                </tr>
            </tbody>
    </main>
</body>
</html>
