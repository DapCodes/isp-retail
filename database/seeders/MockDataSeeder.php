<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerNotification;
use App\Models\CustomerService;
use App\Models\InternetPackage;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\PaymentGatewayLog;
use App\Models\Radacct;
use App\Models\Radcheck;
use App\Models\Radgroupcheck;
use App\Models\Radgroupreply;
use App\Models\Radpostauth;
use App\Models\Radreply;
use App\Models\Radusergroup;
use App\Models\TicketSupport;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MockDataSeeder extends Seeder
{
    public function run(): void
    {
        $users = $this->seedUsers();
        $packages = $this->seedInternetPackages();
        $customers = $this->seedCustomers();
        $services = $this->seedCustomerServices($customers, $packages);
        $invoices = $this->seedInvoicesAndItems($customers, $services);
        $this->seedPaymentsAndLogs($invoices);
        $this->seedCustomerNotifications($customers);
        $this->seedTicketSupports($customers);
        $this->seedRadius($services);

        $this->command->info('MockDataSeeder selesai: '
            .count($users).' users, '
            .count($customers).' customers, '
            .count($packages).' packages, '
            .count($services).' services, '
            .count($invoices).' invoices.');
    }

    private function seedUsers(): array
    {
        $users = [
            ['name' => 'Super Admin', 'email' => 'superadmin@ispbilling.test', 'role' => 'super_admin'],
            ['name' => 'Admin Operasional', 'email' => 'admin@ispbilling.test', 'role' => 'admin'],
            ['name' => 'Finance Officer', 'email' => 'finance@ispbilling.test', 'role' => 'finance'],
            ['name' => 'NOC Engineer', 'email' => 'noc@ispbilling.test', 'role' => 'noc'],
            ['name' => 'Customer Demo', 'email' => 'customer@ispbilling.test', 'role' => 'customer'],
        ];

        $created = [];

        foreach ($users as $user) {
            $created[] = User::firstOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'role' => $user['role'],
                ]
            );
        }

        return $created;
    }

    private function seedInternetPackages(): array
    {
        $packages = [
            ['package_name' => 'Paket 10 Mbps', 'download_speed' => 10, 'upload_speed' => 10, 'price' => 150000, 'radius_profile' => 'PROFILE_10M'],
            ['package_name' => 'Paket 20 Mbps', 'download_speed' => 20, 'upload_speed' => 20, 'price' => 250000, 'radius_profile' => 'PROFILE_20M'],
            ['package_name' => 'Paket 50 Mbps', 'download_speed' => 50, 'upload_speed' => 50, 'price' => 450000, 'radius_profile' => 'PROFILE_50M'],
            ['package_name' => 'Paket 100 Mbps', 'download_speed' => 100, 'upload_speed' => 100, 'price' => 750000, 'radius_profile' => 'PROFILE_100M'],
        ];

        $created = [];

        foreach ($packages as $package) {
            $created[] = InternetPackage::firstOrCreate(
                ['package_name' => $package['package_name']],
                $package
            );
        }

        return $created;
    }

    private function seedCustomers(): array
    {
        $statuses = ['active', 'active', 'active', 'suspended', 'terminated'];
        $customers = [];

        for ($i = 1; $i <= 25; $i++) {
            $code = 'ISP'.str_pad($i, 4, '0', STR_PAD_LEFT);

            $customers[] = Customer::firstOrCreate(
                ['customer_code' => $code],
                [
                    'name' => fake()->name(),
                    'email' => fake()->unique()->safeEmail(),
                    'phone' => '08'.fake()->numerify('##########'),
                    'address' => fake()->address(),
                    'latitude' => fake()->latitude(-7.0, -6.8),
                    'longitude' => fake()->longitude(107.5, 107.7),
                    'activation_date' => fake()->dateTimeBetween('-2 years', '-1 month'),
                    'status' => fake()->randomElement($statuses),
                ]
            );
        }

        return $customers;
    }

    private function seedCustomerServices(array $customers, array $packages): array
    {
        $services = [];
        $counter = 1;

        foreach ($customers as $customer) {
            $package = fake()->randomElement($packages);
            $username = $customer->customer_code;

            $services[] = CustomerService::firstOrCreate(
                ['username' => $username],
                [
                    'customer_id' => $customer->id,
                    'package_id' => $package->id,
                    'password' => Str::random(8),
                    'service_status' => $customer->status === 'terminated' ? 'terminated'
                        : ($customer->status === 'suspended' ? 'suspended' : 'active'),
                    'start_date' => $customer->activation_date,
                    'due_date' => Carbon::now()->addDays(fake()->numberBetween(-10, 20)),
                ]
            );

            $counter++;
        }

        return $services;
    }

    private function seedInvoicesAndItems(array $customers, array $services): array
    {
        $invoices = [];
        $invoiceCounter = 1;

        foreach ($customers as $index => $customer) {
            $service = $services[$index];
            $package = InternetPackage::find($service->package_id);

            foreach (range(0, 2) as $monthOffset) {
                $period = Carbon::now()->subMonths($monthOffset);
                $invoiceNumber = 'INV-'.$period->format('Ym').'-'.str_pad($invoiceCounter, 3, '0', STR_PAD_LEFT);

                $status = match (true) {
                    $monthOffset === 0 && $customer->status === 'suspended' => 'overdue',
                    $monthOffset === 0 && $customer->status === 'terminated' => 'cancelled',
                    $monthOffset === 0 => fake()->randomElement(['unpaid', 'paid']),
                    default => 'paid',
                };

                $invoice = Invoice::firstOrCreate(
                    ['invoice_number' => $invoiceNumber],
                    [
                        'customer_id' => $customer->id,
                        'billing_period' => $period->format('F Y'),
                        'amount' => $package->price,
                        'due_date' => $period->copy()->addDays(10),
                        'status' => $status,
                    ]
                );

                InvoiceItem::firstOrCreate(
                    ['invoice_id' => $invoice->id, 'description' => $package->package_name],
                    [
                        'qty' => 1,
                        'price' => $package->price,
                        'subtotal' => $package->price,
                    ]
                );

                $invoices[] = $invoice;
                $invoiceCounter++;
            }
        }

        return $invoices;
    }

    private function seedPaymentsAndLogs(array $invoices): void
    {
        $gateways = ['midtrans', 'xendit', 'doku', 'tripay'];

        foreach ($invoices as $invoice) {
            if ($invoice->status !== 'paid') {
                continue;
            }

            $gateway = fake()->randomElement($gateways);
            $transactionId = strtoupper(Str::random(12));

            $payment = Payment::firstOrCreate(
                ['invoice_id' => $invoice->id, 'transaction_id' => $transactionId],
                [
                    'payment_gateway' => $gateway,
                    'amount' => $invoice->amount,
                    'paid_at' => Carbon::parse($invoice->due_date)->subDays(fake()->numberBetween(0, 5)),
                    'status' => 'success',
                ]
            );

            PaymentGatewayLog::create([
                'gateway' => $gateway,
                'payload' => json_encode([
                    'order_id' => $transactionId,
                    'invoice_number' => $invoice->invoice_number,
                    'amount' => (string) $invoice->amount,
                ]),
                'response' => json_encode([
                    'status_code' => '200',
                    'transaction_status' => 'settlement',
                    'payment_type' => fake()->randomElement(['bank_transfer', 'qris', 'gopay', 'credit_card']),
                ]),
            ]);
        }
    }

    private function seedCustomerNotifications(array $customers): void
    {
        $channels = ['WA', 'EMAIL', 'SMS'];
        $messages = [
            'Tagihan bulan ini telah terbit, silakan lakukan pembayaran sebelum jatuh tempo.',
            'Pembayaran Anda telah kami terima, terima kasih.',
            'Layanan internet Anda akan diisolir karena tagihan belum dibayar.',
            'Selamat, layanan internet Anda telah aktif kembali.',
        ];

        foreach ($customers as $customer) {
            foreach (range(1, fake()->numberBetween(1, 3)) as $ignored) {
                CustomerNotification::create([
                    'customer_id' => $customer->id,
                    'channel' => fake()->randomElement($channels),
                    'message' => fake()->randomElement($messages),
                    'status' => fake()->randomElement(['sent', 'failed', 'pending']),
                    'sent_at' => fake()->dateTimeBetween('-2 months', 'now'),
                ]);
            }
        }
    }

    private function seedTicketSupports(array $customers): void
    {
        $subjects = [
            'Internet sering putus-putus',
            'Kecepatan internet tidak sesuai paket',
            'Tidak bisa login ke customer portal',
            'Permintaan upgrade paket internet',
            'Perangkat ONT rusak',
        ];

        foreach (fake()->randomElements($customers, 15) as $customer) {
            TicketSupport::create([
                'customer_id' => $customer->id,
                'subject' => fake()->randomElement($subjects),
                'description' => fake()->paragraph(),
                'status' => fake()->randomElement(['open', 'in_progress', 'closed']),
                'priority' => fake()->randomElement(['low', 'medium', 'high']),
            ]);
        }
    }

    private function seedRadius(array $services): void
    {
        // Seed group checks and replies for all internet package profiles
        $packages = InternetPackage::all();

        foreach ($packages as $package) {
            if (! $package->radius_profile) {
                continue;
            }

            // Limit simultaneous login
            Radgroupcheck::firstOrCreate(
                [
                    'groupname' => $package->radius_profile,
                    'attribute' => 'Simultaneous-Use',
                ],
                [
                    'op' => ':=',
                    'value' => '1',
                ]
            );

            // MikroTik bandwidth profile
            Radgroupreply::firstOrCreate(
                [
                    'groupname' => $package->radius_profile,
                    'attribute' => 'Mikrotik-Rate-Limit',
                ],
                [
                    'op' => ':=',
                    'value' => $package->download_speed.'M/'.$package->upload_speed.'M',
                ]
            );
        }

        foreach ($services as $service) {

            $package = InternetPackage::find($service->package_id);

            if (! $package) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | RADCHECK
            |--------------------------------------------------------------------------
            | Password authentication
            | FreeRADIUS expects := not ==
            |
            */
            Radcheck::firstOrCreate(
                [
                    'username' => $service->username,
                    'attribute' => 'Cleartext-Password',
                ],
                [
                    'op' => ':=',
                    'value' => $service->password,
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | RADREPLY
            |--------------------------------------------------------------------------
            | User specific reply attribute
            |--------------------------------------------------------------------------
            */
            Radreply::firstOrCreate(
                [
                    'username' => $service->username,
                    'attribute' => 'Mikrotik-Rate-Limit',
                ],
                [
                    'op' => ':=',
                    'value' => $package->download_speed.'M/'.$package->upload_speed.'M',
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | RADUSERGROUP
            |--------------------------------------------------------------------------
            | Attach user to package profile
            |--------------------------------------------------------------------------
            */
            if ($package->radius_profile) {

                Radusergroup::firstOrCreate(
                    [
                        'username' => $service->username,
                        'groupname' => $package->radius_profile,
                    ],
                    [
                        'priority' => 1,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Only generate accounting for active users
            |--------------------------------------------------------------------------
            */
            if ($service->service_status !== 'active') {
                continue;
            }

            foreach (range(1, fake()->numberBetween(2, 5)) as $ignored) {

                $start = fake()->dateTimeBetween('-1 month', '-1 day');

                $stop = (clone $start)
                    ->modify('+'.fake()->numberBetween(30, 480).' minutes');

                Radacct::create([
                    'acctsessionid' => Str::random(16),
                    'acctuniqueid' => Str::random(20),
                    'username' => $service->username,

                    'nasipaddress' => '10.10.'.
                        fake()->numberBetween(0, 255).'.'.
                        fake()->numberBetween(1, 254),

                    'nasportid' => fake()->numberBetween(1, 48),

                    'acctstarttime' => $start,
                    'acctupdatetime' => $stop,
                    'acctstoptime' => $stop,

                    'acctsessiontime' => $stop->getTimestamp() -
                        $start->getTimestamp(),

                    'acctinputoctets' => fake()->numberBetween(1000000, 500000000),

                    'acctoutputoctets' => fake()->numberBetween(1000000, 500000000),

                    'calledstationid' => 'NAS-01',
                    'callingstationid' => $service->username,

                    'acctterminatecause' => fake()->randomElement([
                        'User-Request',
                        'Idle-Timeout',
                        'NAS-Reboot',
                    ]),

                    'framedipaddress' => '172.16.'.
                        fake()->numberBetween(0, 255).
                        '.'.
                        fake()->numberBetween(1, 254),

                    'realm' => 'isp.test',
                    'nasporttype' => 'Ethernet',
                    'acctauthentic' => 'RADIUS',

                    'connectinfo_start' => $package->download_speed.'Mbps',

                    'connectinfo_stop' => $package->download_speed.'Mbps',

                    'servicetype' => 'Framed-User',
                    'framedprotocol' => 'PPPoE',

                    'framedipv6address' => '2001:db8::'.fake()->numberBetween(1, 999),

                    'framedipv6prefix' => '2001:db8:abc::/64',

                    'framedinterfaceid' => '0000:0000:0000:0001',

                    'delegatedipv6prefix' => '2001:db8:def::/56',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Active session simulation
            |--------------------------------------------------------------------------
            */
            if (fake()->boolean(60)) {

                $start = fake()->dateTimeBetween('-6 hours', 'now');

                Radacct::create([
                    'acctsessionid' => Str::random(16),
                    'acctuniqueid' => Str::random(20),

                    'username' => $service->username,

                    'nasipaddress' => '10.10.'.
                        fake()->numberBetween(0, 255).
                        '.'.
                        fake()->numberBetween(1, 254),

                    'nasportid' => fake()->numberBetween(1, 48),

                    'acctstarttime' => $start,
                    'acctupdatetime' => now(),

                    'acctstoptime' => null,

                    'acctsessiontime' => now()->getTimestamp() -
                        $start->getTimestamp(),

                    'acctinputoctets' => fake()->numberBetween(5000000, 2000000000),

                    'acctoutputoctets' => fake()->numberBetween(5000000, 3000000000),

                    'calledstationid' => 'NAS-01',

                    'callingstationid' => $service->username,

                    'acctterminatecause' => '',

                    'framedipaddress' => '172.16.'.
                        fake()->numberBetween(0, 255).
                        '.'.
                        fake()->numberBetween(1, 254),

                    'realm' => 'isp.test',
                    'nasporttype' => 'Ethernet',
                    'acctauthentic' => 'RADIUS',

                    'connectinfo_start' => $package->download_speed.'Mbps',

                    'connectinfo_stop' => '',

                    'servicetype' => 'Framed-User',
                    'framedprotocol' => 'PPPoE',

                    'framedipv6address' => '2001:db8::'.fake()->numberBetween(1, 999),

                    'framedipv6prefix' => '2001:db8:abc::/64',

                    'framedinterfaceid' => '0000:0000:0000:0001',

                    'delegatedipv6prefix' => '2001:db8:def::/56',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Authentication log
            |--------------------------------------------------------------------------
            */
            Radpostauth::create([
                'username' => $service->username,
                'pass' => $service->password,

                'reply' => $service->service_status === 'active'
                        ? 'Access-Accept'
                        : 'Access-Reject',

                'authdate' => fake()->dateTimeBetween('-1 month','now'),
            ]);
        }
    }
}
