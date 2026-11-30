<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbandonedCart extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_token',
        'customer_name',
        'customer_phone',
        'customer_email',
        'city',
        'shipping_address',
        'items',
        'subtotal',
        'total',
        'status',
        'recovery_discount_code',
        'contacted_at',
        'recovered_at',
        'notes',
    ];

    protected $casts = [
        'items' => 'array',
        'subtotal' => 'float',
        'total' => 'float',
        'contacted_at' => 'datetime',
        'recovered_at' => 'datetime',
    ];

    /**
     * International WhatsApp phone (German standard e.g. 49151... or 923...).
     */
    public function getWhatsappPhoneAttribute(): string
    {
        $phone = preg_replace('/[^0-9]/', '', $this->customer_phone ?? '');
        if (empty($phone)) {
            return '';
        }

        if (str_starts_with($phone, '00')) {
            $phone = substr($phone, 2);
        } elseif (str_starts_with($phone, '03')) {
            // Pakistan legacy format: 03xxxxxxxxx -> 923xxxxxxxxx
            $phone = '92' . substr($phone, 1);
        } elseif (str_starts_with($phone, '0')) {
            // German domestic format: 0151... / 030... -> 49151...
            $phone = '49' . substr($phone, 1);
        }

        return $phone;
    }

    /**
     * Get item summary names string.
     */
    public function getItemsSummaryAttribute(): string
    {
        if (!is_array($this->items) || empty($this->items)) {
            return 'Bespoke Leather Selection';
        }
        $names = [];
        foreach ($this->items as $it) {
            $names[] = ($it['name'] ?? 'Leather Article') . ' (x' . ($it['quantity'] ?? $it['qty'] ?? 1) . ')';
        }
        return implode(', ', $names);
    }

    /**
     * German: Gentle Bag Reminder (Warenkorb-Erinnerung).
     */
    public function getGentleReminderDeAttribute(): string
    {
        $name = $this->customer_name ?: 'Lieber Kunde';
        $items = $this->items_summary;
        $url = url('/checkout');

        return "Guten Tag {$name},\n\n"
             . "wir haben bemerkt, dass Sie Ihre handgefertigte Auswahl ({$items}) in Ihrem Warenkorb bei Maison MEHAAJ hinterlassen haben. 👜\n\n"
             . "Benötigen Sie persönliche Unterstützung bei der Größenauswahl, Lederpflege oder dem versicherten DHL-Expressversand? Unser Atelier-Concierge hilft Ihnen jederzeit gerne.\n\n"
             . "Schließen Sie Ihre Bestellung hier bequem ab:\n{$url}\n\n"
             . "Herzliche Grüße,\n"
             . "Maison MEHAAJ Atelier Berlin";
    }

    /**
     * English: Gentle Bag Reminder.
     */
    public function getGentleReminderEnAttribute(): string
    {
        $name = $this->customer_name ?: 'Valued Patron';
        $items = $this->items_summary;
        $url = url('/checkout');

        return "Hello {$name},\n\n"
             . "We noticed you left your bespoke handcrafted selection ({$items}) in your shopping bag at Maison MEHAAJ. 👜\n\n"
             . "Would you like our client concierge to assist you with sizing, leather choices, or arranging priority DHL insured delivery?\n\n"
             . "Resume your order securely here:\n{$url}\n\n"
             . "Warm regards,\n"
             . "Maison MEHAAJ Atelier";
    }

    /**
     * German: Exclusive 5% Courtesy Voucher.
     */
    public function getSpecialDiscountDeAttribute(): string
    {
        $name = $this->customer_name ?: 'Lieber Kunde';
        $items = $this->items_summary;
        $code = $this->recovery_discount_code ?: 'ATELIER5';
        $url = url('/checkout?coupon=' . $code);

        return "Guten Tag {$name},\n\n"
             . "als Willkommensgruß aus unserem Atelier schenken wir Ihnen einen exklusiven 5% Gutschein [{$code}] für Ihre handgefertigte Kreation ({$items}). 🎁✨\n\n"
             . "Inklusive versichertem DHL-Versand. Lösen Sie Ihren 5% Gutschein direkt hier ein:\n{$url}\n\n"
             . "Herzliche Grüße,\n"
             . "Maison MEHAAJ Atelier";
    }

    /**
     * English: Exclusive 5% Courtesy Voucher.
     */
    public function getSpecialDiscountEnAttribute(): string
    {
        $name = $this->customer_name ?: 'Valued Patron';
        $items = $this->items_summary;
        $code = $this->recovery_discount_code ?: 'ATELIER5';
        $url = url('/checkout?coupon=' . $code);

        return "Dear {$name},\n\n"
             . "As a warm welcome from Maison MEHAAJ Atelier, here is an exclusive 5% courtesy voucher [{$code}] to complete your handcrafted order for ({$items}). 🎁✨\n\n"
             . "Includes insured priority DHL shipping. Claim your 5% discount here:\n{$url}\n\n"
             . "Warm regards,\n"
             . "Maison MEHAAJ Atelier";
    }

    /**
     * Default gentle reminder message (German standard).
     */
    public function getGentleReminderMessageAttribute(): string
    {
        return $this->gentle_reminder_de;
    }

    /**
     * Default special discount message (German standard).
     */
    public function getSpecialDiscountMessageAttribute(): string
    {
        return $this->special_discount_de;
    }
}
