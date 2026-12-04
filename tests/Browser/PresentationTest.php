<?php

declare(strict_types=1);

it('switches the button icon and locks the action in place until the loading class is removed', function (): void {
    $page = visit('/blade-components/button');
    $button = '#button-demo button:has-text("Review payment")';
    $page->assertVisible($button . ' .sir-button-icon')->assertMissing($button . ' .sir-spinner')
        ->click($button)->assertVisible($button . ' .sir-spinner')->assertMissing($button . ' .sir-button-icon')
        ->assertAttribute($button, 'aria-busy', 'true')->assertDisabled($button)
        ->assertVisible($button . ' .sir-button-icon')->assertEnabled($button)
        ->assertAttribute($button, 'aria-busy', 'false')->assertNoJavaScriptErrors();
});

it('restores link navigation and preserves an independent disabled state after loading', function (): void {
    $page = visit('/blade-components/button');
    $link = '#button-demo a';
    $disabled = '#button-demo button:has-text("Delete draft")';
    $href = $page->script('document.querySelector("#button-demo a").getAttribute("href")');
    $page->script(<<<'JS'
        const link = document.querySelector('#button-demo a');
        link.tabIndex = 2;
        link.addEventListener('click', event => { event.preventDefault(); link.dataset.clicked = 'yes' });
        for (const button of [link, document.querySelector('#button-demo button:disabled')]) {
            button.classList.add('sir-button--loading');
        }
        link.click();
        JS);
    $page->assertAttributeMissing($link, 'href')->assertAttribute($link, 'tabindex', '-1')
        ->assertAttributeMissing($link, 'data-clicked')->assertAttribute($disabled, 'aria-busy', 'true');
    $page->script('document.querySelectorAll("#button-demo .sir-button--loading").forEach(button => button.classList.remove("sir-button--loading"))');
    $page->assertAttribute($link, 'href', $href)->assertAttribute($link, 'tabindex', '2')
        ->assertAttributeMissing($link, 'role')->click($link)->assertAttribute($link, 'data-clicked', 'yes')
        ->assertAttribute($disabled, 'aria-busy', 'false')->assertDisabled($disabled)->assertNoJavaScriptErrors();
});

it('keeps dismissed messages hidden through Livewire updates and allows explicit reset', function (): void {
    $page = visit('/development/presentation');
    $page->script('window.dismissedIds = []; document.addEventListener("message:dismiss", event => window.dismissedIds.push(event.detail.id))');
    $page->click('#livewire-invoice-message [data-sir-message-dismiss]')->assertMissing('#livewire-invoice-message');
    $page->click('Refresh status')->assertSee('Status refreshed.')->assertMissing('#livewire-invoice-message');
    $page->click('Show message again')->assertVisible('#livewire-invoice-message');
    $page->click('#blade-invoice-message [data-sir-message-dismiss]')->assertMissing('#blade-invoice-message')->assertVisible('#livewire-invoice-message');
    expect($page->script('window.dismissedIds'))->toBe(['livewire-invoice-message', 'blade-invoice-message']);
    $page->assertNoJavaScriptErrors();
});

it('locks the button for a targeted Livewire request and releases it after saving', function (): void {
    $page = visit('/development/presentation');
    $save = '[data-presentation-example="button"] button:has-text("Save draft")';
    $page->script(<<<'JS'
        const save = document.querySelector('[data-presentation-example="button"] button[wire\\:target="save"]');
        new MutationObserver(() => {
            if (save.disabled && save.getAttribute('aria-busy') === 'true' && save.querySelector('.sir-spinner').getClientRects().length) {
                window.sawSaveLoading = true;
            }
        }).observe(save, { attributes: true, attributeFilter: ['aria-busy'] });
        JS);
    $page->click($save)->assertSee('Draft saved.')->assertEnabled($save)
        ->assertAttribute($save, 'aria-busy', 'false')->assertMissing($save . ' .sir-spinner');
    expect($page->script('window.sawSaveLoading'))->toBeTrue();
    $page->assertNoJavaScriptErrors();
});

it('blocks disabled link actions and restores them after a Livewire update', function (): void {
    $page = visit('/development/presentation');
    $scope = '[data-presentation-example="button"]';
    $page->click($scope . ' button:has-text("Toggle disabled")')->assertAttribute($scope . ' [data-disabled-link]', 'aria-disabled', 'true');
    $page->script('document.querySelector("[data-disabled-link]").click()');
    $page->assertSee('Draft not saved.');
    $page->script('document.querySelector("[data-disabled-link]").dispatchEvent(new KeyboardEvent("keydown", { key: "Enter", bubbles: true, cancelable: true }))');
    $page->assertSee('Draft not saved.')->assertAttributeMissing($scope . ' [data-disabled-link]', 'href');
    $page->click($scope . ' button:has-text("Toggle disabled")')->assertAttribute($scope . ' [data-disabled-link]', 'aria-disabled', 'false');
    $page->click($scope . ' [data-disabled-link]')->assertSee('Draft saved.')->assertNoJavaScriptErrors();
});

it('runs native actions and grouped Livewire actions without introducing selection state', function (): void {
    $page = visit('/blade-components/button-group');
    $page->click('[data-demo-mode="blade"] button:has-text("Next")')->assertSee('Page 2')->assertNoJavaScriptErrors();
    $page = visit('/development/presentation');
    $page->click('[data-presentation-example="button-group"] button:has-text("Next")')->assertSee('Page 2')
        ->click('[data-presentation-example="button-group"] button:has-text("Previous")')->assertDontSee('Page 2')->assertNoJavaScriptErrors();
});

it('styles presentation components in both themes and preserves connected group corners', function (): void {
    $page = visit('/blade-components/badge');
    $page->script('document.documentElement.classList.add("dark")');
    $dark = $page->script('getComputedStyle(document.querySelector(".sir-badge.sir-tone--success")).backgroundColor');
    $page->script('document.documentElement.classList.remove("dark")');
    $light = $page->script('getComputedStyle(document.querySelector(".sir-badge.sir-tone--success")).backgroundColor');
    expect($light)->not->toBe($dark);
    $page->assertNoJavaScriptErrors();
    $page = visit('/blade-components/button-group');
    expect($page->script('getComputedStyle(document.querySelector(".sir-button-group > :first-child")).borderTopRightRadius'))->toBe('0px');
    expect($page->script('getComputedStyle(document.querySelector(".sir-button-group > :last-child")).borderTopLeftRadius'))->toBe('0px');
    expect($page->script('parseFloat(getComputedStyle(document.querySelector(".sir-button-group > :first-child")).borderTopLeftRadius) > 0'))->toBeTrue();
    $page->assertNoJavaScriptErrors();
});
