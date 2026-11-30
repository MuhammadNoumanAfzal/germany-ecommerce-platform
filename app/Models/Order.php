<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'city',
        'postal_code',
        'order_notes',
        'payment_method',
        'payment_receipt',
        'transaction_id',
        'payment_details',
        'payment_status',
        'order_status',
        'is_read',
        'courier_name',
        'tracking_number',
        'tracking_url',
        'dispatched_at',
        'return_reason',
        'return_courier_charge',
        'returned_at',
        'delivered_at',
        'confirmed_at',
        'subtotal',
        'shipping_fee',
        'discount',
        'total',
        'items',
        'has_monogram',
        'has_gift_packaging',
        'gift_packaging_type',
        'gift_packaging_fee',
        'gift_recipient_name',
        'gift_message',
    ];

    protected $casts = [
        'subtotal' => 'float',
        'shipping_fee' => 'float',
        'discount' => 'float',
        'total' => 'float',
        'items' => 'array',
        'has_monogram' => 'boolean',
        'has_gift_packaging' => 'boolean',
        'gift_packaging_fee' => 'float',
        'is_read' => 'boolean',
        'confirmed_at' => 'datetime',
        'dispatched_at' => 'datetime',
        'returned_at' => 'datetime',
        'delivered_at' => 'datetime',
        'return_courier_charge' => 'float',
    ];

    public function scopeConfirmed($query)
    {
        return $query->where('order_status', 'confirmed');
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeDelivered($query)
    {
        return $query->whereIn('order_status', ['completed', 'delivered']);
    }

    public function scopeReturned($query)
    {
        return $query->where('order_status', 'returned');
    }

    public function scopeDispatched($query)
    {
        return $query->where('order_status', 'dispatched');
    }

    /**
     * Calculate Total Product Purchase Cost (COGS) for this order
     */
    public function getTotalCostAttribute(): float
    {
        if (empty($this->items) || !is_array($this->items)) {
            return round($this->subtotal * 0.40, 2);
        }

        $cost = 0;
        foreach ($this->items as $item) {
            $qty = (int)($item['quantity'] ?? $item['qty'] ?? 1);
            $itemCost = (float)($item['cost_price'] ?? 0);

            if ($itemCost <= 0 && !empty($item['id'])) {
                $prod = Product::find($item['id']);
                if ($prod && $prod->cost_price > 0) {
                    $itemCost = (float)$prod->cost_price;
                }
            }

            // Fallback: If product has no cost price set, default to 40% of item price
            if ($itemCost <= 0) {
                $itemCost = round(((float)($item['price'] ?? 0)) * 0.40, 2);
            }

            $cost += ($itemCost * $qty);
        }

        return round($cost, 2);
    }

    /**
     * Real Net Profit on this Order
     */
    public function getNetProfitAttribute(): float
    {
        if ($this->order_status === 'returned') {
            // Direct loss: Return courier fees + forward courier fees
            return -round((float)($this->return_courier_charge > 0 ? $this->return_courier_charge : 250), 2);
        }

        if ($this->order_status === 'cancelled') {
            return 0.0;
        }

        if (in_array($this->order_status, ['completed', 'delivered'])) {
            // Profit = Total received - Product Purchase Cost
            return round($this->total - $this->total_cost, 2);
        }

        // For pending/dispatched orders, estimated prospective profit
        return round($this->total - $this->total_cost, 2);
    }

    /**
     * Get all monogrammed items from this order.
     */
    public function getMonogrammedItemsAttribute(): array
    {
        $res = [];
        if (is_array($this->items)) {
            foreach ($this->items as $it) {
                if (!empty($it['monogram_text']) || !empty($it['monogram'])) {
                    $res[] = $it;
                }
            }
        }
        return $res;
    }

    /**
     * Clean WhatsApp phone number in international format (e.g. 4915123456789 or 923214700545).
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
     * Automated or custom tracking link for DHL and European couriers.
     */
    public function getTrackingLinkAttribute(): string
    {
        if (!empty($this->tracking_url)) {
            return $this->tracking_url;
        }

        $code = trim($this->tracking_number ?? '');
        if (empty($code)) {
            return url('/contact');
        }

        $courier = strtolower($this->courier_name ?? '');

        // DHL Germany & Express
        if (str_contains($courier, 'dhl')) {
            if (str_contains($courier, 'express')) {
                return "https://www.dhl.com/global-en/home/tracking/tracking-express.html?tracking-id={$code}";
            }
            return "https://www.dhl.de/de/privatkunden/pakete-empfangen/verfolgen.html?piececode={$code}";
        }

        // Hermes Germany
        if (str_contains($courier, 'hermes')) {
            return "https://www.myhermes.de/empfangen/sendungsverfolgung/sendungsdetails#{$code}";
        }

        // DPD Germany
        if (str_contains($courier, 'dpd')) {
            return "https://tracking.dpd.de/status/de_DE/parcel/{$code}";
        }

        // UPS
        if (str_contains($courier, 'ups')) {
            return "https://www.ups.com/track?tracknum={$code}";
        }

        // GLS
        if (str_contains($courier, 'gls')) {
            return "https://gls-group.eu/DE/de/paketverfolgung?match={$code}";
        }

        // Default German Standard: DHL Paket
        return "https://www.dhl.de/de/privatkunden/pakete-empfangen/verfolgen.html?piececode={$code}";
    }

    /**
     * Get summary string of ordered items.
     */
    public function getItemsSummaryAttribute(): string
    {
        $itemNames = [];
        if (is_array($this->items)) {
            foreach ($this->items as $it) {
                $qty = $it['quantity'] ?? $it['qty'] ?? 1;
                $itemNames[] = ($it['name'] ?? 'Bespoke Leather Article') . ' (x' . $qty . ')';
            }
        }
        return !empty($itemNames) ? implode(', ', $itemNames) : 'Handcrafted Leather Selection';
    }

    /**
     * German Standard WhatsApp Dispatch Message (Versandbestätigung).
     */
    public function getWhatsappDispatchMessageDeAttribute(): string
    {
        $courier = $this->courier_name ?: 'DHL Paket';
        $tracking = $this->tracking_number ?: 'DHL-' . rand(100000000, 999999999);
        $link = $this->tracking_link;

        return "Guten Tag {$this->customer_name},\n\n"
             . "Ihre Maison MEHAAJ Bestellung #{$this->order_number} wurde soeben sorgfältig in unserem Atelier verpackt und an {$courier} übergeben! 📦✨\n\n"
             . "🚚 Sendungsnummer (Tracking ID): {$tracking}\n"
             . "🔗 Live-Sendungsverfolgung: {$link}\n\n"
             . "Ihr Paket befindet sich nun auf dem Weg zu Ihnen. Bei Fragen zu Ihrer Zustellung steht Ihnen unser persönlicher WhatsApp Concierge jederzeit gerne zur Verfügung.\n\n"
             . "Mit herzlichen Grüßen,\n"
             . "Maison MEHAAJ Atelier\n"
             . "Berlin • Deutschland";
    }

    /**
     * English WhatsApp Dispatch Message.
     */
    public function getWhatsappDispatchMessageEnAttribute(): string
    {
        $courier = $this->courier_name ?: 'DHL Express';
        $tracking = $this->tracking_number ?: 'DHL-' . rand(100000000, 999999999);
        $link = $this->tracking_link;

        return "Hello {$this->customer_name},\n\n"
             . "Your Maison MEHAAJ order #{$this->order_number} has been carefully prepared in our atelier and handed over to {$courier}! 📦✨\n\n"
             . "🚚 Tracking ID: {$tracking}\n"
             . "🔗 Live Tracking: {$link}\n\n"
             . "Your handcrafted parcel is now on its way to you. If you have any questions regarding your delivery, our personal WhatsApp concierge is always here to assist.\n\n"
             . "Warm regards,\n"
             . "Maison MEHAAJ Atelier\n"
             . "Berlin, Germany";
    }

    /**
     * Default Dispatch Message (German standard).
     */
    public function getWhatsappDispatchMessageAttribute(): string
    {
        return $this->whatsapp_dispatch_message_de;
    }

    /**
     * German Standard WhatsApp Order Confirmation Message (Bestellbestätigung & Verifizierung).
     */
    public function getWhatsappConfirmMessageDeAttribute(): string
    {
        $summary = $this->items_summary;
        $totalFormatted = number_format($this->total, 2);
        $payMode = match(strtoupper((string)$this->payment_method)) {
            'COD' => 'Nachnahme (Barzahlung bei Lieferung / COD)',
            'PAYPAL' => 'PayPal',
            'CREDIT_CARD' => 'Kreditkarte (Visa / Mastercard)',
            'VORKASSE', 'BANK_TRANSFER' => 'Banküberweisung (Vorkasse)',
            default => $this->payment_method ?: 'Rechnung'
        };
        $dest = trim(($this->postal_code ? $this->postal_code . ' ' : '') . $this->city);
        $courier = $this->courier_name ?: 'DHL Paket';

        return "Guten Tag {$this->customer_name}!\n\n"
             . "Vielen Dank für Ihre Bestellung bei Maison MEHAAJ Atelier. Wir haben Ihren Auftrag #{$this->order_number} erfolgreich erfasst:\n\n"
             . "📦 Artikel: {$summary}\n"
             . "💶 Gesamtbetrag: €{$totalFormatted} ({$payMode})\n"
             . "📍 Lieferadresse: {$this->shipping_address}, {$dest}\n"
             . "🚚 Versanddienst: {$courier} (Deutschland & EU)\n\n"
             . "Bitte antworten Sie kurz mit *JA* oder *BESTÄTIGEN* auf diese Nachricht, damit unser Atelier Ihre Fertigung verifizieren und heute noch priorisiert für den DHL-Versand vorbereiten kann.\n\n"
             . "Mit besten Grüßen,\n"
             . "Maison MEHAAJ Atelier\n"
             . "Berlin • Deutschland";
    }

    /**
     * English WhatsApp Order Confirmation Message.
     */
    public function getWhatsappConfirmMessageEnAttribute(): string
    {
        $summary = $this->items_summary;
        $totalFormatted = number_format($this->total, 2);
        $payMode = match(strtoupper((string)$this->payment_method)) {
            'COD' => 'Cash on Delivery (Doorstep COD)',
            'PAYPAL' => 'PayPal Secure',
            'CREDIT_CARD' => 'Credit Card',
            'VORKASSE', 'BANK_TRANSFER' => 'Bank Wire / Advance',
            default => $this->payment_method ?: 'Invoice'
        };
        $dest = trim(($this->postal_code ? $this->postal_code . ' ' : '') . $this->city);
        $courier = $this->courier_name ?: 'DHL Express / Paket';

        return "Hello {$this->customer_name}!\n\n"
             . "Thank you for choosing Maison MEHAAJ Atelier. We have received your order #{$this->order_number}:\n\n"
             . "📦 Items: {$summary}\n"
             . "💶 Total Amount: €{$totalFormatted} ({$payMode})\n"
             . "📍 Delivery Address: {$this->shipping_address}, {$dest}\n"
             . "🚚 Shipping: {$courier}\n\n"
             . "Kindly reply *YES* or *CONFIRM* to this message so our atelier can verify and prioritize your handcrafted piece for DHL dispatch today.\n\n"
             . "Warm regards,\n"
             . "Maison MEHAAJ Atelier\n"
             . "Berlin, Germany";
    }

    /**
     * Default Confirmation Message (German standard).
     */
    public function getWhatsappConfirmMessageAttribute(): string
    {
        return $this->whatsapp_confirm_message_de;
    }
}
