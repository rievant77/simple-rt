<?php

namespace App\Console\Commands;

use App\Services\ReminderService;
use Illuminate\Console\Command;

class SendReminders extends Command
{
    protected $signature = 'reminders:send {--type= : Specific reminder type (tunggakan, surat, bantuan)}';

    protected $description = 'Send reminder notifications to users';

    public function handle(): int
    {
        $service = new ReminderService();
        $type = $this->option('type');

        if ($type) {
            $count = match ($type) {
                'tunggakan' => $service->generateTunggakanReminders(),
                'surat' => $service->generateSuratApprovalReminders(),
                'bantuan' => $service->generateBantuanExpiringReminders(),
                default => 0,
            };

            $this->info("Sent {$count} {$type} reminders.");
            return Command::SUCCESS;
        }

        $results = $service->runAllReminders();

        $this->info('Reminder Summary:');
        $this->table(
            ['Type', 'Notifications Sent'],
            collect($results)->map(fn($count, $type) => [$type, $count])->toArray()
        );

        return Command::SUCCESS;
    }
}
