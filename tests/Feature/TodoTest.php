<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Tugas;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TodoTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_bisa_melihat_daftar_tugas()
    {
        Tugas::factory()->count(3)->create();

        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_user_bisa_menambah_tugas()
    {
        $response = $this->post('/tugas', [

            'judul' => 'Belajar Laravel',

            'deskripsi' => 'Belajar TDD',

            'deadline' => '2026-06-14'
        ]);

        $response->assertRedirect('/');

        $this->assertDatabaseHas('tugas', [

            'judul' => 'Belajar Laravel'
        ]);
    }

    public function test_user_bisa_menyelesaikan_tugas()
    {
        $tugas = Tugas::factory()->create();

        $response = $this->put('/tugas/'.$tugas->id.'/selesai');

        $response->assertRedirect('/');

        $this->assertDatabaseHas('tugas', [

            'id' => $tugas->id,

            'selesai' => true
        ]);
    }

    public function test_user_bisa_menghapus_tugas()
    {
        $tugas = Tugas::factory()->create();

        $response = $this->delete('/tugas/'.$tugas->id);

        $response->assertRedirect('/');

        $this->assertDatabaseMissing('tugas', [

            'id' => $tugas->id
        ]);
    }

    public function test_user_bisa_update_tugas()
    {
        $tugas = Tugas::factory()->create();

        $response = $this->put('/tugas/'.$tugas->id, [

            'judul' => 'Judul Baru',

            'deskripsi' => 'Deskripsi Baru',

            'deadline' => '2026-06-20'
        ]);

        $response->assertRedirect('/');

        $this->assertDatabaseHas('tugas', [

            'judul' => 'Judul Baru'
        ]);
    }
}
