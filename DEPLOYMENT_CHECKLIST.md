# 🚀 Dispatch OTP System - Deployment Checklist

## ✅ Step 1: Run Database Migrations

Execute the following command to create new tables and add columns:

```bash
php artisan migrate
```

Expected output:
```
Running migrations.
2026_06_05_100000_add_otp_and_logging_fields_to_dispatches_table .... DONE
2026_06_05_100100_create_dispatch_logs_table ........................ DONE
```

## ✅ Step 2: Clear Caches (Optional but Recommended)

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

## ✅ Step 3: Test API Endpoints

### Generate OTP Endpoint
```bash
curl -X POST http://localhost/api/dispatch/generate-otp \
  -H "Content-Type: application/json" \
  -d '{"user_id": 1}'
```

Expected response:
```json
{
  "success": true,
  "message": "OTP generated successfully",
  "data": {
    "otp": "123456",
    "expires_at": "2026-06-05 10:30:00"
  }
}
```

### Verify OTP Endpoint
```bash
curl -X POST http://localhost/api/dispatch/verify-otp \
  -H "Content-Type: application/json" \
  -d '{"user_id": 1, "otp": "123456"}'
```

## ✅ Step 4: Test in Filament Panel

1. **Login to Pharmacist Panel**
   - Navigate to: `http://localhost/pharmacist`
   - Login with pharmacist credentials

2. **View Dispatches List**
   - Go to: Dispatches menu
   - Verify new columns appear:
     - Medicine name
     - Patient name
     - Status badge
     - Dispatched By
     - Pharmacy name

3. **Create New Dispatch**
   - Click "Create Dispatch"
   - Fill form:
     - Select Dose (should show medicine name and dosage)
     - Select Patient
     - Enter Quantity
     - Select Date/Time
     - **Enter OTP** (generate one first via API)
     - Add Notes (optional)
   - Submit

4. **Verify OTP Validation**
   - Try with **invalid OTP** → Should show error
   - Try with **valid OTP** → Should create dispatch

5. **View Dispatch Details**
   - Click "View" icon on any dispatch
   - Verify all information displays correctly
   - Check "Logs" tab at bottom
   - Verify log entries appear

6. **Check Logs Tab**
   - In view/edit page
   - Scroll to "Logs" section
   - Verify logs show:
     - Action type (created, otp_verified, etc.)
     - Performed By (user name)
     - Description
     - Metadata
     - Timestamp

## ✅ Step 5: Verify Database Records

### Check dispatches table:
```sql
SELECT id, user_id, dose_id, quantity, otp, otp_verified_at, 
       dispatched_by, pharmacy_id, status, notes
FROM dispatches
ORDER BY created_at DESC
LIMIT 5;
```

### Check dispatch_logs table:
```sql
SELECT id, dispatch_id, performed_by, action, description, created_at
FROM dispatch_logs
ORDER BY created_at DESC
LIMIT 10;
```

## ✅ Step 6: Test Complete Workflow

### Scenario: Patient John requests medicine

1. **Generate OTP for Patient (API)**
   ```bash
   curl -X POST http://localhost/api/dispatch/generate-otp \
     -H "Content-Type: application/json" \
     -d '{"user_id": 1}'
   ```
   Response: `{"otp": "456789", ...}`

2. **Check database - User table should have OTP:**
   ```sql
   SELECT id, name, otp, otp_expires_at FROM users WHERE id = 1;
   ```

3. **Create Dispatch in Filament (as Pharmacist)**
   - Login to pharmacist panel
   - Create new dispatch
   - Enter OTP: `456789`
   - Submit

4. **Verify Dispatch Created:**
   ```sql
   SELECT * FROM dispatches WHERE user_id = 1 ORDER BY created_at DESC LIMIT 1;
   ```
   Should show:
   - `status = 'verified'`
   - `otp_verified_at` has timestamp
   - `dispatched_by` has pharmacist user ID
   - `pharmacy_id` is set

5. **Verify Logs Created:**
   ```sql
   SELECT * FROM dispatch_logs WHERE dispatch_id = [LAST_INSERT_ID] ORDER BY created_at;
   ```
   Should show logs for:
   - `created`
   - `otp_verified`

6. **Verify User's OTP Cleared:**
   ```sql
   SELECT otp, otp_expires_at FROM users WHERE id = 1;
   ```
   Should be NULL (OTP cleared after use)

## 🧪 Test Cases

### Test Case 1: Valid OTP
- ✅ Generate OTP
- ✅ Use OTP within 10 minutes
- ✅ Dispatch created with status 'verified'
- ✅ Logs created
- ✅ User's OTP cleared

### Test Case 2: Invalid OTP
- ✅ Generate OTP
- ✅ Enter wrong OTP
- ❌ Dispatch NOT created
- ✅ Error notification shown
- ✅ Failed attempt logged

### Test Case 3: Expired OTP
- ✅ Generate OTP
- ⏰ Wait 11 minutes
- ✅ Try to use OTP
- ❌ Dispatch NOT created
- ✅ Error: "Invalid or expired OTP"

### Test Case 4: OTP Already Used
- ✅ Generate OTP
- ✅ Create dispatch successfully
- ✅ Try to use same OTP again
- ❌ Should fail (OTP was cleared)

### Test Case 5: View Audit Trail
- ✅ Create dispatch
- ✅ View dispatch details
- ✅ Check Logs tab
- ✅ All actions logged with timestamps

## 📋 Post-Deployment Verification

- [ ] Migrations ran successfully
- [ ] API endpoints respond correctly
- [ ] OTP generation works
- [ ] OTP verification works
- [ ] Invalid OTP shows error
- [ ] Dispatch list shows new columns
- [ ] Create dispatch form has OTP field
- [ ] View dispatch page works
- [ ] Logs tab displays audit trail
- [ ] Status badges show correct colors
- [ ] Database records created correctly
- [ ] User OTP cleared after use
- [ ] Failed attempts logged
- [ ] IP addresses recorded in logs

## 🔍 Troubleshooting

### Issue: Migration fails with "table already exists"
**Solution:** Check if tables exist, drop if needed:
```sql
DROP TABLE IF EXISTS dispatch_logs;
```
Then run migration again.

### Issue: "Column not found" error
**Solution:** Clear config cache and try again:
```bash
php artisan config:clear
php artisan cache:clear
```

### Issue: OTP field not showing in form
**Solution:** 
1. Clear view cache: `php artisan view:clear`
2. Refresh browser with Ctrl+F5
3. Check browser console for errors

### Issue: Relations not working (medicine name not showing)
**Solution:** 
1. Verify Dose model has `medicine` relation
2. Verify Medicine model has `name` field
3. Check database has proper foreign keys

### Issue: Logs tab not visible
**Solution:**
1. Verify DispatchResource has LogsRelationManager in getRelations()
2. Clear cache
3. Check browser console for JavaScript errors

## 🎯 Success Criteria

Your implementation is successful if:

1. ✅ Patient can generate OTP via API
2. ✅ Pharmacist can create dispatch with OTP in Filament
3. ✅ Invalid OTP prevents dispatch creation
4. ✅ Valid OTP allows dispatch creation
5. ✅ All actions are logged in dispatch_logs table
6. ✅ Logs are visible in Filament panel Logs tab
7. ✅ Status badges show correct colors
8. ✅ View page displays all dispatch information
9. ✅ Audit trail shows who made dispatch to whom
10. ✅ OTP expires after 10 minutes

## 📞 Support

If you encounter any issues:

1. Check Laravel logs: `storage/logs/laravel.log`
2. Check browser console for JavaScript errors
3. Verify database structure matches migrations
4. Ensure all relations are properly defined
5. Clear all caches and try again

## 🎉 Congratulations!

Once all checkboxes are ✅, your Dispatch OTP system is fully operational!

The system now tracks:
- **Who** made the dispatch (pharmacist)
- **To whom** (patient)
- **When** (timestamp)
- **What** (medicine, dosage, quantity)
- **How** (via OTP verification)
- **Where** (pharmacy, IP address)

Complete audit trail with full traceability! 🚀
