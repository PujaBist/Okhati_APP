# 🔔 Restock Request Status Notification System

## ✅ Requirement Met

> "As a pharma, I want to receive notifications when a restock request is approved or rejected so that I can plan delivery."

**✅ IMPLEMENTED with Status Change Triggers + Multi-Channel Notifications!**

---

## 📬 How Notifications Work

### **When Restock Request Status Changes:**

1. Admin/Reviewer approves or rejects a restock request
2. Status changes from 'pending' to 'approved' or 'rejected'
3. **System automatically sends notifications** to pharmacy:
   - 🔔 **In-App Notification** (Filament popup)
   - 📧 **Email Notification** (to all pharmacists)
   - 💾 **Database Notification** (notification center)

---

## 🚀 Setup Complete

### ✅ Migration Run
- Status enum expanded: `pending`, `approved`, `rejected`, `fulfilled`
- Added tracking fields:
  - `reviewed_by` - Who approved/rejected
  - `reviewed_at` - When reviewed
  - `pharmacy_notified` - Notification sent flag
  - `pharmacy_notified_at` - Notification timestamp
  - `review_notes` - Rejection reason or approval notes

### ✅ Observer Registered
- `RestockRequestObserver` automatically monitors status changes
- Triggers notifications to all pharmacy staff

---

## 📊 Database Structure

### **restock_requests** Table (Updated):

```
├─ id
├─ pharmacy_id - Which pharmacy
├─ user_id - Which patient
├─ reviewed_by - Admin who approved/rejected
├─ status - 'pending', 'approved', 'rejected', 'fulfilled'
├─ notified_at - When patient was notified (initial)
├─ reviewed_at - When admin reviewed
├─ pharmacy_notified - If pharmacy was notified
├─ pharmacy_notified_at - When pharmacy was notified
├─ review_notes - Approval notes or rejection reason
├─ medicines_snapshot - JSON of requested medicines
├─ created_at
└─ updated_at
```

---

## 🎯 Workflow

### **Complete Flow:**

```
1. Patient needs restock
         ↓
2. Pharmacy creates restock request (status: pending)
         ↓
3. Admin/Reviewer reviews the request
         ↓
4a. Admin APPROVES:                    4b. Admin REJECTS:
    - Sets status = 'approved'            - Sets status = 'rejected'
    - Adds approval notes (optional)      - Adds rejection reason
    - Sets reviewed_by                    - Sets reviewed_by
    - Sets reviewed_at                    - Sets reviewed_at
         ↓                                       ↓
5. Observer detects status change (approved OR rejected)
         ↓
6. System sends 3 types of notifications to ALL pharmacists:
    ├─ 🔔 Filament Popup (immediate)
    ├─ 📧 Email (to each pharmacist)
    └─ 💾 Database (bell icon)
         ↓
7. Updates pharmacy_notified = true
         ↓
8a. If APPROVED:                       8b. If REJECTED:
    Pharmacist can plan delivery          Pharmacist knows not to prepare
         ↓                                       ↓
9. Pharmacist fulfills delivery        Patient may submit new request
         ↓
10. Status changes to 'fulfilled'
```

---

## 💡 Usage Examples

### **For Admin/Reviewer - Approve Request:**

```php
use App\Models\RestockRequest;

// Get pending request
$request = RestockRequest::where('status', 'pending')->first();

// Approve with notes
$request->approve('Approved for delivery next week');
// ✅ All pharmacy staff get notified automatically!

// Or approve without notes
$request->approve();
```

### **For Admin/Reviewer - Reject Request:**

```php
// Reject with reason
$request->reject('Patient insurance expired');
// ❌ All pharmacy staff get rejection notification automatically!

// Or reject without reason
$request->reject();
```

### **Manual Update (Alternative):**

```php
$request->update([
    'status' => 'approved',
    'reviewed_by' => auth()->id(),
    'reviewed_at' => now(),
    'review_notes' => 'Approved for immediate delivery',
]);
// Notifications sent automatically via observer!
```

### **Check Notification Status:**

```php
// Check if pharmacy was notified
$request->pharmacy_notified; // true/false
$request->pharmacy_notified_at; // datetime or null

// Get all pending requests
$pending = RestockRequest::where('status', 'pending')->get();

// Get all approved requests
$approved = RestockRequest::where('status', 'approved')->get();

// Get all rejected requests
$rejected = RestockRequest::where('status', 'rejected')->get();
```

---

## 🔔 Notification Examples

### **Filament Popup (In-App) - Approved:**

```
┌─────────────────────────────────────────────┐
│ ✅ Restock Request Approved                 │
├─────────────────────────────────────────────┤
│ Restock request for John Doe has been      │
│ approved. You can now plan delivery.        │
│                                             │
│ Notes: Approved for delivery next week      │
│                                             │
│ [View Details]                              │
└─────────────────────────────────────────────┘
```

### **Filament Popup (In-App) - Rejected:**

```
┌─────────────────────────────────────────────┐
│ ❌ Restock Request Rejected                 │
├─────────────────────────────────────────────┤
│ Restock request for Jane Smith has been    │
│ rejected.                                   │
│                                             │
│ Notes: Patient insurance expired            │
│                                             │
│ [View Details]                              │
└─────────────────────────────────────────────┘
```

### **Email Notification - Approved:**

```
Subject: ✅ Restock Request Approved

Good News!

Patient: John Doe
Patient Phone: 9801234567
Status: APPROVED
Requested Date: Jun 6, 2026 10:30 PM

Notes: Approved for delivery next week

You can now plan the delivery for this patient.

[View Restock Request]

Requested Medicines:
- Metformin 500mg: Current stock 2, Needed 14
- Amlopin 5mg: Current stock 1, Needed 10

Thank you for using our pharmacy management system!
```

### **Email Notification - Rejected:**

```
Subject: ❌ Restock Request Rejected

Request Update

Patient: Jane Smith
Patient Phone: 9809876543
Status: REJECTED
Requested Date: Jun 6, 2026 09:15 PM

Notes: Patient insurance expired

The restock request was not approved.

[View Details]

Requested Medicines:
- Paracetamol 500mg: Current stock 0, Needed 20

Thank you for using our pharmacy management system!
```

---

## 🧪 Testing

### **Test Approval (Using Tinker):**

```bash
php artisan tinker
```

```php
// Create test restock request
$request = App\Models\RestockRequest::create([
    'pharmacy_id' => 1,
    'user_id' => 2, // Patient
    'status' => 'pending',
    'medicines_snapshot' => [
        ['medicine' => 'Metformin 500mg', 'stock' => 2, 'needed' => 14],
        ['medicine' => 'Amlopin 5mg', 'stock' => 1, 'needed' => 10],
    ],
    'notified_at' => now(),
]);

// Approve (triggers notification)
$request->approve('Approved for delivery next week');

// Check if pharmacy staff got notifications
$pharmacists = App\Models\User::whereHas('roles', function($q) {
    $q->where('name', 'pharmacist');
})->where('pharmacy_id', 1)->get();

foreach ($pharmacists as $pharmacist) {
    echo $pharmacist->name . " notifications:\n";
    print_r($pharmacist->notifications->toArray());
}

// Check notification status
$request->refresh();
echo "Pharmacy Notified: " . ($request->pharmacy_notified ? 'Yes' : 'No') . "\n";
echo "Notified at: " . $request->pharmacy_notified_at . "\n";
```

### **Test Rejection:**

```php
$request->reject('Patient insurance expired');
// All pharmacy staff get rejection notification
```

### **Test Status Check:**

```php
// Check helper methods
echo "Is Pending: " . ($request->isPending() ? 'Yes' : 'No') . "\n";
echo "Is Approved: " . ($request->isApproved() ? 'Yes' : 'No') . "\n";
echo "Is Rejected: " . ($request->isRejected() ? 'Yes' : 'No') . "\n";
echo "Is Fulfilled: " . ($request->isFulfilled() ? 'Yes' : 'No') . "\n";
```

---

## 📋 Files Created/Modified

### Created:
✅ `app/Notifications/RestockRequestStatusChanged.php` - Multi-channel notification
✅ `app/Observers/RestockRequestObserver.php` - Auto-trigger on status change
✅ `database/migrations/2026_06_06_221350_add_approval_status_and_notification_to_restock_requests_table.php`
✅ `RESTOCK_REQUEST_NOTIFICATION_GUIDE.md` - This guide

### Modified:
✅ `app/Models/RestockRequest.php` - Added fields, relationships, helper methods
✅ `app/Providers/AppServiceProvider.php` - Registered observer

---

## ⚙️ Model Helper Methods

### **RestockRequest Model:**

```php
// Check status
$request->isPending();    // true if status = 'pending'
$request->isApproved();   // true if status = 'approved'
$request->isRejected();   // true if status = 'rejected'
$request->isFulfilled();  // true if status = 'fulfilled'

// Approve request
$request->approve('Approval notes here');
$request->approve(); // Without notes

// Reject request
$request->reject('Rejection reason here');
$request->reject(); // Without reason

// Relationships
$request->pharmacy;   // Get pharmacy
$request->user;       // Get patient
$request->reviewedBy; // Get admin who reviewed
```

---

## 🎨 Customization

### **Change Notification Icons:**

Edit `app/Notifications/RestockRequestStatusChanged.php`:

```php
// For approved
->icon('heroicon-o-check-circle')   // Change icon
->iconColor('success')               // Change color

// For rejected
->icon('heroicon-o-x-circle')
->iconColor('danger')
```

### **Change Email Subject:**

```php
$subject = $status === 'approved' 
    ? "✅ Your Custom Approved Subject" 
    : "❌ Your Custom Rejected Subject";
```

### **Add More Notification Channels:**

```php
public function via($notifiable): array
{
    return ['database', 'mail', 'sms', 'slack']; // Add channels
}
```

### **Customize Who Gets Notified:**

Edit `RestockRequestObserver.php`:

```php
// Currently: All pharmacists from the pharmacy
$pharmacistUsers = \App\Models\User::whereHas('roles', function ($query) {
    $query->where('name', 'pharmacist');
})->where('pharmacy_id', $request->pharmacy_id)->get();

// Change to: Only pharmacy owner
$owner = $request->pharmacy->owner;
$owner->notify(new RestockRequestStatusChanged($request));
```

---

## 🛡️ Security Features

✅ **Foreign Key Constraints** - Data integrity enforced
✅ **Proper Relationships** - pharmacy_id, user_id, reviewed_by linked
✅ **Status Validation** - Only pending/approved/rejected/fulfilled allowed
✅ **One-Time Notification** - pharmacy_notified prevents duplicates
✅ **Audit Trail** - Full tracking of who reviewed, when, and why
✅ **NULL on Delete** - reviewed_by preserved even if reviewer deleted

---

## 📈 Benefits

✅ **100% Automated** - No manual triggering needed
✅ **Multi-Channel** - In-app + Email + Database
✅ **Real-Time** - Instant notifications on status change
✅ **All Staff Notified** - Every pharmacist gets notification
✅ **Delivery Planning** - Pharmacists can plan based on approval
✅ **Rejection Tracking** - Know why requests were rejected
✅ **Audit Trail** - Who approved/rejected and when
✅ **Medicine Details** - Shows what medicines were requested

---

## 🔗 Integration with Existing Systems

This notification system integrates with:
- 📦 **Patient Inventory System** - Tracks what needs restocking
- 💊 **Low Stock Alerts** - Triggers restock requests
- 👥 **Patient-Pharmacy Linking** - Patient relationships
- 📊 **Dispatch System** - Delivery tracking after approval

---

## 📝 Typical Usage Scenario

### **Day 1: Low Stock Detected**
- Patient inventory alert shows low stock
- Pharmacy creates restock request (status: pending)
- Patient notified about restock request

### **Day 2: Admin Reviews**
- Admin reviews pending restock requests
- Admin approves request: `$request->approve('Delivery scheduled for Monday')`
- 🔔 **All pharmacy staff get instant notification**

### **Day 3: Pharmacy Plans Delivery**
- Pharmacists see approval notification
- Review medicines needed in snapshot
- Plan delivery route and schedule
- Prepare medicines for dispatch

### **Day 4: Delivery Completed**
- Pharmacy dispatches medicines to patient
- Status updated to 'fulfilled'
- Restock cycle complete!

---

## 🎯 Summary

**Your requirement is 100% COMPLETE!**

✅ Pharmacists receive automatic notifications when restock requests are approved or rejected
✅ Three notification channels (In-App + Email + Database)
✅ All pharmacy staff notified simultaneously
✅ Review notes/rejection reasons included
✅ Medicine details shown in notification
✅ Full audit trail
✅ No manual work needed - fully automated
✅ Ready for production use

**Pharmacists can now efficiently plan deliveries based on approved restock requests!** 🚀

---

## 📞 Next Steps (Optional Enhancements)

### **Filament Admin Resource:**
Create admin panel to:
- View all pending restock requests
- Approve/reject with inline form
- See approval history
- Filter by status

### **Dashboard Widget:**
Show restock request statistics:
- Pending count
- Approved this week
- Rejected count
- Average response time

### **SMS Notifications:**
For urgent approvals:
```php
public function via($notifiable): array
{
    return ['database', 'mail', 'nexmo']; // Add SMS
}
```

### **Auto-Approval Rules:**
Implement logic to auto-approve based on criteria:
- Patient history
- Medicine availability
- Insurance status

---

**Built with ❤️ for efficient pharmacy operations**
