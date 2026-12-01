<?php

namespace Codebrainbv\Cashflows\Endpoints;

use Codebrainbv\Cashflows\Exceptions\ApiException;
use Codebrainbv\Cashflows\Resources\Paymentjob;

class PaymentjobEndpoint extends EndpointsAbstract
{
    // Payments
    protected $resourcePath = 'payment-jobs';

    /**
     * @return Paymentjob
     */
    protected function getResourceObject()
    {
        return new Paymentjob($this->client);
    }

    /**
     * Creates a paymentjob in the Codebrain HUB.
     *
     * @param array $data an array containing details on the payment
     *
     * @return Paymentjob
     *
     * @throws ApiException
     */
    public function create(array $data = [], array $filters = [])
    {
        $data = $this->formatDataForApi($data);
        return $this->restCreate($data, $filters);
    }

    /**
     * Retrieves a paymentjob from the Codebrain HUB.
     *
     * @param string $paymentjobId the UUID of the payment
     *
     * @return Paymentjob
     *
     * @throws ApiException
     */
    public function get(string $paymentjobId)
    {
        if (empty($paymentjobId)) {
            throw new ApiException("Missing paymentjob ID: '{$paymentjobId}'.");
        }

        return $this->restRead($paymentjobId);
    }

    private function formatDataForApi(array $data)
    {
        if (isset($data['amountToCollect'])) {
            $data['amountToCollect'] = (string) round($data['amountToCollect'], 3, PHP_ROUND_HALF_DOWN);
        }

        return $data;
    }
}
