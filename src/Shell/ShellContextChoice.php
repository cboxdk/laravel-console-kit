<?php

declare(strict_types=1);

namespace Cbox\Console\Kit\Shell;

/**
 * `shell.context.next`: the level below the page's deepest one, offered to choose (cbox-ui
 * `ContextLevelChoice`). A {@see ShellContextLevel} without `current`.
 */
readonly class ShellContextChoice
{
    public function __construct(
        public string $key,
        public string $label,
        public string $listUrl,
        public string $allUrl,
        public string $settingsUrl,
        public ?string $createUrl = null,
    ) {}

    /** @return array{key: string, label: string, listUrl: string, createUrl?: string, allUrl: string, settingsUrl: string} */
    public function toArray(): array
    {
        $out = ['key' => $this->key, 'label' => $this->label, 'listUrl' => $this->listUrl];

        if ($this->createUrl !== null) {
            $out['createUrl'] = $this->createUrl;
        }

        $out['allUrl'] = $this->allUrl;
        $out['settingsUrl'] = $this->settingsUrl;

        return $out;
    }
}
