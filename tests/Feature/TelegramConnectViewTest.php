<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\TelegramConnection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TelegramConnectViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_without_connection_sees_connect_card(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($student)->get(route('home'));

        $response->assertOk()
            ->assertSee('Notifikasi Telegram')
            ->assertSee('Hubungkan Telegram')
            ->assertDontSee('✅ Telegram sudah terhubung');
    }

    public function test_student_with_active_connection_sees_connected_card(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        TelegramConnection::create([
            'user_id' => $student->id,
            'telegram_chat_id' => '123456789',
            'is_active' => true,
        ]);

        $response = $this->actingAs($student)->get(route('home'));

        $response->assertOk()
            ->assertSee('✅ Telegram sudah terhubung')
            ->assertSee('Hubungkan ulang');
    }

    public function test_connect_page_loads_t_me_link_with_default_bot_username(): void
    {
        config(['services.telegram.bot_username' => 'Edunotify_UBBot']);

        $student = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($student)->get(route('telegram.connect'));

        $response->assertOk()
            ->assertSee('https://t.me/Edunotify_UBBot?start=');
    }

    public function test_lecturer_does_not_see_connect_card(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lecturer = User::factory()->create(['role' => 'lecturer']);

        $course = Course::create([
            'code' => 'IF101',
            'name' => 'Pemrograman Web',
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        $course->lecturers()->attach($lecturer->id);

        $response = $this->actingAs($lecturer)->get(route('home'));

        $response->assertOk()
            ->assertDontSee('Notifikasi Telegram')
            ->assertDontSee('Hubungkan Telegram');
    }
}
