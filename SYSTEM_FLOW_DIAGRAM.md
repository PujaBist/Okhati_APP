# 📊 Dispatch OTP System - Flow Diagram

## 🔄 Complete System Flow

```
┌─────────────────────────────────────────────────────────────────────┐
│                    DISPATCH OTP SYSTEM WORKFLOW                      │
└─────────────────────────────────────────────────────────────────────┘

┌──────────────┐         ┌──────────────┐         ┌──────────────┐
│   PATIENT    │         │   PHARMACY   │         │   SYSTEM     │
│   (User)     │         │  (Pharmacist)│         │  (Backend)   │
└──────┬───────┘         └──────┬───────┘         └──────┬───────┘
       │                        │                        │
       │  1. Request OTP        │                        │
       ├───────────────────────────────────────────────►│
       │    POST /api/dispatch/generate-otp             │
       │    Body: {user_id: 123}                        │
       │                        │                        │
       │                        │   Generate 6-digit OTP │
       │                        │   Store in users table │
       │                        │   Set expiry: +10 min  │
       │◄───────────────────────────────────────────────┤
       │    Response: {otp: "456789"}                   │
       │    (In production: Send via SMS/Email)         │
       │                        │                        │
       │  2. Provide OTP        │                        │
       │   (Call/Message)       │                        │
       ├───────────────────────►│                        │
       │   "My OTP is 456789"   │                        │
       │                        │                        │
       │                        │  3. Create Dispatch    │
       │                        │     in Filament Panel  │
       │                        ├───────────────────────►│
       │                        │   - Select Medicine    │
       │                        │   - Select Patient     │
       │                        │   - Enter Quantity     │
       │                        │   - Enter OTP: 456789  │
       │                        │                        │
       │                        │        Verify OTP      │
       │                        │        ✓ Match?        │
       │                        │        ✓ Not expired?  │
       │                        │                        │
       │                        │◄───────────────────────┤
       │                        │   ✅ Valid: Create     │
       │                        │      Dispatch          │
       │                        │   📝 Log: created      │
       │                        │   📝 Log: otp_verified │
       │                        │   🗑️  Clear user OTP   │
       │                        │                        │
       │  4. Notification       │                        │
       │◄───────────────────────┼────────────────────────┤
       │   "Dispatch created    │   Success notification │
       │    successfully"       │   shown in panel       │
       │                        │                        │
       │                        │  5. View Audit Trail   │
       │                        ├───────────────────────►│
       │                        │   Click "View"         │
       │                        │   Check "Logs" tab     │
       │                        │◄───────────────────────┤
       │                        │   Show complete logs:  │
       │                        │   - Who: Pharmacist X  │
       │                        │   - To: Patient Y      │
       │                        │   - When: Timestamp    │
       │                        │   - What: Medicine Z   │
       │                        │   - IP: 192.168.1.1    │
       │                        │                        │
```

## 🗄️ Database Schema Relationships

```
┌─────────────────────────────────────────────────────────────┐
│                    DATABASE STRUCTURE                        │
└─────────────────────────────────────────────────────────────┘

┌──────────────┐           ┌──────────────┐
│    users     │───────────│  pharmacies  │
│              │ 1      1 │              │
│ - id         │◄──────────┤ - id         │
│ - name       │           │ - name       │
│ - email      │           │ - address    │
│ - otp        │           │ - phone      │
│ - otp_exp... │           └──────────────┘
└───┬──────────┘
    │ 1
    │ dispatches
    │ (user_id)
    │ *
┌───▼──────────────────────┐
│     dispatches           │
│                          │
│ - id                     │
│ - dose_id            ────┼──► doses
│ - user_id            ────┼──► users (patient)
│ - dispatched_by      ────┼──► users (pharmacist)
│ - pharmacy_id        ────┼──► pharmacies
│ - quantity               │
│ - dispatch_datetime      │
│ - otp                    │
│ - otp_verified_at        │
│ - status                 │
│ - notes                  │
└───┬──────────────────────┘
    │ 1
    │ logs
    │ *
┌───▼──────────────────────┐
│    dispatch_logs         │
│                          │
│ - id                     │
│ - dispatch_id        ────┼──► dispatches
│ - performed_by       ────┼──► users
│ - action                 │
│ - description            │
│ - metadata (JSON)        │
│ - created_at             │
└──────────────────────────┘
```

## 🔐 OTP Verification Flow

```
┌─────────────────────────────────────────────────────────────┐
│                 OTP VERIFICATION LOGIC                       │
└─────────────────────────────────────────────────────────────┘

Pharmacist submits dispatch form with OTP
            │
            ▼
    ┌───────────────┐
    │ Get User's    │
    │ Stored OTP    │
    └───────┬───────┘
            │
            ▼
    ┌───────────────┐      NO    ┌──────────────────┐
    │ OTP Matches?  │────────────►│ Reject Dispatch  │
    └───────┬───────┘             │ Show Error       │
            │ YES                 │ Log Failed       │
            ▼                     └──────────────────┘
    ┌───────────────┐
    │ OTP Expired?  │
    └───────┬───────┘
            │ NO
            ▼
    ┌───────────────────────────┐
    │ ✅ Create Dispatch        │
    │ ✅ Set status: verified   │
    │ ✅ Set otp_verified_at    │
    │ ✅ Log: created           │
    │ ✅ Log: otp_verified      │
    │ ✅ Clear user's OTP       │
    │ ✅ Show success message   │
    └───────────────────────────┘
```

## 📝 Logging Events

```
┌─────────────────────────────────────────────────────────────┐
│                    LOGGED ACTIONS                            │
└─────────────────────────────────────────────────────────────┘

Event: DISPATCH CREATED
├─ Action: 'created'
├─ Performed By: Pharmacist User ID
├─ Description: "Dispatch created and OTP verified"
├─ Metadata:
│  ├─ user_id: Patient ID
│  ├─ dose_id: Dose ID
│  ├─ quantity: Amount
│  └─ ip_address: Request IP
└─ Timestamp: Current datetime

Event: OTP VERIFIED
├─ Action: 'otp_verified'
├─ Performed By: Pharmacist User ID
├─ Description: "OTP verified successfully"
├─ Metadata:
│  ├─ ip_address: Request IP
│  └─ user_agent: Browser info
└─ Timestamp: Current datetime

Event: OTP FAILED
├─ Action: 'otp_failed'
├─ Performed By: Pharmacist User ID
├─ Description: "OTP verification failed"
├─ Metadata:
│  ├─ attempted_otp: Wrong OTP entered
│  ├─ ip_address: Request IP
│  └─ user_agent: Browser info
└─ Timestamp: Current datetime

Event: DISPATCH UPDATED
├─ Action: 'updated'
├─ Performed By: Pharmacist User ID
├─ Description: "Dispatch details updated"
├─ Metadata:
│  ├─ changed_fields: [field names]
│  ├─ old_values: {previous data}
│  └─ new_values: {updated data}
└─ Timestamp: Current datetime
```

## 🎯 Status State Machine

```
┌─────────────────────────────────────────────────────────────┐
│                   DISPATCH STATUS FLOW                       │
└─────────────────────────────────────────────────────────────┘

        ┌─────────┐
        │ PENDING │ ◄─── Dispatch created without OTP
        └────┬────┘
             │
             │ OTP Verified
             ▼
        ┌─────────┐
        │VERIFIED │ ◄─── OTP successfully verified
        └────┬────┘
             │
             │ Medicine handed over
             ▼
        ┌──────────┐
        │COMPLETED │ ◄─── Dispatch fully completed
        └──────────┘

             │
             │ (Can be cancelled at any stage)
             ▼
        ┌───────────┐
        │ CANCELLED │ ◄─── Dispatch cancelled
        └───────────┘
```

## 🖥️ Filament Panel Views

```
┌─────────────────────────────────────────────────────────────┐
│               DISPATCHES LIST PAGE                           │
└─────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────┐
│ Dispatches                            [+ Create Dispatch]  │
├────────────────────────────────────────────────────────────┤
│ Medicine    │ Patient   │ Status   │ Dispatched By │ Date  │
├─────────────┼───────────┼──────────┼───────────────┼───────┤
│ Paracetamol │ John Doe  │ VERIFIED │ Pharmacy A    │ Jun 5 │
│ 500mg       │           │ 🟢       │               │       │
├─────────────┼───────────┼──────────┼───────────────┼───────┤
│ Amoxicillin │ Jane Doe  │ PENDING  │ Pharmacy B    │ Jun 4 │
│ 250mg       │           │ ⚪       │               │       │
└─────────────┴───────────┴──────────┴───────────────┴───────┘

                     [View] [Edit] actions available


┌─────────────────────────────────────────────────────────────┐
│               CREATE DISPATCH PAGE                           │
└─────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────┐
│ Create Dispatch                                    [Cancel]│
├────────────────────────────────────────────────────────────┤
│                                                            │
│ Dispatch Information                                       │
│ ┌────────────────────────────────────────────────────┐   │
│ │ Dose:         [Select medicine - Paracetamol 500mg]│   │
│ │ Patient:      [Select patient - John Doe]          │   │
│ │ Quantity:     [10]                                 │   │
│ │ Date & Time:  [2026-06-05 10:30 AM]               │   │
│ │ Notes:        [Optional notes...]                  │   │
│ └────────────────────────────────────────────────────┘   │
│                                                            │
│ OTP Verification                                           │
│ ┌────────────────────────────────────────────────────┐   │
│ │ Enter OTP:    [______] (6 digits)                  │   │
│ │ ℹ Enter the OTP provided by the patient           │   │
│ └────────────────────────────────────────────────────┘   │
│                                                            │
│                                      [Create Dispatch]     │
└────────────────────────────────────────────────────────────┘


┌─────────────────────────────────────────────────────────────┐
│               VIEW DISPATCH PAGE                             │
└─────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────┐
│ Dispatch #123                                        [Edit]│
├────────────────────────────────────────────────────────────┤
│                                                            │
│ Dispatch Details                                           │
│ ├─ Medicine:        Paracetamol                           │
│ ├─ Dosage:          500mg                                 │
│ ├─ Quantity:        10 tablets                            │
│ ├─ Status:          VERIFIED 🟢                           │
│ ├─ Dispatch Date:   Jun 5, 2026 10:30 AM                 │
│ └─ OTP Verified:    Jun 5, 2026 10:28 AM                 │
│                                                            │
│ Patient Information                                        │
│ ├─ Name:            John Doe                              │
│ ├─ Email:           john@example.com                      │
│ └─ Phone:           +1234567890                           │
│                                                            │
│ Pharmacy Information                                       │
│ ├─ Pharmacy:        City Pharmacy                         │
│ ├─ Dispatched By:   Pharmacist Smith                      │
│ ├─ Phone:           +9876543210                           │
│ └─ Address:         123 Main Street                       │
│                                                            │
│ Additional Information                                     │
│ ├─ Notes:           Patient requested morning delivery    │
│ ├─ Created:         Jun 5, 2026 10:28 AM                 │
│ └─ Last Updated:    Jun 5, 2026 10:28 AM                 │
│                                                            │
├────────────────────────────────────────────────────────────┤
│ 📋 LOGS TAB                                                │
├────────────────────────────────────────────────────────────┤
│ Action      │ Performed By      │ Description  │ Time      │
├─────────────┼───────────────────┼──────────────┼───────────┤
│ CREATED 🟢  │ Pharmacist Smith  │ Dispatch ... │ 10:28 AM  │
│ OTP_VERIF..│ Pharmacist Smith  │ OTP verif... │ 10:28 AM  │
└─────────────┴───────────────────┴──────────────┴───────────┘
```

## 🔑 Key Features Summary

```
┌─────────────────────────────────────────────────────────────┐
│                    SYSTEM FEATURES                           │
└─────────────────────────────────────────────────────────────┘

✅ OTP Generation           ✅ Audit Logging
   - API endpoint              - Who made dispatch
   - 6-digit code              - To whom (patient)
   - 10-min expiry             - When (timestamp)
   - Single use                - Where (pharmacy/IP)

✅ OTP Verification         ✅ Status Tracking
   - Real-time validation      - Pending
   - Expiry checking          - Verified
   - Failed attempt logging   - Completed
   - Success notifications    - Cancelled

✅ Security                 ✅ Admin Panel
   - IP logging               - List view
   - Metadata tracking        - Create form
   - Single-use OTPs          - View details
   - Complete audit trail     - Edit dispatch
                              - View logs tab
```

## 🎉 Final Architecture

```
┌──────────────────────────────────────────────────────────────┐
│                    SYSTEM ARCHITECTURE                        │
└──────────────────────────────────────────────────────────────┘

     ┌──────────────┐
     │  Mobile App  │ ──── POST /api/dispatch/generate-otp
     │  / Web App   │
     └──────────────┘
            │
            │ API
            ▼
     ┌──────────────────────────────────────┐
     │          Laravel Backend             │
     │                                      │
     │  ┌────────────────────────────────┐ │
     │  │  DispatchOTPController         │ │
     │  │  - generateOTP()               │ │
     │  │  - verifyOTP()                 │ │
     │  └────────────────────────────────┘ │
     │                                      │
     │  ┌────────────────────────────────┐ │
     │  │  Models                        │ │
     │  │  - Dispatch                    │ │
     │  │  - DispatchLog                 │ │
     │  │  - User                        │ │
     │  │  - Pharmacy                    │ │
     │  └────────────────────────────────┘ │
     └──────────────┬───────────────────────┘
                    │
                    ▼
     ┌──────────────────────────────────────┐
     │          MySQL Database              │
     │                                      │
     │  ┌─────────────┐  ┌─────────────┐  │
     │  │ dispatches  │  │dispatch_logs│  │
     │  └─────────────┘  └─────────────┘  │
     │  ┌─────────────┐  ┌─────────────┐  │
     │  │    users    │  │ pharmacies  │  │
     │  └─────────────┘  └─────────────┘  │
     └──────────────────────────────────────┘
                    ▲
                    │
     ┌──────────────┴───────────────────────┐
     │       Filament Admin Panel           │
     │                                      │
     │  ┌────────────────────────────────┐ │
     │  │  DispatchResource              │ │
     │  │  - List                        │ │
     │  │  - Create (with OTP)           │ │
     │  │  - View                        │ │
     │  │  - Edit                        │ │
     │  │  - Logs Relation Manager       │ │
     │  └────────────────────────────────┘ │
     └──────────────────────────────────────┘
```

---

This visual representation helps understand how all components work together! 🚀
