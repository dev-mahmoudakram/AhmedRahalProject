<?php

it('permanently redirects legacy pages to their current versions', function (string $from, string $to) {
    $this->get($from)->assertStatus(301)->assertRedirect($to);
    $this->get($to)->assertOk();
})->with([
    ['/about-us', '/about'],
    ['/our-projects', '/projects'],
    ['/contact-us', '/contact'],
]);
