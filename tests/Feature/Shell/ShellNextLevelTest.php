<?php

declare(strict_types=1);

// `shell.context.next`: a level the page stops above, offered to choose (an organization's stores).

beforeEach(function (): void {
    shellApp();
    [$this->orgs, $this->projects] = shellLevels();
});

it('offers the level below an organization page as next, with its list under that organization', function (): void {
    $this->shellLevels($this->orgs, $this->projects->offeredToChoose());

    $shell = $this->assertShell($this->get('/orgs/cbox', inertiaVisit()))->assertLevels(['organization']);

    expect($shell->get('context.next'))->toBe([
        'key' => 'project',
        'label' => 'Project',
        'listUrl' => '/shell/context/project?ancestors%5Borganization%5D=org_1',
        'createUrl' => '/shell/context/project?ancestors%5Borganization%5D=org_1',
        'allUrl' => '/orgs/cbox/projects',
        'settingsUrl' => '/shell/context/project/{id}/settings?ancestors%5Borganization%5D=org_1',
    ]);
    // Its list answers under the organization, as a chosen level's does.
    $names = array_column($this->getJson($shell->get('context.next.listUrl'))->assertOk()->json('data'), 'name');
    expect($names)->toBe(['Webshop', 'API']);
});

it('sends no next where the level is chosen, where it does not offer itself, or outside every level', function (): void {
    $this->shellLevels($this->orgs, $this->projects->offeredToChoose());
    expect($this->assertShell($this->get('/orgs/cbox/projects/webshop', inertiaVisit()))->get('context'))->not->toHaveKey('next');
    expect($this->assertShell($this->get('/orgs', inertiaVisit()))->get('context'))->not->toHaveKey('next');

    $this->projects->offeredToChoose(false);
    expect($this->assertShell($this->get('/orgs/cbox', inertiaVisit()))->get('context'))->not->toHaveKey('next');
});
