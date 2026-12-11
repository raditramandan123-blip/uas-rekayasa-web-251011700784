<?php

namespace Tests\Feature;

use App\Models\Agenda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgendaApplicationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => 'Admin123!',
            'role' => 'admin',
        ]);
    }

    public function test_public_homepage_can_be_opened_without_login(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Agenda Kegiatan');
    }

    public function test_admin_pages_require_login(): void
    {
        $this->get(route('admin.agendas.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->admin();

        $this->post(route('login.process'), [
            'username' => 'admin',
            'password' => 'Admin123!',
        ])->assertRedirect(route('admin.agendas.index'));

        $this->assertAuthenticated();

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_admin_can_create_view_update_and_delete_agenda(): void
    {
        $this->actingAs($this->admin());

        $payload = [
            'nama_kegiatan' => 'Seminar Teknologi',
            'tanggal_kegiatan' => '2026-12-20',
            'lokasi' => 'Auditorium Kampus',
            'penyelenggara' => 'BEM',
        ];

        $this->post(route('admin.agendas.store'), $payload)
            ->assertRedirect(route('admin.agendas.index'));

        $agenda = Agenda::firstOrFail();
        $this->assertDatabaseHas('agendas', ['nama_kegiatan' => 'Seminar Teknologi']);

        $this->get(route('admin.agendas.show', $agenda))
            ->assertOk()
            ->assertSee('Seminar Teknologi');

        $this->put(route('admin.agendas.update', $agenda), [
            ...$payload,
            'nama_kegiatan' => 'Seminar Teknologi Informasi',
        ])->assertRedirect(route('admin.agendas.index'));

        $this->assertDatabaseHas('agendas', ['nama_kegiatan' => 'Seminar Teknologi Informasi']);

        $this->delete(route('admin.agendas.destroy', $agenda))
            ->assertRedirect(route('admin.agendas.index'));

        $this->assertDatabaseMissing('agendas', ['id' => $agenda->id]);
    }

    public function test_agenda_form_validates_required_fields(): void
    {
        $this->actingAs($this->admin());

        $this->from(route('admin.agendas.create'))
            ->post(route('admin.agendas.store'), [])
            ->assertRedirect(route('admin.agendas.create'))
            ->assertSessionHasErrors([
                'nama_kegiatan',
                'tanggal_kegiatan',
                'lokasi',
                'penyelenggara',
            ]);
    }

    public function test_admin_can_export_agenda_report_as_pdf(): void
    {
        $this->actingAs($this->admin());

        Agenda::create([
            'nama_kegiatan' => 'Bakti Sosial',
            'tanggal_kegiatan' => '2026-12-21',
            'lokasi' => 'Serpong',
            'penyelenggara' => 'Panitia UAS',
        ]);

        $this->get(route('admin.agendas.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_non_admin_user_cannot_open_admin_pages(): void
    {
        $user = User::create([
            'name' => 'Pengguna',
            'username' => 'user',
            'password' => 'Password123!',
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get(route('admin.agendas.index'))
            ->assertRedirect(route('login'));
    }
}
