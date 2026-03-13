<?php
// Payment Screenshot Placeholder Generator
// This script creates placeholder images for payment screenshots

function createPaymentPlaceholder($filename, $reference, $status = 'PAID') {
    $width = 400;
    $height = 300;
    
    $svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="' . $width . '" height="' . $height . '" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" style="stop-color:#f8fafc;stop-opacity:1" />
      <stop offset="100%" style="stop-color:#e2e8f0;stop-opacity:1" />
    </linearGradient>
  </defs>
  <rect width="' . $width . '" height="' . $height . '" fill="url(#bg)" stroke="#cbd5e1" stroke-width="1"/>
  
  <!-- Header -->
  <rect x="0" y="0" width="' . $width . '" height="60" fill="#6366f1"/>
  <text x="200" y="35" text-anchor="middle" font-family="Arial, sans-serif" font-size="18" fill="white" font-weight="bold">Mobile Money Receipt</text>
  
  <!-- Content -->
  <text x="200" y="100" text-anchor="middle" font-family="Arial, sans-serif" font-size="16" fill="#374151">Payment Amount</text>
  <text x="200" y="125" text-anchor="middle" font-family="Arial, sans-serif" font-size="24" fill="#059669" font-weight="bold">30,000 FRW</text>
  
  <text x="200" y="160" text-anchor="middle" font-family="Arial, sans-serif" font-size="14" fill="#6b7280">Transaction Reference</text>
  <text x="200" y="180" text-anchor="middle" font-family="Arial, sans-serif" font-size="16" fill="#374151" font-weight="bold">' . $reference . '</text>
  
  <!-- Status -->
  <rect x="150" y="210" width="100" height="40" fill="' . ($status === 'PAID' ? '#10b981' : '#f59e0b') . '" rx="8"/>
  <text x="200" y="235" text-anchor="middle" font-family="Arial, sans-serif" font-size="14" fill="white" font-weight="bold">' . $status . '</text>
  
  <!-- Footer -->
  <text x="200" y="280" text-anchor="middle" font-family="Arial, sans-serif" font-size="12" fill="#9ca3af">CodeMateRwa Internship Program</text>
</svg>';
    
    file_put_contents($filename, $svg);
    return $filename;
}

// Create placeholder images
createPaymentPlaceholder('payment_proof_001.svg', 'MM240115001', 'PAID');
createPaymentPlaceholder('payment_proof_002.svg', 'MM240116002', 'PENDING');

echo "Payment placeholder images created successfully!\n";
?>