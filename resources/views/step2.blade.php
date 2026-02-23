<!DOCTYPE html>
<html>
<head>
    <title>Step 2 - Education Details</title>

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
    </style>

</head>
<body>

<div class="container">

<h2>Step 2 - Education Details</h2>

<form method="post" action="/step2">
    @csrf

    <label>Highest Qualification</label>
    <select name="qualification">
        <option value="">Select</option>
        <option>10th</option>
        <option>12th</option>
        <option>Diploma</option>
        <option>Graduate</option>
        <option>Post Graduate</option>
    </select>

    <label>Course / Stream</label>
    <input type="text" name="course" placeholder="e.g. BCA, B.Tech, BA">

    <label>College / University</label>
    <input type="text" name="college">

    <label>Passing Year</label>
    <input type="number" name="year" placeholder="e.g. 2024">

    <label>Percentage / CGPA</label>
    <input type="text" name="marks" placeholder="e.g. 8.2 CGPA or 75%">

    <label>10th School Name</label>
    <input type="text" name="school10">

    <label>10th Percentage</label>
    <input type="text" name="marks10">

    <label>12th School Name</label>
    <input type="text" name="school12">

    <label>12th Percentage</label>
    <input type="text" name="marks12">

    <button type="submit">Next →</button>

</form>

</div>

</body>
</html>