<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\CarModel;
use App\Models\Color;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {

        $admin = User::updateOrCreate(
            ['email' => 'admin@martinscarros.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
                'is_admin' => true
            ]
        );

        $brandRecords = collect(['Toyota', 'Honda', 'Chevrolet', 'Volkswagen'])
            ->mapWithKeys(fn($name) => [$name => Brand::firstOrCreate(['name' => $name])]);


        $origamiColors = [
            'Red',
            'Black',
            'White',
            'Gray',
            'Blue',
            'Pink',
        ];

        $colorRecords = collect($origamiColors)
            ->mapWithKeys(fn($name) => [$name => Color::firstOrCreate(['name' => $name])]);


        $modelRecords = collect([
            ['brand' => 'Toyota', 'name' => 'Corolla'],
            ['brand' => 'Toyota', 'name' => 'Yaris'],
            ['brand' => 'Honda', 'name' => 'Civic'],
            ['brand' => 'Honda', 'name' => 'HR-V'],
            ['brand' => 'Chevrolet', 'name' => 'Onix'],
            ['brand' => 'Chevrolet', 'name' => 'Tracker'],
            ['brand' => 'Volkswagen', 'name' => 'T-Cross'],
            ['brand' => 'Volkswagen', 'name' => 'Polo'],
        ])->mapWithKeys(function ($model) use ($brandRecords) {
            return [
                $model['name'] => CarModel::firstOrCreate([
                    'brand_id' => $brandRecords[$model['brand']]->id,
                    'name' => $model['name'],
                ])
            ];
        });


        $vehicles = [
            [
                'title' => 'Toyota Corolla Altis Hybrid',
                'brand' => 'Toyota',
                'model' => 'Corolla',
                'color' => 'Gray',
                'year' => 2023,
                'mileage' => 12000,
                'price' => 189900,
                'description' =>
                'Sedã híbrido completo com Toyota Safety Sense, multimídia e revisões em concessionária.',
                'photos' => [

                    'imagens/vehicle/AltisF.jpeg',
                    'imagens/vehicle/AltisL.jpeg',
                    'imagens/vehicle/AltisT.jpg',
                ],
            ],
            [
                'title' => 'Honda HR-V Touring Turbo',
                'brand' => 'Honda',
                'model' => 'HR-V',
                'color' => 'White',
                'year' => 2022,
                'mileage' => 18500,
                'price' => 214500,
                'description' =>
                'SUV turbo com teto panorâmico, bancos em couro e Honda Sensing.',
                'photos' => [

                    'imagens/vehicle/hrv.jpg',
                    'imagens/vehicle/HrvL.webp',
                    'imagens/vehicle/HrvT.webp',
                ],
            ],
            [
                'title' => 'Chevrolet Onix Premier 1.0 Turbo',
                'brand' => 'Chevrolet',
                'model' => 'Onix',
                'color' => 'Black',
                'year' => 2021,
                'mileage' => 34000,
                'price' => 89900,
                'description' =>
                'Versão topo, Wi-Fi a bordo, 8 airbags e pacote RS.',
                'photos' => [

                    'imagens/vehicle/OnixP.jpeg',
                    'imagens/vehicle/OnixL.jpeg',
                    'imagens/vehicle/OnixT.jpeg',
                ],
            ],
            [
                'title' => 'Volkswagen T-Cross Highline 250 TSI',
                'brand' => 'Volkswagen',
                'model' => 'T-Cross',
                'color' => 'Red',
                'year' => 2024,
                'mileage' => 8500,
                'price' => 169900,
                'description' =>
                'SUV TSI com pacote tecnológico completo e painel digital.',
                'photos' => [

                    'imagens/vehicle/t-cross-P.webp',
                    'imagens/vehicle/t-cross-L.jpeg',
                    'imagens/vehicle/t-cross-T.jpeg',
                ],
            ],
        ];


        foreach ($vehicles as $data) {
            $photos = collect($data['photos'])->unique()->values();

            if ($photos->count() < 3) continue;

            $vehicle = Vehicle::updateOrCreate(
                ['title' => $data['title']],
                [
                    'brand_id' => $brandRecords[$data['brand']]->id,
                    'car_model_id' => $modelRecords[$data['model']]->id,
                    'color_id' => $colorRecords[$data['color']]->id,
                    'year' => $data['year'],
                    'mileage' => $data['mileage'],
                    'price' => $data['price'],
                    'main_photo_url' => $photos->first(),
                    'description' => $data['description'],
                ]
            );

            $vehicle->photos()->delete();

            $photos->each(function ($url, $index) use ($vehicle) {
                $vehicle->photos()->create([
                    'url' => $url,
                    'is_primary' => $index === 0,
                ]);
            });
        }

        $this->command?->info("Administrador: {$admin->email} | Senha: admin123");
    }
}
