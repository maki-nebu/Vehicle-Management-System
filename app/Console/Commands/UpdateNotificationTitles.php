<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Notification;

class UpdateNotificationTitles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:update-titles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update missing titles for existing notifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Updating notification titles...');
        
        // Get notifications without titles
        $notifications = Notification::whereNull('title')
            ->orWhere('title', '')
            ->get();
            
        $updated = 0;
        
        foreach ($notifications as $notification) {
            $title = $this->generateTitleByType($notification->type, $notification->message);
            
            if ($title) {
                $notification->update(['title' => $title]);
                $updated++;
            }
        }
        
        $this->info("Updated {$updated} notification titles.");
        
        return Command::SUCCESS;
    }
    
    /**
     * Generate appropriate titles based on notification type
     */
    private function generateTitleByType($type, $message)
    {
        switch ($type) {
            case 'report_submitted':
                return 'New Report Submitted';
            case 'bureau_request':
                return 'Bureau Registration Request';
            case 'user_created':
                return 'New User Account Created';
            case 'complaint':
                return 'New Complaint Filed';
            case 'fuel_request':
                return 'Fuel Request Submitted';
            case 'trip_overdue':
                return 'Trip Time Exceeded';
            case 'approval':
                return 'Approval Required';
            case 'system':
                return 'System Notification';
            case 'request':
                return 'New Request Submitted';
            default:
                // Try to extract a title from the message
                if ($message) {
                    $words = explode(' ', $message);
                    $title = implode(' ', array_slice($words, 0, 4));
                    return ucfirst($title) . (count($words) > 4 ? '...' : '');
                }
                return 'System Notification';
        }
    }
}