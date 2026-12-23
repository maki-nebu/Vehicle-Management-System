-- UPDATE DRIVER PROFILE PHOTO TO USE THE NEW IMAGE

-- For Makda Nebyu (or all drivers)
UPDATE drivers 
SET profile_photo = 'drivers/makda_profile.jpg'
WHERE name LIKE '%Makda%' OR email LIKE '%makda%';

-- Verify update
SELECT id, name, email, profile_photo FROM drivers WHERE profile_photo LIKE '%makda%';
