<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public const LABEL_DESIGNS = [
        'classic' => ['Classic', 'Everything on the label, with a full item table.'],
        'address' => ['Big address', 'Extra-large name, phone and address, with a short item list.'],
        'simple' => ['Simple', 'Name, phone, address and amount to collect. Items stay private.'],
        'elegant' => ['Elegant', 'Centered, with a double frame and classic serif letters.'],
        'perfume' => ['Perfume', 'A soft rounded frame with a perfume bottle drawing.'],
        'bold' => ['Bold', 'A black banner and an extra-large phone number.'],
        'shipping' => ['Shipping', 'Boxes like a courier parcel label, with a large delivery type.'],
        'receipt' => ['Receipt', 'Typewriter letters and dashed lines, like a till receipt.'],
    ];

    public const LABEL_DEFAULTS = [
        'design' => 'classic',
        'show_logo' => true,
        'show_prices' => true,
        'message' => null,
    ];

    protected $fillable = ['key', 'value'];

    protected $casts = ['value' => 'array'];

    /**
     * How printed labels should look. Falls back to the defaults, so a settings
     * problem never stops a label from printing.
     */
    public static function label(): array
    {
        $saved = rescue(fn () => static::where('key', 'label')->first()?->value) ?? [];

        return array_merge(self::LABEL_DEFAULTS, $saved);
    }

    public static function saveLabel(array $options): void
    {
        static::updateOrCreate(['key' => 'label'], ['value' => $options]);
    }
}
