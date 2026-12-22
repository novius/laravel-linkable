<?php

namespace Novius\LaravelLinkable\Tests\Models;

use Novius\LaravelTranslatable\Traits\Translatable;

/**
 * @property string locale
 * @property ?int locale_parent_id
 */
class TranslatableLinkableModel extends LinkableModel
{
    use Translatable;

    protected $table = 'translatable_linkable_models';
}
