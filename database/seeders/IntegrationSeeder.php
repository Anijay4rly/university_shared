<?php

namespace Database\Seeders;

use App\Models\Integration;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IntegrationSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $integrations = [
            [
                'name'         => 'CSEE Exam Results',
                'type'         => 'csee',
                'endpoint_url' => 'https://api.necta.go.tz/csee/results',
                'api_key'      => 'csee_api_key_placeholder',
                'api_secret'   => 'csee_api_secret_placeholder',
                'config'       => ['control_number_prefix' => 'CSEE', 'timeout' => 30],
                'is_active'    => true,
            ],
            [
                'name'         => 'ASCEE Exam Results',
                'type'         => 'ascee',
                'endpoint_url' => 'https://api.necta.go.tz/ascee/results',
                'api_key'      => 'ascee_api_key_placeholder',
                'api_secret'   => 'ascee_api_secret_placeholder',
                'config'       => ['control_number_prefix' => 'ASCEE', 'timeout' => 30],
                'is_active'    => true,
            ],
            [
                'name'         => 'Selcom Payments',
                'type'         => 'selcom',
                'endpoint_url' => 'https://api.selcom.co.tz/payments',
                'api_key'      => 'selcom_api_key_placeholder',
                'api_secret'   => 'selcom_api_secret_placeholder',
                'config'       => ['control_number_prefix' => 'SELCOM', 'timeout' => 30],
                'is_active'    => true,
            ],
            [
                'name'         => 'SMS Gateway',
                'type'         => 'sms',
                'endpoint_url' => 'https://api.smsgateway.local/send',
                'api_key'      => 'sms_api_key_placeholder',
                'api_secret'   => 'sms_api_secret_placeholder',
                'config'       => ['sender_id' => 'UNIVERSITY', 'timeout' => 15],
                'is_active'    => false,
            ],
            [
                'name'         => 'Banking / Payments Gateway',
                'type'         => 'banking',
                'endpoint_url' => 'https://api.bank.local/payments',
                'api_key'      => 'bank_api_key_placeholder',
                'api_secret'   => 'bank_api_secret_placeholder',
                'config'       => ['control_number_prefix' => 'PAY', 'timeout' => 30],
                'is_active'    => false,
            ],
        ];

        foreach ($integrations as $integration) {
            Integration::updateOrCreate(['name' => $integration['name']], $integration);
        }
    }
}
