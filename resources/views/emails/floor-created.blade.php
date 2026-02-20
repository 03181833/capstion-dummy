<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Floor Created</title>
</head>
<body>

<h2>New Floor Created</h2>

<p><strong>Floor Name:</strong> {{ $floor->name }}</p>
<p><strong>Project:</strong> {{ $floor->project->name ?? 'N/A' }}</p>
<p><strong>Status:</strong> {{ ucfirst($floor->status) }}</p>
<p><strong>Type:</strong> {{ $floor->type }}</p>
<p><strong>Gross Area:</strong> {{ $floor->gross_area }}</p>
<p><strong>Net Area:</strong> {{ $floor->net_area }}</p>

</body>
</html>
