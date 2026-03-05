<?php

namespace App\Http\Requests\Concerns;

use App\Support\Sanitizer;

trait SanitizesInput
{
    protected function prepareForValidation(): void
    {
        $this->merge(Sanitizer::clean($this->all()));
    }
}
