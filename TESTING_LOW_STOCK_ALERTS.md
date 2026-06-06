# 🧪 Testing Low Stock Alerts - Quick Guide

## ⚡ Quick Test to See Alerts

### Method 1: Manual Button Click (Easiest)

1. **Login to Pharmacist Panel**: `http://localhost/pharmacist`
2. **Go to**: "Low Stock Alerts" menu
3. **Click**: "Check All Patients" button (top right)
4. **Wait**: System scans all linked patients
5. **Result**: Should show alerts if any doses have stock ≤ 10

---

### Method 2: Create Test Data

If you don't have low stock doses, create one:

1. **Go to Doses** page
2. **Create or Edit** a dose for a linked patient
3. **Set stock = 5** (to trigger critical alert)
4. **Save**
5. **Go back to Low Stock Alerts**
6. **Click "Check All Patients"**

---

### Method 3: Via Tinker (Command Line)

```bash
php artisan tinker
```

Then run:

```php
// Check if you have any doses
$doses = App\Models\Dose::with(['user', 'medicine'])->get();
dd($doses->count());

// Check low stock doses
$lowStock = App\Models\Dose::where('stock', '<=', 10)->get();
dd($lowStock);

// Manually trigger alert check for a pharmacy
$pharmacy = App\Models\Pharmacy::first();
$service = app(App\Services\LowStockAlertService::class);
$alerts = $service->checkAlertsForPharmacy($pharmacy);
dd($alerts);

// Check created alerts
$alerts = App\Models\LowStockAlert::with(['user', 'medicine', 'dose'])->get();
dd($alerts);
```

---

## 🔍 Troubleshooting Empty Table

### Issue: "No Low Stock Alerts" showing

**Possible Reasons:**

1. **No Linked Patients**
   ```sql
   -- Check if pharmacy has linked patients
   SELECT * FROM pharmacy_user_links WHERE pharmacy_id = YOUR_PHARMACY_ID;
   ```

2. **No Doses for Linked Patients**
   ```sql
   -- Check if linked patients have doses
   SELECT d.*, u.name, m.name as medicine
   FROM doses d
   JOIN users u ON d.user_id = u.id
   JOIN medicines m ON d.medicine_id = m.id
   WHERE u.id IN (
       SELECT user_id FROM pharmacy_user_links WHERE pharmacy_id = YOUR_PHARMACY_ID
   );
   ```

3. **All Stock Levels are High (>10)**
   ```sql
   -- Check stock levels
   SELECT d.id, u.name, m.name, d.stock, d.frequency
   FROM doses d
   JOIN users u ON d.user_id = u.id
   JOIN medicines m ON d.medicine_id = m.id
   WHERE d.stock <= 10;
   ```

4. **Alerts Not Created Yet**
   ```sql
   -- Check if any alerts exist
   SELECT * FROM low_stock_alerts;
   ```

---

## ✅ Expected Result

When working correctly, you should see:

```
┌────────────────────────────────────────────────┐
│ Low Stock Alerts                 [Check All]   │
├────────────────────────────────────────────────┤
│ Patient   │ Medicine      │ Stock │ Priority  │
├───────────┼───────────────┼───────┼───────────┤
│ John Doe  │ Paracetamol   │ 5 🔴  │ CRITICAL  │
│ Jane Doe  │ Amoxicillin   │ 8 🟡  │ LOW       │
└───────────┴───────────────┴───────┴───────────┘
```

---

## 🎯 Quick Test Scenario

### Step-by-Step Test:

1. **Ensure you have a linked patient:**
   - Go to "Link Patient" page
   - Link a patient to your pharmacy via OTP

2. **Create a dose with low stock:**
   ```
   - Go to Doses → Create
   - User: [Select linked patient]
   - Medicine: Any medicine
   - Frequency: daily
   - Stock: 5 ← Set to low value
   - Save
   ```

3. **Trigger alert check:**
   ```
   - Go to Low Stock Alerts
   - Click "Check All Patients" button
   ```

4. **Verify alert appears:**
   ```
   You should see:
   - Patient name
   - Medicine name
   - Stock: 5 units (red badge)
   - Priority: CRITICAL
   - Status: PENDING
   ```

5. **Test acknowledge:**
   ```
   - Click "Acknowledge" action
   - Status changes to: ACKNOWLEDGED
   ```

6. **Test auto-resolve:**
   ```
   - Go to Dispatches → Create
   - Select the dose
   - Quantity: 20
   - Submit
   - Go back to alerts
   - Alert should be RESOLVED or removed from pending
   ```

---

## 📊 Database Check

To verify data is actually there:

```sql
-- Check alerts table
SELECT 
    a.id,
    u.name as patient,
    m.name as medicine,
    a.current_stock,
    a.threshold_level,
    a.status,
    p.pharmacy_name
FROM low_stock_alerts a
JOIN users u ON a.user_id = u.id
JOIN medicines m ON a.medicine_id = m.id
JOIN pharmacies p ON a.pharmacy_id = p.id
ORDER BY a.created_at DESC;
```

---

## 🐛 Debug Mode

If patient details are NOT showing:

1. **Check relationships are loaded:**
   ```php
   $alert = App\Models\LowStockAlert::with(['user', 'medicine', 'dose'])->first();
   dd($alert->user->name); // Should show name
   ```

2. **Check foreign keys are correct:**
   ```sql
   SELECT id, user_id, medicine_id, dose_id FROM low_stock_alerts LIMIT 1;
   ```

3. **Verify users exist:**
   ```sql
   SELECT u.* FROM users u
   JOIN low_stock_alerts a ON u.id = a.user_id;
   ```

---

## 💡 Quick Fix if Data is Missing

If alerts exist but show no patient data:

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Refresh page
```

---

## ✅ Success Checklist

- [ ] Migration ran successfully
- [ ] Pharmacy has linked patients
- [ ] Linked patients have doses
- [ ] At least one dose has stock ≤ 10
- [ ] Clicked "Check All Patients" button
- [ ] Alerts showing in table with patient names
- [ ] Can acknowledge alerts
- [ ] Can resolve alerts
- [ ] Badge shows count on navigation

---

**Still having issues? Share the output of one of the tinker commands above!**
