<?php

namespace Database\Seeders;

use App\Enums\ClientStatus;
use App\Enums\CommunicationDirection;
use App\Enums\DealStatus;
use App\Enums\LeadStatus;
use App\Enums\NotificationType;
use App\Enums\TaskPriority;
use App\Enums\UserRole;
use App\Models\Client;
use App\Models\Communication;
use App\Models\CrmNotification;
use App\Models\Deal;
use App\Models\DealContract;
use App\Models\Lead;
use App\Models\Note;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@crmplus.com',
            'password' => Hash::make('password'),
            'role' => UserRole::Admin,
            'currency' => 'USD',
            'theme' => 'system',
        ]);

        $demoUser = User::create([
            'name' => 'Demo User',
            'email' => 'user@crmplus.com',
            'password' => Hash::make('password'),
            'role' => UserRole::User,
        ]);

        $clientsData = [
            ['John', 'Smith', '+1 (555) 123-4567', 'john.smith@email.com', '123 Main St, New York, NY 10001', 'VIP customer, prefers email communication', ClientStatus::Active, '2024-01-15', 40.7128, -74.0060],
            ['Sarah', 'Johnson', '+1 (555) 234-5678', 'sarah.j@company.com', '456 Oak Ave, Los Angeles, CA 90001', 'Interested in premium services', ClientStatus::Active, '2024-02-20', 34.0522, -118.2437],
            ['Michael', 'Williams', '+1 (555) 345-6789', 'mike.w@business.org', '789 Pine Rd, Chicago, IL 60601', 'Annual contract renewal in March', ClientStatus::Pending, '2024-03-10', 41.8781, -87.6298],
            ['Emily', 'Brown', '+1 (555) 456-7890', 'emily.brown@corp.net', '321 Elm St, Houston, TX 77001', 'Referred by John Smith', ClientStatus::Active, '2024-04-05', 29.7604, -95.3698],
            ['David', 'Lee', '+1 (555) 567-8901', 'david.lee@startup.io', '654 Maple Dr, San Francisco, CA 94101', 'Tech startup founder', ClientStatus::Inactive, '2024-05-12', 37.7749, -122.4194],
        ];

        $clients = collect($clientsData)->map(fn ($row) => Client::create([
            'user_id' => $admin->id,
            'first_name' => $row[0],
            'last_name' => $row[1],
            'phone' => $row[2],
            'email' => $row[3],
            'address' => $row[4],
            'notes' => $row[5],
            'status' => $row[6],
            'created_at' => $row[7],
            'updated_at' => $row[7],
            'latitude' => $row[8],
            'longitude' => $row[9],
        ]));

        $leadsData = [
            ['Alex', 'Thompson', '+1 (555) 111-2222', 'alex.t@prospect.com', 'Tech Solutions Inc', LeadStatus::New, 'Website', '2024-06-01'],
            ['Lisa', 'Anderson', '+1 (555) 222-3333', 'lisa.a@enterprise.net', 'Global Enterprises', LeadStatus::Contacted, 'LinkedIn', '2024-06-05'],
            ['Robert', 'Martinez', '+1 (555) 333-4444', 'robert.m@startup.co', 'Innovation Labs', LeadStatus::Interested, 'Referral', '2024-06-10'],
            ['Jennifer', 'Garcia', '+1 (555) 444-5555', 'jen.g@business.org', 'Business Corp', LeadStatus::Converted, 'Trade Show', '2024-06-15'],
        ];

        foreach ($leadsData as $row) {
            Lead::create([
                'user_id' => $admin->id,
                'first_name' => $row[0],
                'last_name' => $row[1],
                'phone' => $row[2],
                'email' => $row[3],
                'company' => $row[4],
                'status' => $row[5],
                'source' => $row[6],
                'created_at' => $row[7],
                'updated_at' => $row[7],
            ]);
        }

        $dealsData = [
            ['Enterprise Software Package', 0, 45000, DealStatus::Won, '2024-05-01'],
            ['Annual Consulting Contract', 1, 75000, DealStatus::Negotiation, '2024-05-15'],
            ['Cloud Migration Project', 2, 32000, DealStatus::Proposal, '2024-06-01'],
            ['Marketing Automation Suite', 3, 18500, DealStatus::Won, '2024-06-10'],
            ['Data Analytics Platform', 4, 55000, DealStatus::Lost, '2024-06-20'],
        ];

        $deals = collect($dealsData)->map(function ($row) use ($admin, $clients) {
            return Deal::create([
                'user_id' => $admin->id,
                'client_id' => $clients[$row[1]]->id,
                'name' => $row[0],
                'value' => $row[2],
                'status' => $row[3],
                'created_at' => $row[4],
                'updated_at' => $row[4],
            ]);
        });

        $tasksData = [
            ['Follow up with John Smith', 'Alice Cooper', '2024-06-25 10:00:00', TaskPriority::High, 'Discuss contract renewal terms', false, '2024-06-20'],
            ['Prepare proposal for Sarah', 'Bob Wilson', '2024-06-26 14:00:00', TaskPriority::Medium, 'Create detailed pricing breakdown', false, '2024-06-21'],
            ['Send welcome package', 'Alice Cooper', '2024-06-27 09:00:00', TaskPriority::Low, 'New client onboarding materials', true, '2024-06-22'],
            ['Schedule demo call', 'Carol Davis', '2024-06-28 15:30:00', TaskPriority::High, 'Product demonstration for potential client', false, '2024-06-23'],
        ];

        foreach ($tasksData as $row) {
            Task::create([
                'user_id' => $admin->id,
                'title' => $row[0],
                'assigned_to' => $row[1],
                'date_time' => $row[2],
                'priority' => $row[3],
                'description' => $row[4],
                'completed' => $row[5],
                'created_at' => $row[6],
                'updated_at' => $row[6],
            ]);
        }

        $notesData = [
            ['Contract renewal discussion', 'Client expressed interest in renewing the annual contract with upgraded features.', 0, 0],
            ['Initial meeting notes', 'Positive first meeting. Client needs a demo of the analytics module.', 1, 1],
            ['Pricing feedback', 'Client requested a 10% discount on the cloud migration project.', 2, 2],
            ['Onboarding complete', 'Welcome package sent and onboarding call scheduled.', 3, 3],
        ];

        foreach ($notesData as $row) {
            Note::create([
                'user_id' => $admin->id,
                'client_id' => $clients[$row[2]]->id,
                'deal_id' => $deals[$row[3]]->id,
                'title' => $row[0],
                'content' => $row[1],
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now()->subDays(rand(1, 30)),
            ]);
        }

        $communicationsData = [
            [0, CommunicationDirection::Sent, 'Welcome to CRMPlus', 'Thank you for choosing our services. We look forward to working with you.', true],
            [0, CommunicationDirection::Received, 'Re: Welcome to CRMPlus', 'Thank you! We are excited to get started with the enterprise package.', false],
            [1, CommunicationDirection::Sent, 'Proposal for Premium Services', 'Please find attached our proposal for the premium services package discussed last week.', true],
            [1, CommunicationDirection::Received, 'Questions about the proposal', 'Could you clarify the pricing tiers and implementation timeline?', false],
            [2, CommunicationDirection::Sent, 'Contract Renewal Reminder', 'Your annual contract is up for renewal in March. Let us schedule a call to discuss terms.', true],
        ];

        foreach ($communicationsData as $row) {
            $client = $clients[$row[0]];
            $direction = $row[1];

            Communication::create([
                'user_id' => $admin->id,
                'client_id' => $client->id,
                'direction' => $direction,
                'subject' => $row[2],
                'body' => $row[3],
                'from_email' => $direction === CommunicationDirection::Sent ? $admin->email : ($client->email ?? 'client@example.com'),
                'to_email' => $direction === CommunicationDirection::Sent ? ($client->email ?? 'client@example.com') : $admin->email,
                'read' => $row[4],
                'created_at' => now()->subDays(rand(1, 14)),
                'updated_at' => now()->subDays(rand(1, 14)),
            ]);
        }

        $contractFiles = [
            [0, 'enterprise-software-contract.pdf', 'Sample enterprise software agreement for John Smith.'],
            [1, 'consulting-agreement.pdf', 'Annual consulting contract draft for Sarah Johnson.'],
            [2, 'cloud-migration-scope.pdf', 'Cloud migration project scope document.'],
        ];

        foreach ($contractFiles as [$dealIndex, $filename, $content]) {
            $deal = $deals[$dealIndex];
            $path = 'contracts/'.$deal->id.'/'.$filename;
            Storage::disk('public')->put($path, $content);

            DealContract::create([
                'deal_id' => $deal->id,
                'user_id' => $admin->id,
                'original_name' => $filename,
                'file_path' => $path,
                'mime_type' => 'application/pdf',
                'file_size' => strlen($content),
            ]);
        }

        $notificationsData = [
            ['New message from John Smith', 'Re: Welcome to CRMPlus', NotificationType::Info, false, '2024-06-25 09:30:00'],
            ['Deal Won', 'Enterprise Software Package deal closed successfully', NotificationType::Success, false, '2024-06-24 16:00:00'],
            ['Task Due Soon', 'Follow up with John Smith is due tomorrow', NotificationType::Warning, true, '2024-06-24 10:00:00'],
            ['Meeting Reminder', 'Team sync in 30 minutes', NotificationType::Info, true, '2024-06-23 14:30:00'],
        ];

        foreach ($notificationsData as $row) {
            CrmNotification::create([
                'user_id' => $admin->id,
                'title' => $row[0],
                'message' => $row[1],
                'type' => $row[2],
                'read' => $row[3],
                'created_at' => $row[4],
                'updated_at' => $row[4],
            ]);
        }
    }
}
