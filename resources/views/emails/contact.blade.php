<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .card { background: #fff; padding: 30px; border-radius: 8px; max-width: 600px; margin: auto; }
        h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        td:first-child { font-weight: bold; color: #555; width: 40%; }
    </style>
</head>
<body>
    <div class="card">
        <h2>📋 New Lead Submission</h2>
        <p>You have received a new lead from the Wellen contact form.</p>

        <table>
            <tr>
                <td>Name</td>
                <td>{{ $data['name'] }}</td>
            </tr>
            <tr>
                <td>Company</td>
                <td>{{ $data['company'] }}</td>
            </tr>
            <tr>
                <td>Locations</td>
                <td>{{ $data['locations'] ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>Region</td>
                <td>{{ $data['region'] ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>Technologies</td>
                <td>{{ $data['technologies'] ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>Services</td>
                <td>{{ $data['services'] ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>Preferred Contact Time</td>
                <td>{{ $data['contact_time'] ?? 'N/A' }}</td>
            </tr>
        </table>

        <p style="margin-top: 20px; color: #999; font-size: 12px;">
            This email was sent automatically from the Wellen website.
        </p>
    </div>
</body>
</html>