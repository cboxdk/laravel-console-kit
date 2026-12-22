<?php

declare(strict_types=1);

namespace Cbox\Console\Kit\Shell;

/** `shell.context`: the 0–3 resolved levels, in order, where a switch is posted, and the level offered to choose. */
readonly class ShellContext
{
    /**
     * @param  list<ShellContextLevel>  $levels
     */
    public function __construct(
        public array $levels = [],
        public string $switchUrl = '',
        public ?ShellContextChoice $next = null,
    ) {}

    /** @return array{levels: list<array<string, mixed>>, switchUrl: string, next?: array<string, mixed>} */
    public function toArray(): array
    {
        $out = [
            'levels' => array_map(static fn (ShellContextLevel $level): array => $level->toArray(), $this->levels),
            'switchUrl' => $this->switchUrl,
        ];

        if ($this->next instanceof ShellContextChoice) {
            $out['next'] = $this->next->toArray();
        }

        return $out;
    }
}
