<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Project Created</title>
</head>
<body>
    <h2>New Project Created 🚀</h2>

    <p><strong>Name:</strong> {{ $project->name }}</p>
    <p><strong>Gross Area:</strong> {{ $project->gross_area }}</p>
    <p><strong>Net Area:</strong> {{ $project->net_area }}</p>
    <p><strong>Type:</strong> {{ $project->type }}</p>

    <p>
        Project was created at:
        {{ $project->created_at->format('d M Y, h:i A') }}
    </p>

    <hr>
    <p>— Capstone App</p>
</body>
</html>
