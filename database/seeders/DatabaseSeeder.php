<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('partners')->insertOrIgnore([
            ['id' => 'c3et3nm5ft5zdhkp6an6kela1', 'name' => 'Gagana Resort', 'imageUrl' => 'uploads/partners/6a51cc40a95e7.png', 'createdAt' => '2026-07-11 10:16:20'],
            ['id' => 'c5ygpy1is43oozf8lvxgesavo', 'name' => 'INO Lanka Holdings PVT LTD', 'imageUrl' => 'uploads/partners/6a8d4a1d965e1.png', 'createdAt' => '2026-08-25 03:54:05'],
            ['id' => 'ce0u9q0f5h849o4c9fpr0s01e', 'name' => 'Saloon Asanka', 'imageUrl' => 'uploads/partners/6a8d4a60153e0.jpeg', 'createdAt' => '2026-08-25 03:55:12'],
            ['id' => 'chk0merwhpzedwihud3uxdiyw', 'name' => 'Nalin & Sons Holdings', 'imageUrl' => 'uploads/partners/6a8d4acf6d7c8.png', 'createdAt' => '2026-08-25 03:57:03'],
            ['id' => 'cw97gc80tgx6d6xvumfov1vrw', 'name' => 'SEO Campus Anuradhapura', 'imageUrl' => 'uploads/partners/6a8d4c2b58c16.png', 'createdAt' => '2026-08-25 04:02:51'],
        ]);

        DB::table('products')->insertOrIgnore([
            [
                'id' => 'c55zwl5f6j5nmtf656veid9iq',
                'name' => 'PURETEC Mobile POS',
                'description' => 'Mobile POS application for billing, sales tracking, inventory lookup, and reporting. Designed for small businesses and mobile sales operations.',
                'category' => 'POS',
                'price' => 'RS. 5000 /=',
                'imageUrl' => null,
                'driveFileId' => null,
                'createdAt' => '2026-07-11 03:32:33',
                'updatedAt' => '2026-07-11 03:36:19',
            ],
            [
                'id' => 'cfhe9l7zgw9lz8vfgs7q0qf02',
                'name' => 'PURETEC Digital Marketing Team',
                'description' => "Grow your business with PURETEC's professional digital marketing solutions. We help brands increase visibility, generate quality leads, and improve sales through strategic online marketing campaigns.\r\n\r\nOur Services:\r\n• Social Media Management\r\n• Facebook & Instagram Advertising\r\n• Google Ads (PPC)\r\n• SEO (Search Engine Optimization)\r\n• Content Creation & Graphic Design\r\n• Video Editing & Motion Graphics\r\n• Website Design & Development\r\n• Email Marketing\r\n• Brand Strategy & Consulting\r\n• Monthly Performance Reports",
                'category' => 'Digital Marketing',
                'price' => 'Contact for Pricing',
                'imageUrl' => 'uploads/cw9tnid26cgzzn3y_1783755360_0.png',
                'driveFileId' => null,
                'createdAt' => '2026-07-11 03:36:00',
                'updatedAt' => '2026-07-11 03:36:00',
            ],
            [
                'id' => 'co52sklvctjiqp7x6yko5w61n',
                'name' => 'PURETEC POS Online',
                'description' => 'Cloud-based Point of Sale system with sales, inventory management, customer management, reports, and remote access. Ideal for businesses that need online synchronization and multi-branch management.',
                'category' => 'POS',
                'price' => 'RS. 40 000 /=',
                'imageUrl' => 'uploads/c33ovdg5fa3m6yxm_1783754872_0.jpeg',
                'driveFileId' => null,
                'createdAt' => '2026-07-11 03:27:52',
                'updatedAt' => '2026-07-11 03:27:52',
            ],
            [
                'id' => 'cpq6avkjgq99f9ndjead9zyit',
                'name' => 'PURETEC POS Offline',
                'description' => 'Offline Point of Sale system with billing, inventory, customer management, and reporting. Works without an internet connection and is ideal for retail shops and supermarkets.',
                'category' => 'POS',
                'price' => 'RS. 70 000 /=',
                'imageUrl' => 'uploads/cwh6u02hb9s0o4ae_1783754973_0.jpeg',
                'driveFileId' => null,
                'createdAt' => '2026-07-11 03:29:33',
                'updatedAt' => '2026-07-11 03:30:30',
            ],
        ]);

        DB::table('product_images')->insertOrIgnore([
            ['id' => 'c10ebg3zdcq25xij4p3v46e19', 'productId' => 'co52sklvctjiqp7x6yko5w61n', 'imageUrl' => 'uploads/c548j1x0tuy41wn9_1783754872_2.jpeg', 'createdAt' => '2026-07-11 03:27:52'],
            ['id' => 'cc1rklc81xujlt8t5u9hq7ksw', 'productId' => 'cpq6avkjgq99f9ndjead9zyit', 'imageUrl' => 'uploads/cdsin3k3zxu5j9a6_1783754973_3.jpeg', 'createdAt' => '2026-07-11 03:29:33'],
            ['id' => 'cnvx9h8fhbrurp4m0ntlzytc6', 'productId' => 'cpq6avkjgq99f9ndjead9zyit', 'imageUrl' => 'uploads/c5ne8l6161apwtse_1783754973_2.jpeg', 'createdAt' => '2026-07-11 03:29:33'],
            ['id' => 'csaz5lzv057ij5nh7xiewia60', 'productId' => 'cpq6avkjgq99f9ndjead9zyit', 'imageUrl' => 'uploads/c81ohowmc914p61v_1783754973_1.jpeg', 'createdAt' => '2026-07-11 03:29:33'],
            ['id' => 'csxxv9fodyw20dtuandvqvwe9', 'productId' => 'co52sklvctjiqp7x6yko5w61n', 'imageUrl' => 'uploads/c3ntrs015cnebkq5_1783754872_1.jpeg', 'createdAt' => '2026-07-11 03:27:52'],
            ['id' => 'cvde5dvwvyjdvc4l23d2vvcqe', 'productId' => 'co52sklvctjiqp7x6yko5w61n', 'imageUrl' => 'uploads/cy1x1297iidftc99_1783754872_3.jpeg', 'createdAt' => '2026-07-11 03:27:52'],
        ]);
    }
}
