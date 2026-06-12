<div style="font-family: Arial, sans-serif; color: #333; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; background-color: #f9f9f9;">
    <div style="text-align: center; margin-bottom: 30px;">
        <img src="{{ asset('frontend/assets/images/home/vdipl-logo.webp') }}" alt="VDIPL Logo" title="VDIPL Logo" style="width: 130px; height: auto;">
    </div>
    

    <h2 style="text-align: center; color: #2c3e50; text-decoration: underline;">
        Enquiry Details
    </h2>
    <br>

    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <tr>
            <td style="padding: 8px 0;"><strong>Name:</strong></td>
            <td>{{ $name }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0;"><strong>Email:</strong></td>
            <td>{{ $email }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0;"><strong>Phone:</strong></td>
            <td>{{ $phone }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; vertical-align: top;"><strong>Message:</strong></td>
            <td style="white-space: pre-wrap;">{{ e($user_message) }}</td>
        </tr>
        @if(!empty($service_name))
        <tr>
            <td style="padding: 8px 0;"><strong>Service Name:</strong></td>
            <td>{{ $service_name }}</td>
        </tr>
        @endif
    </table>
    <hr>

    <div style="margin-top: 30px; text-align: center; color: #555;">
        <p style="font-size:16px; color:#555; line-height:18px; margin:0;">
            &copy; {{ date('Y') }} VDIPL - Vaibhav Deshmukh Infra Projects Pvt. Ltd.
        </p>
    </div>
</div>
