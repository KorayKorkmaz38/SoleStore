<?php

namespace Database\Seeders;

use App\Models\Sneaker;
use Illuminate\Database\Seeder;

class SneakerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * brand_id verwijst naar een merk uit de BrandSeeder:
     * 1 = Nike, 2 = Adidas, 3 = Puma, 4 = Reebok, 5 = New Balance.
     */
    public function run(): void
    {
        Sneaker::create(['name' => 'Air Max 1', 'colorway' => 'White/University Red', 'release_year' => 1987, 'description' => 'De eerste sneaker met zichtbare Air.', 'brand_id' => 1]);
        Sneaker::create(['name' => 'Air Force 1', 'colorway' => 'Triple White', 'release_year' => 1982, 'description' => 'Een klassieker die nooit uit de mode raakt.', 'brand_id' => 1]);
        Sneaker::create(['name' => 'Samba', 'colorway' => 'Black/White Gum', 'release_year' => 1950, 'description' => 'Oorspronkelijk gemaakt om op ijs te voetballen.', 'brand_id' => 2]);
        Sneaker::create(['name' => 'Superstar', 'colorway' => 'White/Black', 'release_year' => 1969, 'description' => 'Herkenbaar aan de rubberen neus.', 'brand_id' => 2]);
        Sneaker::create(['name' => 'Suede Classic', 'colorway' => 'Black/White', 'release_year' => 1968, 'description' => 'Gemaakt van suède, vandaar de naam.', 'brand_id' => 3]);
        Sneaker::create(['name' => 'Palermo', 'colorway' => 'Green/Gum', 'release_year' => 1980, 'description' => null, 'brand_id' => 3]);
        Sneaker::create(['name' => 'Club C 85', 'colorway' => 'White/Green', 'release_year' => 1985, 'description' => 'Oorspronkelijk een tennisschoen.', 'brand_id' => 4]);
        Sneaker::create(['name' => 'Classic Leather', 'colorway' => 'White/Gum', 'release_year' => 1983, 'description' => null, 'brand_id' => 4]);
        Sneaker::create(['name' => '550', 'colorway' => 'White/Green', 'release_year' => 1989, 'description' => 'Een basketbalschoen die weer populair werd.', 'brand_id' => 5]);
        Sneaker::create(['name' => '990v6', 'colorway' => 'Grey', 'release_year' => 2022, 'description' => 'Het nieuwste model uit de 990-serie.', 'brand_id' => 5]);
    }
}
