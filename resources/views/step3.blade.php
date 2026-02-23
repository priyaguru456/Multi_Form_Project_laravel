<!DOCTYPE html>
<html>
<head>
    <title>Step 3 - Work Experience</title>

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

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: 0.3s;
            font-size: 14px;
        }

        input:focus, textarea:focus, select:focus {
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

<h2>Step 3 - Work Experience</h2>

<form method="post" action="/step3">
    @csrf

    <label>Job Title / Position</label>
    <input type="text" name="position" placeholder="e.g. Software Developer">

    <label>Company Name</label>
    <input type="text" name="company">

    <label>Company Location</label>
    <input type="text" name="location">

    <label>Start Date</label>
    <input type="date" name="start_date">

    <label>End Date</label>
    <input type="date" name="end_date">

    <label>Currently Working?</label>
    <select name="current">
        <option value="">Select</option>
        <option>Yes</option>
        <option>No</option>
    </select>

    <label>Total Experience (Years)</label>
    <input type="text" name="experience" placeholder="e.g. 2 years">

    <label>Last Salary (Optional)</label>
    <input type="text" name="salary">

    <label>Job Description</label>
    <textarea name="description" rows="3" placeholder="Describe your work..."></textarea>

    <button type="submit">Next →</button>

</form>

</div>

</body>
</html>