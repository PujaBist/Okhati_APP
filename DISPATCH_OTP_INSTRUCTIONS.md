# Dispatch OTP System - Implementation Guide

## Overview
The dispatch system now includes OTP verification to ensure that medicines are dispatched only to authorized patients. This creates a complete audit trail tracking who made the dispatch to whom.

## How It Works

### 1. **User (Patient) Generates OTP**
When a patient wants to receive a medicine dispatch from the pharmacy, they need to generate an OTP first.

**API Endpoint:**
```
POST /api/dispatch/generate-otp
```

**Request:**
```json
{
  "user_id": 123
}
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

**Note:** The OTP is valid for 10 minutes.

### 2. **Pharmacy Creates Dispatch with OTP**
The pharmacist enters the OTP provided by the patient when creating a dispatch.

**Process:**
1. Pharmacist logs into Filament panel
2. Goes to Dispatches → Create New Dispatch
3. Fills in:
   - **Dose** (Medicine & Dosage)
   - **Patient** (Select the patient)
   - **Quantity**
   - **Dispatch Date & Time**
   - **OTP** (6-digit OTP provided by patient)
   - **Notes** (optional)

4. Upon submission:
   - System verifies the OTP
   - If valid: Dispatch is created with status "verified"
   - If invalid: Dispatch is rejected and error shown

### 3. **Automatic Logging**
Every dispatch action is automatically logged in the `dispatch_logs` table:

**Logged Actions:**
- `created` - When dispatch is created
- `otp_generated` - When user generates OTP
- `otp_verified` - When OTP is successfully verified
- `otp_failed` - When OTP verification fails
- `completed` - When dispatch is marked complete
- `cancelled` - When dispatch is cancelled
- `updated` - When dispatch details are modified

**Log Information:**
- Who performed the action (pharmacist/user)
- What action was performed
- When it happened
- Additional metadata (IP address, old values, etc.)

### 4. **View Dispatch Logs**
In the Filament panel:
1. Go to Dispatches
2. Click on any dispatch record
3. Click the "Edit" button
4. Scroll down to see the **"Logs"** tab
5. View complete history of all actions on that dispatch

## Database Changes

### Updated `dispatches` Table
New columns added:
- `otp` - Stores the OTP entered during creation
- `otp_verified_at` - Timestamp when OTP was verified
- `dispatched_by` - Foreign key to user who created the dispatch (pharmacist)
- `pharmacy_id` - Foreign key to pharmacy that made the dispatch
- `status` - enum: pending, verified, completed, cancelled
- `notes` - Additional notes about the dispatch

### New `dispatch_logs` Table
Tracks all dispatch activities:
- `dispatch_id` - Reference to dispatch
- `performed_by` - User who performed the action
- `action` - Type of action
- `description` - Human-readable description
- `metadata` - JSON field for additional data
- `timestamps` - When the action occurred

## Running Migrations

Execute these commands to set up the new tables:

```bash
php artisan migrate
```

This will:
1. Add OTP and logging fields to `dispatches` table
2. Create new `dispatch_logs` table

## API Testing

### Generate OTP for User
```bash
curl -X POST http://your-domain/api/dispatch/generate-otp \
  -H "Content-Type: application/json" \
  -d '{"user_id": 1}'
```

### Verify OTP (Optional Pre-check)
```bash
curl -X POST http://your-domain/api/dispatch/verify-otp \
  -H "Content-Type: application/json" \
  -d '{"user_id": 1, "otp": "123456"}'
```

## Security Features

1. **OTP Expiration**: OTPs expire after 10 minutes
2. **Single Use**: OTP is cleared after successful dispatch creation
3. **Failed Attempt Logging**: All failed OTP attempts are logged
4. **IP Tracking**: Every action logs the IP address
5. **Audit Trail**: Complete history of who did what and when

## Workflow Example

**Scenario:** Patient John needs medicine from City Pharmacy

1. **John (Patient):**
   - Opens mobile app
   - Requests OTP for dispatch authorization
   - Receives OTP: `456789`
   - Calls pharmacy and provides OTP

2. **Pharmacy Staff:**
   - Logs into Filament panel
   - Creates new dispatch:
     - Dose: Paracetamol 500mg
     - Patient: John Doe
     - Quantity: 10 tablets
     - OTP: `456789`
   - Submits form

3. **System:**
   - Verifies OTP matches John's generated OTP
   - Creates dispatch with status "verified"
   - Logs: "Dispatch created by Pharmacy Staff to John Doe"
   - Clears John's OTP

4. **Audit Trail Created:**
   ```
   [2026-06-05 10:15] John Doe generated OTP
   [2026-06-05 10:18] Pharmacy Staff created dispatch
   [2026-06-05 10:18] OTP verified successfully
   [2026-06-05 10:18] Dispatch #123 to John Doe completed
   ```

## Production Considerations

1. **SMS/Email Integration**: Currently OTP is returned in API response. In production, send OTP via SMS or Email.

2. **Rate Limiting**: Add rate limiting to OTP generation endpoint to prevent abuse.

3. **Remove OTP from Response**: Delete this line from `DispatchOTPController.php`:
   ```php
   'otp' => $otp, // Remove this in production
   ```

4. **Add Authentication**: Protect API endpoints with Sanctum authentication.

5. **Notification**: Send notification to patient when dispatch is completed.

## Files Modified/Created

### Modified:
- `app/Models/Dispatch.php` - Added OTP methods and relations
- `app/Filament/Pharmacist/Resources/Dispatches/DispatchResource.php` - Added logs relation
- `app/Filament/Pharmacist/Resources/Dispatches/Schemas/DispatchForm.php` - Added OTP field
- `app/Filament/Pharmacist/Resources/Dispatches/Tables/DispatchesTable.php` - Added new columns
- `app/Filament/Pharmacist/Resources/Dispatches/Pages/CreateDispatch.php` - Added OTP verification logic
- `routes/api.php` - Added OTP API routes

### Created:
- `app/Models/DispatchLog.php` - New model for dispatch logs
- `app/Http/Controllers/Api/DispatchOTPController.php` - OTP API controller
- `app/Filament/Pharmacist/Resources/Dispatches/RelationManagers/LogsRelationManager.php` - Logs view in Filament
- `database/migrations/2026_06_05_100000_add_otp_and_logging_fields_to_dispatches_table.php` - Migration for dispatch fields
- `database/migrations/2026_06_05_100100_create_dispatch_logs_table.php` - Migration for logs table

## Support

If you need to customize the OTP length, expiration time, or logging behavior, modify the respective files according to your requirements.
