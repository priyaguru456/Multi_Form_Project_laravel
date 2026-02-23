<!DOCTYPE html>
<html>
<head>
    <title>Step 4 - Final Details</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
        }

        .container {
            width: 460px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 12px 28px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            color: #444;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: 0.3s;
            font-size: 14px;
        }

        input:focus, select:focus {
            border-color: #4facfe;
            outline: none;
            box-shadow: 0 0 6px rgba(79,172,254,0.5);
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #4facfe, #00c6ff);
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.2);
        }

        .checkbox {
            width: auto;
            margin-right: 6px;
        }
    </style>

</head>
<body>

<div class="container">

<h2>Step 4 - Final Details</h2>

<form method="post" action="/submit" enctype="multipart/form-data">
    @csrf

    <label>Key Skills</label>
    <input type="text" name="skills" placeholder="e.g. Java, PHP, HTML">

    <label>Languages Known</label>
    <input type="text" name="languages">

    <label>Upload Resume</label>
    <input type="file" name="resume">

    <label>Portfolio / LinkedIn URL</label>
    <input type="text" name="portfolio">

    <label>Preferred Job Location</label>
    <input type="text" name="location">

    <label>
        <input type="checkbox" name="agree" class="checkbox" required>
        I confirm that the above information is true.
    </label>

    <button type="submit">Submit Application</button>

</form>

</div>

</body>
</html>