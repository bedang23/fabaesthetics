<!DOCTYPE html>
<html>
<head>
    <title>New Enquiry</title>
</head>
<body>
    <p><strong>Name:</strong> {{ $formData['name'] }}</p>
    <p><strong>Email:</strong> {{ $formData['email'] }}</p>
    <p><strong>Phone:</strong> {{ $formData['phone'] }}</p>
    @if(!empty($formData['treatment']))<p><strong>Treatment:</strong> {{ $formData['treatment'] }}</p>@endif
    <p><strong>Message:</strong> {{ $formData['message'] }}</p>
    @if(!empty($formData['utm_campaign']) || !empty($formData['utm_source']))
    <p><strong>Campaign:</strong> {{ $formData['utm_source'] ?? '' }} / {{ $formData['utm_medium'] ?? '' }} / {{ $formData['utm_campaign'] ?? '' }}</p>
    @endif
    @if(!empty($formData['page_url']))<p><strong>Page:</strong> {{ $formData['page_url'] }}</p>@endif
</body>
</html>
