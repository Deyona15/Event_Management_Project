<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VendorAssignmentMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $timeline;
    public $vendorRole;
    public $vendorTime;
    public $selectedAddons;

public $customRequirements;

public $decorationReference;

public $cateringRequirements;

public $decorationRequirements;

    public function __construct($booking, $timeline, $vendorRole, $vendorTime)
    {
        $this->booking = $booking;
        $this->timeline = $timeline;
        $this->vendorRole = $vendorRole;     // 'DJ', 'Caterer', or 'Decorator'
        $this->vendorTime = $vendorTime;     // The custom time assigned to them

        $this->selectedAddons =
    $booking->selected_addons;

$this->customRequirements =
    $booking->custom_additional_requirements;

$this->decorationReference =
    $booking->decoration_reference;

$this->cateringRequirements =
    $booking->catering_requirements;

$this->decorationRequirements =
    $booking->decoration_requirements;
    }



    public function build()
    {
        return $this->subject("Confirmed Assignment: Event Timeline Schedule - " . $this->booking->event_type)
                    ->view('emails.vendor_assignment');
    }
}