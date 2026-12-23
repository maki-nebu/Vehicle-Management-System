-- CHECK MAKDA'S CURRENT DATABASE RECORD
SELECT 
    id,
    name,
    email,
    phone,
    company_name,
    profile_photo,
    available
FROM drivers 
WHERE name LIKE '%Makda%' OR email LIKE '%makda%'
LIMIT 1;

-- SHOW ALL DRIVERS WITH ANY PROFILE PHOTO
SELECT id, name, email, profile_photo FROM drivers WHERE profile_photo IS NOT NULL LIMIT 10;
