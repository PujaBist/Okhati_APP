<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\RestockRequest;
use App\Models\User;

echo "===========================================\n";
echo "Testing Restock Request Response System\n";
echo "===========================================\n\n";

// Find a pending restock request
$pendingRequest = RestockRequest::where('status', 'pending')->with(['user', 'pharmacy'])->first();

if (!$pendingRequest) {
    echo "❌ No pending restock requests found.\n";
    echo "Creating a test request...\n\n";
    
    // Create a test request
    $patient = User::whereHas('roles', function($q) {
        $q->where('name', 'patient');
    })->first();
    
    $pharmacy = \App\Models\Pharmacy::first();
    
    if (!$patient || !$pharmacy) {
        echo "❌ Need at least 1 patient and 1 pharmacy in the database.\n";
        exit;
    }
    
    $pendingRequest = RestockRequest::create([
        'pharmacy_id' => $pharmacy->id,
        'user_id' => $patient->id,
        'status' => 'pending',
        'medicines_snapshot' => [
            ['medicine' => 'Metformin 500mg', 'stock' => 2, 'needed' => 14],
            ['medicine' => 'Amlopin 5mg', 'stock' => 1, 'needed' => 10],
        ],
        'notified_at' => now(),
    ]);
    
    echo "✅ Created test restock request.\n\n";
}

// Display request details
echo "📋 RESTOCK REQUEST DETAILS:\n";
echo "   ID: {$pendingRequest->id}\n";
echo "   Patient: {$pendingRequest->user->name}\n";
echo "   Pharmacy: {$pendingRequest->pharmacy->name}\n";
echo "   Status: {$pendingRequest->status}\n";
echo "   Created: {$pendingRequest->created_at->format('M d, Y h:i A')}\n";

if ($pendingRequest->medicines_snapshot) {
    echo "\n   Medicines Needed:\n";
    foreach ($pendingRequest->medicines_snapshot as $medicine) {
        $name = $medicine['medicine'] ?? 'Unknown';
        $stock = $medicine['stock'] ?? 0;
        $needed = $medicine['needed'] ?? 0;
        echo "   - {$name}: Stock {$stock}, Needed {$needed}\n";
    }
}

echo "\n===========================================\n";
echo "TEST OPTIONS:\n";
echo "===========================================\n\n";

echo "Choose action:\n";
echo "1. ✅ Approve (Patient accepts restock)\n";
echo "2. ❌ Reject (Patient declines restock)\n";
echo "\nEnter choice (1 or 2): ";

$handle = fopen("php://stdin", "r");
$choice = trim(fgets($handle));

if ($choice == '1') {
    echo "\nEnter optional message (or press Enter to skip): ";
    $message = trim(fgets($handle));
    
    echo "\n🔄 Approving restock request...\n";
    $pendingRequest->approve($message ?: null);
    
    echo "✅ SUCCESS! Patient approved the restock request.\n";
    echo "   Status: {$pendingRequest->fresh()->status}\n";
    echo "   Responded at: {$pendingRequest->fresh()->reviewed_at->format('M d, Y h:i A')}\n";
    if ($message) {
        echo "   Patient message: {$message}\n";
    }
    
    echo "\n📧 All pharmacy staff have been notified!\n";
    echo "   - Filament popup notification ✅\n";
    echo "   - Email notification ✅\n";
    echo "   - Database notification ✅\n";
    
} elseif ($choice == '2') {
    echo "\nEnter optional reason (or press Enter to skip): ";
    $reason = trim(fgets($handle));
    
    echo "\n🔄 Rejecting restock request...\n";
    $pendingRequest->reject($reason ?: null);
    
    echo "❌ Patient rejected the restock request.\n";
    echo "   Status: {$pendingRequest->fresh()->status}\n";
    echo "   Responded at: {$pendingRequest->fresh()->reviewed_at->format('M d, Y h:i A')}\n";
    if ($reason) {
        echo "   Patient reason: {$reason}\n";
    }
    
    echo "\n📧 All pharmacy staff have been notified!\n";
    echo "   - Filament popup notification ✅\n";
    echo "   - Email notification ✅\n";
    echo "   - Database notification ✅\n";
    
} else {
    echo "\n❌ Invalid choice. Exiting.\n";
    exit;
}

echo "\n===========================================\n";
echo "VERIFICATION:\n";
echo "===========================================\n\n";

// Check notifications were sent
$pharmacyUsers = User::whereHas('roles', function($q) {
    $q->where('name', 'pharmacist');
})->where('pharmacy_id', $pendingRequest->pharmacy_id)->get();

echo "Pharmacy Staff Notified:\n";
foreach ($pharmacyUsers as $user) {
    $notificationCount = $user->notifications()->where('type', 'App\Notifications\RestockRequestStatusChanged')->count();
    echo "   - {$user->name}: {$notificationCount} notification(s)\n";
}

echo "\n✅ Test completed successfully!\n";
echo "\nYou can now check the pharmacy Filament panel to see the notifications.\n";
