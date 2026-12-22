<?php

declare(strict_types=1);

namespace Cbox\Console\Kit\Contracts;

use Cbox\Console\Kit\Shell\ContextItem;
use Illuminate\Http\Request;

/**
 * A {@see ContextLevel} the header offers even when the page has not chosen one (cbox-ui
 * `shell.context.next`): on an organization's own page, its stores as "Choose store". It is
 * offered only when the levels above it are the page's whole context, and only when this
 * says yes. Local only: it runs while the shell prop is built.
 */
interface OffersChoice
{
    /**
     * Whether to offer this level to choose on a page that stops above it.
     *
     * @param  list<ContextItem>  $ancestors  the page's resolved levels, outermost first
     */
    public function offersChoice(Request $request, array $ancestors): bool;
}
