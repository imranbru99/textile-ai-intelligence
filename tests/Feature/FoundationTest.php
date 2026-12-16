<?php

use App\Models\User;
use App\Modules\Foundation\Filament\Settings;
use App\Modules\Foundation\Models\Factory;
use Livewire\Livewire;

beforeEach(function () {
    config(['textile.demo' => true, 'textile.password' => 'test-login']);
    $this->seed();
});
it('limits menus and direct access', function (string $role, array $modules) {
    $this->get('/demo-login')->assertOk()->assertSee($role);
    $this->post('/demo-login/'.rawurlencode($role))->assertRedirect('/admin');
    $this->assertAuthenticatedAs(User::whereDemoRole($role)->first());
    $page = $this->get('/admin')->assertOk();
    foreach (['settings', 'audit'] as $key) {
        $admin = $role === 'Super Admin';
        $page->{$admin ? 'assertSee' : 'assertDontSee'}(__('ui.'.$key));
        $this->get('/admin/'.$key)->assertStatus($admin ? 200 : 403);
    }
    foreach (config('modules') as $key => $value) {
        expect(auth()->user()->can('module', $key))->toBe($admin || in_array($key, $modules));
    }
})->with([
    ['Super Admin', []], ['Factory Manager', ['reports', 'workflows']], ['QA Manager', ['master', 'quality', 'vision']], ['QC Inspector', ['quality', 'vision']], ['Production Supervisor', ['production']], ['Maintenance Technician', ['maintenance']], ['Demo Viewer', ['quality', 'production', 'reports']],
]);
it('disables demo endpoints and supports credentials', function () {
    config(['textile.demo' => false]);
    $this->get('/demo-login')->assertNotFound();
    $this->post('/demo-login/Super%20Admin')->assertNotFound();
    $this->get('/admin/login')->assertOk();
    foreach (User::all() as $user) {
        expect(auth()->attempt(['email' => $user->email, 'password' => 'test-login']))->toBeTrue();
        auth()->logout();
    }
});
it('audits switches and enforces them', function () {
    $this->post('/demo-login/Super%20Admin');
    Livewire::test(Settings::class)->call('toggle', 'quality')->assertHasNoErrors();
    $this->assertDatabaseHas('activity_log', ['description' => 'toggle']);
    $this->get('/admin/audit')->assertOk()->assertSee('Module changed');
    expect(auth()->user()->can('module', 'quality'))->toBeFalse();
});
it('isolates factories and saves preferences', function () {
    $this->post('/demo-login/Demo%20Viewer');
    $other = Factory::forceCreate(['name' => 'Other']);
    expect(Factory::find($other->id))->toBeNull()->and(auth()->user()->can('view', $other))->toBeFalse();
    $this->post('/preferences', ['locale' => 'bn', 'units' => 'imperial'])->assertRedirect('/admin');
    $this->get('/admin')->assertOk()->assertSee('কর্মক্ষেত্র');
});
it('rejects invalid preferences and unrecognized roles', function () {
    $this->post('/demo-login/Unknown')->assertNotFound();
    $this->post('/demo-login/QC%20Inspector');
    $this->post('/preferences', ['locale' => 'xx', 'units' => 'invalid'])->assertSessionHasErrors(['units', 'locale']);
    $this->assertDatabaseHas('activity_log', ['description' => 'login', 'causer_id' => auth()->id()]);
});
it('keeps role logins stable when reseeded', function () {
    $this->seed();
    expect(User::count())->toBe(7)->and(Factory::withoutGlobalScopes()->count())->toBe(1);
});
