<!DOCTYPE html>
<html>
<head>
    <title>Step 1 - Personal Details</title>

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

<h2>Step 1 - Personal Details</h2>

<form method="post" action="/step1">
    @csrf

    <label>Full Name</label>
    <input type="text" name="name" placeholder="Enter your full name">

    <label>Email</label>
    <input type="email" name="email" placeholder="Enter your email">

    <label>Phone</label>
    <input type="text" name="phone" placeholder="Enter phone number">

    <label>Father / Mother Name</label>
    <input type="text" name="parent_name" placeholder="Enter parent name">

    <label>Date of Birth</label>
    <input type="date" name="dob">

    <label>Gender</label>
    <select name="gender">
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
    </select>

    <label>Address</label>
    <textarea name="address" rows="3" placeholder="Enter your address"></textarea>

    <label>City</label>
    <input type="text" name="city">

    <label>State</label>
    <input type="text" name="state">

    <label>Pincode</label>
    <input type="text" name="pincode">

    <button type="submit">Next →</button>

</form>

</div>

</body>
</html>