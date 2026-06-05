# 🚀 Dispatch OTP System - Quick Start Guide

## ✅ Setup Complete!

Your OTP-based dispatch system is now ready to use. Here's how to test it:

---

## 📋 Quick Test Steps

### Step 1: Generate OTP for a User (Patient)

Use this API endpoint to generate an OTP:

```bash
curl -X POST http://localhost/api/dispatch/generate-otp ^
  -H "Content-Type: application/json" ^
  -d "{\"user_id\": 1}"
```

**Response:**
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

**Note the OTP** (e.g., `123456`) - you'll need it in the next step.

---

### Step 2: Login to Pharmacist Panel

1. Open your browser: `http://localhost/pharmacist`
2. Login with your pharmacist credentials

---

### Step 3: Create a New Dispatch

1. Navigate to **Dispatches** menu
2. Click **"Create Dispatch"** button
3. Fill in the form:
   - **Dose (Medicine)**: Select a dose (shows: Medicine Name - Frequency)
   - **Patient/User**: Select the patient (same user_id from Step 1)
   - **Quantity**: Enter quantity (e.g., 10)
   - **Dispatch Date & Time**: Select date/time
   - **Enter OTP**: Enter the OTP from Step 1 (e.g., `123456`)
   - **Notes**: Optional additional information
4. Click **"Create Dispatch"**

---

### Step 4: Verify Success

If OTP is valid, you should see:
- ✅ Success notification
- Dispatch created with status **"VERIFIED"** (green badge)
- Redirected to dispatches list

If OTP is invalid, you'll see:
- ❌ Error notification: "Invalid or expired OTP"
- Dispatch NOT created

---

### Step 5: View Dispatch Details

1. In the dispatches list, click the **"View"** icon (eye icon)
2. You'll see complete dispatch information:
   - **Dispatch Details**: Medicine, frequency, quantity, status
   - **Patient Information**: Name, email, phone
   - **Pharmacy Information**: Pharmacy name, dispatched by, address
   - **Additional Information**: Notes, timestamps

---

### Step 6: Check Audit Logs

1. While viewing the dispatch (from Step 5)
2. Scroll down to the **"Logs"** tab
3. Click the **"Logs"** tab
4. You should see log entries:
   - **Action**: CREATED (green badge)
   - **Performed By**: Your pharmacist name
   - **Description**: "Dispatch created and OTP verified"
   - **Time**: Timestamp
   
   - **Action**: OTP_VERIFIED (green badge)
   - **Performed By**: Your pharmacist name
   - **Description**: "OTP verified successfully"
   - **Time**: Timestamp

---

## 🧪 Testing Invalid OTP

To test validation:

1. Generate OTP for user ID 1
2. Try creating dispatch with **wrong OTP** (e.g., `000000`)
3. Should see error: "Invalid or expired OTP"
4. Dispatch should NOT be created
5. Check logs - should show "otp_failed" action

---

## 🗄️ Database Verification

Check if data was saved correctly:

### View Dispatches:
```sql
SELECT 
    d.id,
    d.user_id,
    d.dose_id,
    d.quantity,
    d.status,
    d.otp_verified_at,
    d.dispatched_by,
    d.pharmacy_id,
    u.name as patient_name,
    m.name as medicine_name
FROM dispatches d
LEFT JOIN users u ON d.user_id = u.id
LEFT JOIN doses dose ON d.dose_id = dose.id
LEFT JOIN medicines m ON dose.medicine_id = m.id
ORDER BY d.created_at DESC
LIMIT 5;
```

### View Dispatch Logs:
```sql
SELECT 
    dl.id,
    dl.dispatch_id,
    dl.action,
    dl.description,
    u.name as performed_by,
    dl.created_at
FROM dispatch_logs dl
LEFT JOIN users u ON dl.performed_by = u.id
ORDER BY dl.created_at DESC
LIMIT 10;
```

---

## 📊 What Gets Logged

Every dispatch action is automatically logged:

| Action | Description | When |
|--------|-------------|------|
| `created` | Dispatch created | When dispatch is successfully created |
| `otp_verified` | OTP verified successfully | When OTP matches and is valid |
| `otp_failed` | OTP verification failed | When OTP is invalid or expired |
| `updated` | Dispatch details updated | When dispatch is edited |
| `completed` | Dispatch completed | When status changed to completed |
| `cancelled` | Dispatch cancelled | When status changed to cancelled |

Each log entry includes:
- **Who** performed the action (pharmacist/user ID)
- **What** action was performed
- **When** it happened (timestamp)
- **Additional metadata** (IP address, changes, etc.)

---

## 🔑 System Fields Explained

### Dispatch Table Fields:
- `otp`: The OTP entered by pharmacist
- `otp_verified_at`: Timestamp when OTP was verified
- `dispatched_by`: User ID of pharmacist who created dispatch
- `pharmacy_id`: Pharmacy that made the dispatch
- `status`: Current status (pending, verified, completed, cancelled)
- `notes`: Additional information

### User Table Fields (for OTP):
- `otp`: Currently active OTP
- `otp_expires_at`: When the OTP expires (10 minutes)

---

## 🎯 Workflow Summary

```
1. Patient → Generate OTP via API → Get 6-digit code
          ↓
2. Patient → Provide OTP to Pharmacy (call/message)
          ↓
3. Pharmacist → Create Dispatch in Panel → Enter OTP
          ↓
4. System → Verify OTP → Create Dispatch → Log Actions
          ↓
5. Complete audit trail: Who dispatched what to whom and when
```

---

## 🔧 Troubleshooting

### Issue: "Invalid or expired OTP"
**Solution:** 
- OTP expires after 10 minutes - generate a new one
- Ensure you're using the correct user_id
- Check user's OTP in database: `SELECT otp, otp_expires_at FROM users WHERE id = 1`

### Issue: Can't see new columns in table
**Solution:**
- Clear cache: `php artisan cache:clear`
- Refresh browser with Ctrl+F5

### Issue: Medicine name not showing
**Solution:**
- Verify dose has medicine_id: `SELECT * FROM doses WHERE id = X`
- Verify medicine exists: `SELECT * FROM medicines WHERE id = Y`

### Issue: Logs tab not visible
**Solution:**
- Clear view cache: `php artisan view:clear`
- Check browser console for errors
- Verify LogsRelationManager is registered in DispatchResource

---

## 📱 Production Checklist

Before going to production:

- [ ] Install SMS/Email service to send OTP to patients
- [ ] Remove OTP from API response (security)
- [ ] Add authentication to API endpoints
- [ ] Add rate limiting to prevent OTP abuse
- [ ] Set up proper logging and monitoring
- [ ] Test all edge cases (expired OTP, wrong OTP, etc.)
- [ ] Train staff on the new workflow

---

## 🎉 Success!

You now have a complete OTP-based dispatch system with:
- ✅ Patient OTP generation
- ✅ Pharmacist OTP verification
- ✅ Complete audit logging
- ✅ Full traceability (who, what, when, where)
- ✅ Secure dispatch authorization

The system tracks every action and creates a complete audit trail for compliance and accountability!

---

## 📞 Need Help?

- Check Laravel logs: `storage/logs/laravel.log`
- Check browser console for JavaScript errors
- Verify database structure matches migrations
- Ensure all relationships are properly defined

Happy dispatching! 🚀
