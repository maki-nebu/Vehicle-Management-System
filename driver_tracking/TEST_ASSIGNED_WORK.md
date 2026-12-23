# Test Assigned Work Data

## Step 1: Check Database Tables

Open browser and go to:
```
http://192.168.230.201:8000/api/mobile/debug/tables
```

This will show all tables in your database. Look for tables related to:
- trip requests
- assigned work
- journeys
- vehicle assignments

## Step 2: Check Which Driver IDs Have Assigned Work

Once you know the table name, you can query the assigned work endpoint:

```
http://192.168.230.201:8000/api/mobile/drivers/1/assigned-work
```

Replace `1` with an actual driver ID that has work assigned in the website.

## Step 3: Debug

If no data shows, it means:
1. Table name is different
2. Status values are different
3. Driver ID doesn't match

Send me the:
1. Table names list from Step 1
2. The actual query result from Step 2
3. Which driver has work assigned on the website

Then I can fix the API to show the correct data!
