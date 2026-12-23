-- FIX THE PROFILE PHOTO FILENAMES TO MATCH ACTUAL FILES

-- Check current incorrect filename
SELECT id, name, profile_photo FROM drivers WHERE profile_photo LIKE '%1vDp0%';

-- UPDATE to the correct filename that actually exists
UPDATE drivers 
SET profile_photo = 'drivers/lvDp0eZpdPJ5cZCto2X2L0aADy7cLCv0rM5PVLcH.jpg'
WHERE profile_photo LIKE '%1vDp0%';

-- Verify the update
SELECT id, name, profile_photo FROM drivers WHERE profile_photo LIKE '%lvDp0%';
