<?php

use App\Models\User;

test('jobseeker skills are persisted to database and displayed on pengalaman and generate-cv pages', function () {
    $jobseeker = User::factory()->create();

    $response = $this->actingAs($jobseeker)->put(route('mabu.profil.pengalaman.update'), [
        'experiences' => [],
        'skills'      => ['Desain Grafis', '  Public Speaking  ', '', 'Desain Grafis', 'Laravel'],
    ]);

    $response->assertRedirect(route('mabu.profil.pengalaman'));

    $jobseeker->refresh();
    expect($jobseeker->profile->skills)->toBe(['Desain Grafis', 'Public Speaking', 'Laravel']);

    $this->actingAs($jobseeker)
        ->get(route('mabu.profil.pengalaman'))
        ->assertOk()
        ->assertSee('Desain Grafis')
        ->assertSee('Public Speaking')
        ->assertSee('Laravel');

    $this->actingAs($jobseeker)
        ->get(route('mabu.generate-cv'))
        ->assertOk()
        ->assertSee('Desain Grafis')
        ->assertSee('Public Speaking')
        ->assertSee('Laravel')
        ->assertDontSee('Belum ada keahlian.');
});

test('jobseeker can clear saved skills by submitting empty skills array', function () {
    $jobseeker = User::factory()->create();
    $jobseeker->profile()->update(['skills' => ['Microsoft Excel', 'Fotografi']]);

    $this->actingAs($jobseeker)->put(route('mabu.profil.pengalaman.update'), [
        'experiences' => [],
        'skills'      => [],
    ])->assertRedirect(route('mabu.profil.pengalaman'));

    expect($jobseeker->fresh()->profile->skills)->toBe([]);

    $this->actingAs($jobseeker)
        ->get(route('mabu.generate-cv'))
        ->assertOk()
        ->assertSee('Belum ada keahlian.');
});
