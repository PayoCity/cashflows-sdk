<?php

namespace Codebrainbv\Cashflows\Resources;

use Codebrainbv\Cashflows\States\PaymentStates;

class Paymentjob extends BaseResource
{
    /**
     * Unique reference for the payment job.
     * @var string
     */
    public $reference;


    /**
     * Time when the payment job was created.
     * @var string
     */
    public $createDateTimeUtc;

    /**
     * Type of the payment job.
     * @var string
     *
     * Possible values: 'Payment', 'Credit'
     */
    public $type;

    /**
     * A reference to a trace object which will trace all actions executed on this payment.
     * @var int
     */
    public $traceReference;

    /**
     * Locale for the payment job.
     * @var string
     *
     * Possible values: 'el_GR', 'en_US', 'nl_NL', 'en_GB', 'es_ES' etc.
     */
    public $locale;

    /**
     * Payment methods to use to complete the payment
     * @var array
     */
    public $paymentMethodsToUse;

    /**
     * Currency set for the payment job
     * @var string
     */
    public $currency;

    /**
     * Amount to collect for the payment job.
     * @var float
     */
    public $amountToCollect;

    /**
     * Expiration date and time for the payment job.
     * @var string
     */
    public $expirationDateTimeUtc;

    /**
     * Status of the payment job.
     * @var string
     */
    public $paymentStatus;

    /**
     * List of payments that are part of this payment job.
     * @var array
     */
    public $payments;

    /**
     * URL to start the payment.
     * @var string
     */
    public $url;

    /**
     * Allowed properties for this resource.
     *
     * @var array
     */
    protected static $allowedProperties = [
        'reference',
        'createDateTimeUtc',
        'type',
        'traceReference',
        'locale',
        'paymentMethodsToUse',
        'currency',
        'amountToCollect',
        'expirationDateTimeUtc',
        'paymentStatus',
        'payments',
        'url'
    ];

    /**
     * Is this payment canceled?
     *
     * @return bool
     */
    public function isCanceled()
    {
        return $this->paymentStatus === PaymentStates::STATUS_CANCELED;
    }

    /**
     * Is this payment still open?
     *
     * @return bool
     */
    public function isOpen()
    {
        return $this->paymentStatus === PaymentStates::STATUS_OPEN;
    }

    /**
     * Is this payment paid/settled?
     *
     * @return bool
     */
    public function isPaid()
    {
        return $this->paymentStatus === PaymentStates::STATUS_PAID;
    }

    /**
     * Has the payment failed?
     *
     * @return bool
     */
    public function isFailed()
    {
        return $this->paymentStatus === PaymentStates::STATUS_FAILED;
    }

    /**
     * Get the amount that is due for this paymentJob.
     *
     * @return float|null
     */
    public function getAmountDue()
    {
        if (empty($this->amountToCollect)) {
            return null;
        }

        return (float) $this->amountToCollect;
    }

    /**
     * Get the error(s) of the payment.
     *
     * @return array|null
     */
    public function getError()
    {
        if (empty($this->errors)) {
            return null;
        }

        return $this->errors;
    }

    /**
     * Get the paymentjob ID.
     *
     * @return string|null
     */
    public function getPaymentJobId()
    {
        if (empty($this->reference)) {
            return null;
        }

        return $this->reference;
    }

    /**
     * Get the redirect URL where the customer can complete the payment.
     *
     * @return string|null
     */
    public function getRedirectUrl()
    {
        if (empty($this->url)) {
            return null;
        }

        return $this->url;
    }

    /**
     * Get the paymentjob status.
     *
     * @return string|null
     */
    public function getStatus()
    {
        if (empty($this->paymentStatus)) {
            return null;
        }

        return $this->paymentStatus;
    }
}
