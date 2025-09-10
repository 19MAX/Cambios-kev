<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CertificatesConfigSeeder extends Seeder
{
    public function run()
    {
        $configData = [
            [
                'key' => 'company_name',
                'value' => 'Tu Empresa',
                'description' => 'Nombre de la empresa para certificados',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'key' => 'company_logo',
                'value' => '',
                'description' => 'Logo de la empresa para certificados',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'key' => 'primary_color',
                'value' => '#2563eb',
                'description' => 'Color primario para certificados',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'key' => 'secondary_color',
                'value' => '#1e40af',
                'description' => 'Color secundario para certificados',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $configModel = new \App\Models\ConfigModel();

        foreach ($configData as $config) {
            // Verificar si ya existe
            $existing = $configModel->where('key', $config['key'])->first();
            if (!$existing) {
                $configModel->insert($config);
            }
        }
    }
}
