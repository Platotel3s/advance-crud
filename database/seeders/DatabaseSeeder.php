<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Author;
use App\Models\Penerbit;
use App\Models\Tahun;
use App\Models\Buku;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user1 = User::create([
            'id' => 4,
            'username' => 'budi_member',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'role' => 'member',
        ]);
        $user2 = User::create([
            'username' => 'siti_member',
            'email' => 'siti@example.com',
            'password' => Hash::make('password123'),
            'role' => 'member',
        ]);
        $tahunBudi1 = Tahun::create(['tahun' => '2024', 'user_id' => $user1->id]);
        $tahunBudi2 = Tahun::create(['tahun' => '2026', 'user_id' => $user1->id]);
        $penerbitBudi1 = Penerbit::create(['nama_penerbit' => 'Erlangga', 'user_id' => $user1->id]);
        $penerbitBudi2 = Penerbit::create(['nama_penerbit' => 'Mizan', 'user_id' => $user1->id]);
        $authorBudi1 = Author::create(['nama_penulis' => 'Tere Liye', 'user_id' => $user1->id]);
        $authorBudi2 = Author::create(['nama_penulis' => 'Dee Lestari', 'user_id' => $user1->id]);
        $bukuBudi1 = Buku::create([
            'judul' => 'Uka-Uka Dunia Kuliah',
            'user_id' => $user1->id,
            'penerbit_id' => $penerbitBudi1->id,
            'tahun_id' => $tahunBudi1->id,
        ]);
        $bukuBudi1->penulis()->attach([$authorBudi1->id, $authorBudi2->id]);
        $tahunSiti = Tahun::create(['tahun' => '2025', 'user_id' => $user2->id]);
        $penerbitSiti = Penerbit::create(['nama_penerbit' => 'Gramedia', 'user_id' => $user2->id]);
        $authorSiti = Author::create(['nama_penulis' => 'Raditya Dika', 'user_id' => $user2->id]);
        $bukuSiti1 = Buku::create([
            'judul' => 'Koala Kumal',
            'user_id' => $user2->id,
            'penerbit_id' => $penerbitSiti->id,
            'tahun_id' => $tahunSiti->id,
        ]);
        $bukuSiti1->penulis()->attach([$authorSiti->id]);
    }
}
