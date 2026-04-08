<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class FileTypeValidate implements Rule
{
    protected $extensions, $showSupportedFormat;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($extensions, $showSupportedFormat = false)
    {

        $this->extensions = $extensions;
        $this->showSupportedFormat = $showSupportedFormat;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return in_array($value->getClientOriginalExtension(), $this->extensions);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        if ($this->showSupportedFormat) {
            $formats = implode(', ', $this->extensions);
            return "The :attribute file type is not supported. Supported formats: {$formats}.";
        }

        return 'The :attribute file type is not supported.';
    }
}
