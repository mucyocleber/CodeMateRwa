-- Sample contact message for testing email functionality
INSERT INTO contacts (
    name, 
    email, 
    phone, 
    subject, 
    message, 
    contact_type, 
    priority, 
    status, 
    created_at
) VALUES (
    'Mucyo Clebere',
    'mucyoclebere@gmail.com',
    '0791291980',
    'Test Email Integration',
    'This is a test message to verify that the email system is working correctly. Please reply to confirm email delivery.',
    'general',
    'medium',
    'new',
    NOW()
);