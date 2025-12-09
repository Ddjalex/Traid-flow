<?php
function getResendCredentials() {
    $hostname = getenv('REPLIT_CONNECTORS_HOSTNAME');
    $replIdentity = getenv('REPL_IDENTITY');
    $webReplRenewal = getenv('WEB_REPL_RENEWAL');
    
    if ($replIdentity) {
        $xReplitToken = 'repl ' . $replIdentity;
    } elseif ($webReplRenewal) {
        $xReplitToken = 'depl ' . $webReplRenewal;
    } else {
        error_log("No Replit token found for connector authentication");
        return null;
    }
    
    if (!$hostname) {
        error_log("REPLIT_CONNECTORS_HOSTNAME not set");
        return null;
    }
    
    $url = 'https://' . $hostname . '/api/v2/connection?include_secrets=true&connector_names=resend';
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json',
        'X-Replit-Token: ' . $xReplitToken
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        error_log("Failed to get Resend credentials: HTTP " . $httpCode);
        return null;
    }
    
    $data = json_decode($response, true);
    
    if (!isset($data['items'][0]['settings']['api_key'])) {
        error_log("Resend API key not found in connector response");
        return null;
    }
    
    return [
        'api_key' => $data['items'][0]['settings']['api_key'],
        'from_email' => $data['items'][0]['settings']['from_email'] ?? 'onboarding@resend.dev'
    ];
}

function sendVerificationEmail($email, $name, $code) {
    $credentials = getResendCredentials();
    
    if (!$credentials) {
        error_log("Resend credentials not available");
        return false;
    }
    
    $resendApiKey = $credentials['api_key'];
    $fromEmail = $credentials['from_email'];
    
    $subject = "Verify Your Email - Trade Flow Globalex";
    
    $htmlContent = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: 'Segoe UI', Arial, sans-serif; background: #0f1419; color: #e5e7eb; margin: 0; padding: 0; }
            .container { max-width: 600px; margin: 0 auto; padding: 40px 20px; }
            .card { background: linear-gradient(135deg, #1a2332 0%, #2d3a4f 100%); border-radius: 20px; padding: 40px; border: 1px solid rgba(255,255,255,0.1); }
            .logo { text-align: center; margin-bottom: 30px; }
            .logo-icon { display: inline-block; background: linear-gradient(135deg, #4f7df3 0%, #8b5cf6 100%); color: white; width: 50px; height: 50px; border-radius: 12px; line-height: 50px; font-weight: bold; font-size: 18px; }
            .logo-text { font-size: 24px; font-weight: bold; color: white; margin-left: 10px; vertical-align: middle; }
            h1 { color: white; font-size: 28px; margin-bottom: 15px; text-align: center; }
            p { color: #9ca3af; line-height: 1.8; font-size: 16px; }
            .code-box { background: #0f1419; border-radius: 16px; padding: 30px; text-align: center; margin: 30px 0; border: 2px dashed #4f7df3; }
            .code { font-size: 42px; font-weight: bold; letter-spacing: 12px; background: linear-gradient(135deg, #4f7df3 0%, #8b5cf6 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
            .expires { color: #6b7280; font-size: 14px; margin-top: 15px; }
            .footer { text-align: center; margin-top: 30px; padding-top: 30px; border-top: 1px solid rgba(255,255,255,0.1); }
            .footer p { font-size: 13px; color: #6b7280; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='card'>
                <div class='logo'>
                    <span class='logo-icon'>TF</span>
                    <span class='logo-text'>Trade Flow Globalex</span>
                </div>
                <h1>Verify Your Email</h1>
                <p>Hello {$name},</p>
                <p>Welcome to Trade Flow Globalex! To complete your registration and access our trading platform, please use the verification code below:</p>
                <div class='code-box'>
                    <div class='code'>{$code}</div>
                    <p class='expires'>This code expires in 15 minutes</p>
                </div>
                <p>If you didn't create an account with us, you can safely ignore this email.</p>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " Trade Flow Globalex. All rights reserved.</p>
                    <p>This is an automated message. Please do not reply.</p>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $data = [
        'from' => 'Trade Flow Globalex <' . $fromEmail . '>',
        'to' => [$email],
        'subject' => $subject,
        'html' => $htmlContent
    ];
    
    $ch = curl_init('https://api.resend.com/emails');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $resendApiKey,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode >= 200 && $httpCode < 300) {
        return true;
    }
    
    error_log("Email sending failed: " . $response);
    return false;
}
