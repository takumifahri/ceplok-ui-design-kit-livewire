@php
    use CeplokUi\DesignKit\Enums\ModalSize;
    use CeplokUi\DesignKit\Enums\ModalVariant;
    use CeplokUi\DesignKit\Support\Bound;
    use CeplokUi\DesignKit\Support\Content;
    use CeplokUi\DesignKit\Support\FieldId;
    use CeplokUi\DesignKit\Support\Prop;
    use Illuminate\View\ComponentAttributeBag;
@endphp

{{--
    Modal — dialog di atas halaman berbasis `<dialog>` bawaan, port Modal di
    kit React. Peramban yang mengurus top layer, latar yang ikut mati, dan
    jebakan fokus.

    `variant="default"`: `title` (prop atau slot) mengisi header sekaligus
    menjadi nama aksesibel dan slot bawaan mengisi badan. `actions` menyediakan
    tombol secondary, primary, dan danger; slot `footer` menjadi override penuh.
    `variant="popup"` untuk konfirmasi ringkas: ikon peringatan bawaan dapat
    diganti lewat `icon` atau disembunyikan dengan `:icon="false"`; beri
    `aria-label` sebagai nama aksesibelnya.
    `size` (`s` | `m`) hanya untuk default.

    Pembukanya slot `trigger`, dirender sebagai Button kit dalam button mode
    dengan atribut slot sebagai props-nya, atau `<button>` polos dengan `raw`.
    Anchor tidak didukung. `wire:model` atau `x-model` di tag Modal
    mengendalikan buka-tutup (padanan `open` + `onOpenChange`), dan setiap perubahan mengirim event
    `open-change` (`detail.open`). Dengan pengikatan itu trigger boleh tidak
    ada, mis. Modal yang dibuka dari aksi baris Table. Di dalam Modal,
    `x-on:click="close()"` menutupnya, padanan render function `footer({ close })`.

    Beda dari React, karena Livewire:
    - `<dialog>` dipasang `wire:ignore.self`. Morph Livewire menutup dialog yang
      sedang terbuka setiap kali komponennya dirender ulang (atribut `open`
      tidak ada di HTML server). Isi dialog tetap ikut dirender ulang; hanya
      atribut dialognya sendiri yang dikunci, jadi ganti `wire:key` bila
      `variant` atau `size` perlu berubah.
    - `close-on-escape` dan `close-on-backdrop` dibawa atribut `data-*` dialog
      supaya ekspresi x-data tetap sama di setiap render.

    `wire:model`, `x-model`, `wire:key`, dan listener `open-change` dipasang di
    pembungkus (`contents`). Atribut lain diteruskan ke `<dialog>`, kecuali
    listener native `close` dan `cancel`, yang lifecycle-nya dimiliki Modal.
    Handler klik consumer dijalankan sebelum handler internal dan dapat
    membatalkannya dengan `preventDefault()`.
--}}
@props([
    'variant' => 'default',
    'size' => null,
    'title' => null,
    'closeLabel' => 'Tutup modal',
    'closeOnBackdrop' => true,
    'closeOnEscape' => true,
    'showCloseButton' => true,
    'darkMode' => null,
    'icon' => '__ceplok_default_popup_icon__',
    'actions' => null,
    'open' => false,
    'trigger' => null,
    'footer' => null,
])

@php
    $variant = Prop::oneOf(ModalVariant::class, $variant, ModalVariant::Default, 'modal', 'variant');
    $isPopup = $variant === 'popup';
    $closeOnBackdrop = Prop::bool($closeOnBackdrop, true, 'modal', 'close-on-backdrop');
    $closeOnEscape = Prop::bool($closeOnEscape, true, 'modal', 'close-on-escape');
    $showCloseButton = Prop::bool($showCloseButton, true, 'modal', 'show-close-button');
    $darkModeExplicit = $darkMode !== null;
    $darkMode = $darkModeExplicit ? Prop::bool($darkMode, false, 'modal', 'dark-mode') : false;

    if ($isPopup && ($size !== null || Content::filled($title))) {
        Prop::violation('<x-ceplok::modal variant="popup"> tidak memakai `size` dan `title`. Beri nama aksesibelnya lewat `aria-label`, lalu susun ikon dan pesannya di slot bawaan.');
    }

    if (! $isPopup && $icon !== '__ceplok_default_popup_icon__') {
        Prop::violation('<x-ceplok::modal> hanya memakai prop `icon` pada variant="popup".');
    }
    if ($actions !== null && Content::filled($footer)) {
        Prop::violation('<x-ceplok::modal> memakai salah satu `actions` atau slot `footer`, bukan keduanya.');
    }

    $actions = $actions === null ? [] : (array) $actions;
    if (array_diff(array_keys($actions), ['secondary', 'primary', 'danger']) !== []) {
        Prop::violation('<x-ceplok::modal> hanya menerima role action `secondary`, `primary`, dan `danger`.');
    }
    $popupIcon = $isPopup ? $icon : null;

    $size = $isPopup ? null : Prop::oneOf(ModalSize::class, $size ?? 's', ModalSize::S, 'modal', 'size');
    $bound = Bound::has($attributes);
    $open = Bound::bool($attributes, Prop::bool($open, false, 'modal', 'open'));
    $hasTrigger = $trigger !== null;

    if (! $hasTrigger && ! $bound) {
        Prop::violation('<x-ceplok::modal> memerlukan slot `trigger`, atau `wire:model`/`x-model` untuk membukanya dari luar.');
    }

    $titleId = FieldId::for($attributes, 'modal').'-title';
    $hasTitle = ! $isPopup && Content::filled($title);
    $ariaLabel = filled(trim((string) $attributes->get('aria-label'))) ? $attributes->get('aria-label') : null;
    $ariaLabelledBy = filled(trim((string) $attributes->get('aria-labelledby'))) ? $attributes->get('aria-labelledby') : null;
    if (! $hasTitle && $ariaLabel === null && $ariaLabelledBy === null) {
        Prop::violation('<x-ceplok::modal> memerlukan nama aksesibel melalui `title`, `aria-label`, atau `aria-labelledby`. Variant popup tidak memakai `title`.');
    }

    $lifecycleListeners = array_filter(
        array_keys($attributes->getAttributes()),
        fn (string $attribute) => preg_match('/^(?:x-on:|@)(?:close|cancel)(?:\.|$)/', $attribute) === 1,
    );
    if ($lifecycleListeners !== []) {
        Prop::violation('<x-ceplok::modal> mengelola lifecycle native `close` dan `cancel`; jangan pasang listener consumer pada event tersebut.');
    }

    $explicitTheme = $attributes->get('data-theme');
    $themeExplicit = in_array($explicitTheme, ['light', 'dark'], true) || $darkModeExplicit;
    $modalDark = in_array($explicitTheme, ['light', 'dark'], true) ? $explicitTheme === 'dark' : $darkMode;
    $modalTheme = in_array($explicitTheme, ['light', 'dark'], true)
        ? $explicitTheme
        : ($darkModeExplicit ? ($darkMode ? 'dark' : 'light') : null);
    $divider = 'border-[light-dark(var(--color-border),var(--color-border-strong))]';

    $wrapperKeys = array_keys($attributes->whereStartsWith([
        'wire:model',
        'x-model',
        'wire:key',
        'wire:open-change',
        'x-on:open-change',
        '@open-change',
    ])->getAttributes());
    $wrapper = $attributes->only($wrapperKeys);
    $consumerDialogClick = trim((string) $attributes->get('x-on:click'));
    $dialogClick = $consumerDialogClick === ''
        ? 'onClick($event)'
        : $consumerDialogClick.'; if (!$event.defaultPrevented) onClick($event)';
    $dialog = $attributes
        ->except([...$wrapperKeys, ...$lifecycleListeners, 'aria-label', 'aria-labelledby', 'open', 'x-on:click'])
        ->merge([
            'data-theme' => $modalTheme,
            'aria-label' => $ariaLabel,
            'aria-labelledby' => $ariaLabelledBy ?? ($hasTitle && $ariaLabel === null ? $titleId : null),
            'data-close-on-escape' => $closeOnEscape ? 'true' : 'false',
            'data-close-on-backdrop' => $closeOnBackdrop ? 'true' : 'false',
        ])
        ->class([
            'm-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] overflow-hidden rounded-lg border p-0 text-left text-content shadow-xl',
            $divider,
            'backdrop:bg-gray-900/50 open:flex open:flex-col',
            $isPopup ? 'max-w-[416px] bg-[light-dark(var(--color-surface),var(--color-gray-600))]' : null,
            $size === 's' ? 'max-w-[416px] bg-surface' : null,
            $size === 'm' ? 'max-w-[640px] bg-surface' : null,
        ]);

    $actionDefaults = [
        'secondary' => ['size' => 'xs', 'variant' => 'outline', 'theme' => 'gray', 'tone' => $modalDark ? 'dark' : 'light'],
        'primary' => ['size' => 'xs', 'variant' => 'filled', 'theme' => 'primary', 'tone' => $modalDark ? 'dark' : 'light'],
        'danger' => ['size' => 'xs', 'variant' => 'filled', 'theme' => 'orange', 'tone' => $modalDark ? 'dark' : 'light'],
    ];
    $secondaryDarkAction = 'border-gray-50! text-gray-50! hover:border-gray-50! hover:bg-white! hover:text-gray-700!';
    $dangerFilledAction = 'bg-[light-dark(var(--color-orange-600),var(--color-red-700))]! text-white! font-sans font-semibold! leading-[1.5] enabled:hover:bg-[light-dark(var(--color-orange-700),var(--color-red-800))]! focus:ring-[light-dark(var(--color-red-700),var(--color-red-300))]! focus-visible:ring-offset-2 focus-visible:ring-offset-surface';
    $dangerOutlineAction = 'border-[light-dark(var(--color-orange-600),var(--color-red-300))]! text-[light-dark(var(--color-orange-600),var(--color-red-300))]! bg-transparent! hover:bg-[light-dark(var(--color-orange-50),var(--color-red-900))]!';
    $ambientDarkFilledActions = [
        'primary' => 'in-data-[theme=dark]:bg-primary-800! in-data-[theme=dark]:text-white! in-data-[theme=dark]:hover:bg-primary-700!',
        'green' => 'in-data-[theme=dark]:bg-green-800! in-data-[theme=dark]:text-white! in-data-[theme=dark]:hover:bg-green-700!',
        'gray' => 'in-data-[theme=dark]:bg-gray-700! in-data-[theme=dark]:text-white! in-data-[theme=dark]:hover:bg-gray-500!',
        'purple' => 'in-data-[theme=dark]:bg-purple-800! in-data-[theme=dark]:text-white! in-data-[theme=dark]:hover:bg-purple-700!',
        'orange' => 'in-data-[theme=dark]:bg-orange-700! in-data-[theme=dark]:text-white! in-data-[theme=dark]:hover:bg-orange-700!',
        'yellow' => 'in-data-[theme=dark]:bg-yellow-800! in-data-[theme=dark]:text-white! in-data-[theme=dark]:hover:bg-yellow-700!',
    ];
    $renderedActions = collect(['secondary', 'primary', 'danger'])
        ->filter(fn (string $role) => isset($actions[$role]))
        ->map(function (string $role) use ($actions, $actionDefaults, $secondaryDarkAction, $dangerFilledAction, $dangerOutlineAction, $ambientDarkFilledActions, $modalDark, $themeExplicit) {
            $action = (array) $actions[$role];
            if (! array_key_exists('label', $action)) {
                Prop::violation("<x-ceplok::modal> action `{$role}` memerlukan `label`.");
            }
            $customButtonProps = (array) ($action['buttonProps'] ?? []);
            $buttonProps = array_merge($actionDefaults[$role], $customButtonProps);
            $buttonAttributes = new ComponentAttributeBag((array) ($action['attributes'] ?? []));
            if (isset($buttonProps['className']) || isset($buttonProps['class'])) {
                $buttonAttributes = $buttonAttributes->class($buttonProps['className'] ?? $buttonProps['class']);
            }
            if (isset($buttonProps['disabled'])) {
                $buttonAttributes = $buttonAttributes->merge(['disabled' => $buttonProps['disabled']]);
            }
            if (isset($buttonProps['type'])) {
                $buttonAttributes = $buttonAttributes->merge(['type' => $buttonProps['type']]);
            }
            if ($role === 'secondary' && $modalDark && ! array_key_exists('theme', $customButtonProps)) {
                $buttonAttributes = $buttonAttributes->class($secondaryDarkAction);
            }
            if ($role === 'danger' && ! array_key_exists('theme', $customButtonProps)) {
                $dangerAction = ($buttonProps['variant'] ?? 'filled') === 'outline'
                    ? $dangerOutlineAction
                    : $dangerFilledAction;
                $buttonAttributes = $buttonAttributes->class($dangerAction);
            }
            if (! $themeExplicit && ! ($role === 'danger' && ! array_key_exists('theme', $customButtonProps))) {
                if (($buttonProps['variant'] ?? 'filled') === 'outline') {
                    $buttonAttributes = $buttonAttributes->class('in-data-[theme=dark]:border-gray-50! in-data-[theme=dark]:text-gray-50! in-data-[theme=dark]:hover:border-gray-50! in-data-[theme=dark]:hover:bg-white! in-data-[theme=dark]:hover:text-gray-700!');
                } else {
                    $buttonAttributes = $buttonAttributes->class($ambientDarkFilledActions[$buttonProps['theme'] ?? 'primary'] ?? 'in-data-[theme=dark]:bg-gray-50! in-data-[theme=dark]:text-gray-700! in-data-[theme=dark]:hover:bg-white!');
                }
            }

            return [
                'label' => $action['label'],
                'buttonProps' => $buttonProps,
                'attributes' => $buttonAttributes,
            ];
        });

    if ($hasTrigger) {
        $triggerSlot = $trigger->attributes ?? new ComponentAttributeBag;
        $raw = $triggerSlot->has('raw');

        if ($triggerSlot->has('href') || $triggerSlot->get('as') === 'anchor') {
            Prop::violation('Slot `trigger` pada <x-ceplok::modal> harus menghasilkan native <button>. Gunakan Button kit dalam button mode, atau tambahkan `raw` untuk <button> polos; anchor tidak didukung.');
        }

        $consumerTriggerClick = trim((string) $triggerSlot->get('x-on:click'));
        $triggerClick = $consumerTriggerClick === ''
            ? 'show($event)'
            : $consumerTriggerClick.'; show($event)';
        $triggerAttributes = $triggerSlot->except('x-on:click')->merge([
            'aria-haspopup' => 'dialog',
            'aria-expanded' => $open ? 'true' : 'false',
            'x-bind:aria-expanded' => "open ? 'true' : 'false'",
            'x-on:click' => $triggerClick,
        ]);
    }
@endphp

<div x-data="ceplokModal" x-modelable="open" data-open="{{ $open ? 'true' : 'false' }}" {{ $wrapper->class('contents') }}>
    @if ($hasTrigger)
        @if ($raw)
            <button {{ $triggerAttributes->except('raw')->merge(['type' => 'button']) }}>{{ $trigger }}</button>
        @else
            <x-ceplok::button :attributes="$triggerAttributes">{{ $trigger }}</x-ceplok::button>
        @endif
    @endif

    <dialog
        x-ref="dialog"
        wire:ignore.self
        x-on:cancel="onCancel($event)"
        x-on:close="onNativeClose()"
        x-on:click="{{ $dialogClick }}"
        {{ $dialog }}
    >
        <div @class([
            'flex shrink-0 items-start justify-between gap-4',
            'relative h-7 px-5' => $isPopup,
            'px-6' => ! $isPopup,
            'border-b '.$divider.' py-5' => ! $isPopup && $hasTitle,
            'pt-4' => ! $isPopup && ! $hasTitle,
        ])>
            @if ($hasTitle)
                <h2 id="{{ $titleId }}" class="min-w-0 flex-1 font-alt text-lg leading-[1.5] font-semibold text-content">{{ $title }}</h2>
            @endif

            @if ($showCloseButton)
                <button
                    type="button"
                    x-on:click="close()"
                    aria-label="{{ $closeLabel }}"
                    @class([
                        'ml-auto inline-flex shrink-0 items-center justify-center rounded-lg text-[light-dark(var(--color-gray-400),var(--color-content-muted))] transition-colors hover:bg-[light-dark(var(--color-gray-100),var(--color-surface-subtle))] hover:text-[light-dark(var(--color-gray-600),var(--color-content))] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand',
                        $isPopup ? 'absolute right-0.5 top-0.5 size-10' : '-my-2 -mr-2 size-10',
                    ])
                >
                    {{ svg('ceplok-o-close', 'size-4', ['aria-hidden' => 'true']) }}
                </button>
            @endif
        </div>

        <div @class([
            'min-h-0 flex-1 overflow-y-auto overscroll-y-contain font-sans text-body font-medium text-content-muted',
            $isPopup ? 'px-5 pb-4 pt-5' : 'px-5 py-6',
        ])>
            @if ($popupIcon !== false && Content::filled($popupIcon))
                <div class="mb-4 flex shrink-0 justify-center">
                    @if ($popupIcon === '__ceplok_default_popup_icon__' || is_string($popupIcon))
                        <x-ceplok::icon class="size-12! shrink-0 text-feedback-error">
                            @if ($popupIcon === '__ceplok_default_popup_icon__')
                                {{ svg('ceplok-s-exclamation-circle', '', ['viewBox' => '2 2 20 20']) }}
                            @elseif (str_starts_with($popupIcon, 'ceplok-'))
                                {{ svg($popupIcon) }}
                            @else
                                {{ $popupIcon }}
                            @endif
                        </x-ceplok::icon>
                    @else
                        {{ $popupIcon }}
                    @endif
                </div>
            @endif
            {{ $slot }}
        </div>

        @if (Content::filled($footer) || $renderedActions->isNotEmpty())
            <div @class([
                'flex shrink-0 flex-wrap items-center gap-3',
                $isPopup ? 'px-5 pb-5' : 'border-t '.$divider.' px-6 py-4',
                'justify-center gap-4' => $isPopup && $renderedActions->isNotEmpty(),
                'justify-end' => ! $isPopup && $renderedActions->isNotEmpty(),
            ])>
                @if ($renderedActions->isNotEmpty())
                    @foreach ($renderedActions as $action)
                        <x-ceplok::button
                            :size="$action['buttonProps']['size']"
                            :variant="$action['buttonProps']['variant']"
                            :theme="$action['buttonProps']['theme']"
                            :tone="$action['buttonProps']['tone']"
                            :dark-mode="$action['buttonProps']['darkMode'] ?? null"
                            :attributes="$action['attributes']"
                        >{{ $action['label'] }}</x-ceplok::button>
                    @endforeach
                @else
                    {{ $footer }}
                @endif
            </div>
        @endif
    </dialog>
</div>
