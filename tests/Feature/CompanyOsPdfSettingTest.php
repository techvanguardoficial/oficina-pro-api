<?php

namespace Tests\Feature;

use App\Models\Company;
use Tests\TestCase;

/** Ajuste por oficina: mostrar "Pago" e "Falta pagar" no PDF da OS. */
class CompanyOsPdfSettingTest extends TestCase
{
    public function test_starts_enabled(): void
    {
        $this->authenticateUser();

        $this->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('user.company.show_payments_on_os_pdf', true);
    }

    public function test_turning_off_affects_only_own_company(): void
    {
        $other = Company::factory()->create();
        $this->authenticateUser();

        $this->putJson('/api/v1/company', ['show_payments_on_os_pdf' => false])
            ->assertOk()
            ->assertJsonPath('company.show_payments_on_os_pdf', false);

        $this->assertFalse($this->company->fresh()->show_payments_on_os_pdf);
        $this->assertTrue($other->fresh()->show_payments_on_os_pdf);

        $this->putJson('/api/v1/company', ['show_payments_on_os_pdf' => true])->assertOk();
        $this->assertTrue($this->company->fresh()->show_payments_on_os_pdf);
    }

    public function test_saving_other_fields_keeps_the_setting(): void
    {
        $this->company->update(['show_payments_on_os_pdf' => false]);
        $this->authenticateUser();

        $this->putJson('/api/v1/company', ['name' => 'Oficina Nova'])->assertOk();

        $this->assertFalse($this->company->fresh()->show_payments_on_os_pdf);
    }

    public function test_rejects_invalid_value(): void
    {
        $this->authenticateUser();

        $this->putJson('/api/v1/company', ['show_payments_on_os_pdf' => 'talvez'])->assertStatus(422);
    }
}
