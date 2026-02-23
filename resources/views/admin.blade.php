<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel — Job Applications</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #141E30, #243B55);
        }

        .container {
            width: 90%;
            margin: 40px auto;
        }

        h1 {
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 12px;
            box-shadow: 0 12px 28px rgba(0,0,0,0.3);
        }

        .section-title {
            background: #4facfe;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            margin-top: 15px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .item {
            background: #f4f8ff;
            padding: 10px;
            border-radius: 6px;
            font-size: 14px;
        }

        .item b {
            display: block;
            color: #1a3c6e;
        }

        .description {
            background: #eef5ff;
            padding: 10px;
            border-radius: 6px;
        }

        .no-data {
            color: white;
            text-align: center;
            font-size: 20px;
        }
    </style>
</head>
<body>

<div class="container">

<h1>All Job Applications</h1>

@if($data->count() > 0)

@foreach($data as $d)

<div class="card">

    <h2>Applicant ID: {{ $d->id }}</h2>

    <!-- PERSONAL -->

    <div class="section-title">Personal Details</div>

    <div class="grid">
        <div class="item"><b>Name</b>{{ $d->name }}</div>
        <div class="item"><b>Email</b>{{ $d->email }}</div>
        <div class="item"><b>Phone</b>{{ $d->phone }}</div>
        <div class="item"><b>Parent Name</b>{{ $d->parent_name }}</div>
        <div class="item"><b>DOB</b>{{ $d->dob }}</div>
        <div class="item"><b>Gender</b>{{ $d->gender }}</div>
        <div class="item"><b>City</b>{{ $d->city }}</div>
        <div class="item"><b>State</b>{{ $d->state }}</div>
        <div class="item"><b>Pincode</b>{{ $d->pincode }}</div>
    </div>

    <div class="description">
        <b>Address:</b> {{ $d->address }}
    </div>

    <!-- EDUCATION -->

    <div class="section-title">Education</div>

    <div class="grid">
        <div class="item"><b>Qualification</b>{{ $d->qualification }}</div>
        <div class="item"><b>Course</b>{{ $d->course }}</div>
        <div class="item"><b>College</b>{{ $d->college }}</div>
        <div class="item"><b>Year</b>{{ $d->year }}</div>
        <div class="item"><b>Marks</b>{{ $d->marks }}</div>
        <div class="item"><b>10th School</b>{{ $d->school10 }}</div>
        <div class="item"><b>10th Marks</b>{{ $d->marks10 }}</div>
        <div class="item"><b>12th School</b>{{ $d->school12 }}</div>
        <div class="item"><b>12th Marks</b>{{ $d->marks12 }}</div>
    </div>

    <!-- EXPERIENCE -->

    <div class="section-title">Experience</div>

    <div class="grid">
        <div class="item"><b>Position</b>{{ $d->position }}</div>
        <div class="item"><b>Company</b>{{ $d->company }}</div>
        <div class="item"><b>Location</b>{{ $d->location }}</div>
        <div class="item"><b>Salary</b>{{ $d->salary }}</div>
        <div class="item"><b>Start Date</b>{{ $d->start_date }}</div>
        <div class="item"><b>End Date</b>{{ $d->end_date }}</div>
        <div class="item"><b>Experience</b>{{ $d->experience }}</div>
    </div>

    <div class="description">
        <b>Description:</b> {{ $d->description }}
    </div>

    <!-- FINAL -->

    <div class="section-title">Final Details</div>

    <div class="grid">
        <div class="item"><b>Skills</b>{{ $d->skills }}</div>
        <div class="item"><b>Languages</b>{{ $d->languages }}</div>
        <div class="item"><b>Portfolio</b>{{ $d->portfolio }}</div>
        <div class="item"><b>Preferred Location</b>{{ $d->preferred_location }}</div>
    </div>

</div>

@endforeach

@else

<div class="no-data">
    No Applications Found ❌
</div>

@endif

</div>

</body>
</html>