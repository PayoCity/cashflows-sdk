<?php

namespace Codebrainbv\Cashflows;

use Codebrainbv\Cashflows\Endpoints\PaymentjobEndpoint;
use Codebrainbv\Cashflows\Exceptions\ApiException;
use Codebrainbv\Cashflows\Http\HttpPicker;
use Codebrainbv\Cashflows\Http\HttpInterface;

class CashflowsClient
{
    /**
     * Version of our client.
     */
    public const CLIENT_VERSION = '0.0.1';

    /**
     * Poduction endpoint of the remote API.
     */
    public const API_INT_ENDPOINT = 'https://gateway-int.cashflows.com/api/gateway';

    /**
     * Poduction endpoint of the remote API.
     */
    public const API_PROD_ENDPOINT = 'https://gateway.cashflows.com/api/gateway';

    /*
    * HTTP Methods
    */
    public const HTTP_GET = 'GET';
    public const HTTP_POST = 'POST';

    /**
     * API key for the API.
     *
     * @var string
     */
    protected $apiKey;

    /**
     * Configuration ID.
     *
     * @var string
     */
    protected $configurationId;

    /**
     * Integration mode flag.
     *
     * @var bool
     */
    protected $integrationMode = false;

    /**
     * @var string
     */
    protected $apiIntEndpoint = self::API_INT_ENDPOINT;

    /**
     * @var string
     */
    protected $apiProdEndpoint = self::API_PROD_ENDPOINT;

    /**
     * @var HttpInterface
     */
    protected $httpClient;

    /**
     * RESTful Payments resource.
     *
     * @var PaymentjobEndpoint
     */
    public $payment;

    public function __construct($httpClient = null, $httpAdapterPicker = null)
    {
        $httpAdapterPicker = $httpAdapterPicker ?: new HttpPicker();
        $this->httpClient = $httpAdapterPicker->pickHttpAdapter($httpClient);

        $this->initializeEndpoints();
    }

    public function initializeEndpoints()
    {
        $this->payment = new PaymentjobEndpoint($this);
    }

    /**
     * @param string $apiKey the shop's API key
     *
     * @return CashflowsClient
     *
     * @throws \InvalidArgumentException
     */
    public function setApiKey($apiKey)
    {
        $apiKey = trim($apiKey);

        // API key has to be atleast 150 characters long.
        if (!preg_match('/^[a-zA-Z0-9\-"]{36,}$/', $apiKey)) {
            throw new \InvalidArgumentException('API key cannot be empty, or has to be longer then 36 characters.');
        }

        // Perhaps check if its a UUID4 in the future?

        $this->apiKey = $apiKey;

        return $this;
    }

    /**
     * @param string $configurationId the shop's API key
     *
     * @return CashflowsClient
     *
     * @throws \InvalidArgumentException
     */
    public function setConfigurationId($configurationId)
    {
        $configurationId = trim($configurationId);

        // Check Accesstoken
        if (empty($configurationId)) {
            throw new \InvalidArgumentException('Configuration ID cannot be empty.');
        }

        $this->configurationId = $configurationId;

        return $this;
    }

    /**
     * Set the integration mode for this payment.
     *
     * @param bool $integrationMode
     *
     * @return CashflowsClient
     */
    public function setIntegrationMode($integrationMode)
    {
        $this->integrationMode = (bool) $integrationMode;

        return $this;
    }

    /**
     * Perform a http call. This method is used by the resource specific classes.
     *
     * @param string      $httpMethod
     * @param string      $apiPath
     * @param string|null $httpBody
     *
     * @return \stdClass
     *
     * @throws ApiException
     */
    public function doHttpCall($httpMethod, $apiPath, $httpBody = null)
    {
        $url = $this->getBaseUrl() . '/' . $apiPath;

        return $this->performHttpCall($httpMethod, $url, $httpBody);
    }

    /**
     * Perform a http call to a full url. This method is used by the resource specific classes.
     *
     * @see $payments
     * @see $isuers
     *
     * @param string      $httpMethod
     * @param string      $url
     * @param string|null $httpBody
     *
     * @return \stdClass|null
     *
     * @throws ApiException
     */
    public function performHttpCall($httpMethod, $url, $httpBody = null)
    {
        if (empty($this->apiKey)) {
            throw new ApiException('You have not set an API key. Please use setApiKey() to set the API key in the client.');
        }
        if (empty($this->configurationId)) {
            throw new ApiException('You have not set a Configuration ID. Please use setConfigurationId() to set it in the client.');
        }

        $headers = [
            'Accept' => 'application/json',
            'ConfigurationId' => "{$this->configurationId}",
            'Hash' => $this->calculateHash($httpBody)
        ];

        if ($httpBody !== null) {
            $headers['Content-Type'] = 'application/json; charset=utf-8';
        }

        if (function_exists('php_uname')) {
            $headers['X-Codebrain-Client'] = php_uname();
        }

        $response = $this->httpClient->send($httpMethod, $url, $headers, $httpBody);

        return $response->body;
    }


    /**
     * Checks if the return is valid from the Codebrain HUB.
     *
     * @return bool
     *
     * @throws ApiException
     */
    public function validateReturn($data)
    {
    }

    /**
     * Checks if the webhook is valid from the Codebrain HUB.
     *
     * @param string $jsonData
     *
     * @return bool
     *
     * @throws ApiException
     */
    public function validateWebhook($jsonData)
    {
    }


    private function calculateHash($postData = '')
    {
        $hash = hash('sha512', $this->apiKey . $postData, true);

        return strtoupper(bin2hex($hash));
    }

    private function getBaseUrl()
    {
        if ($this->integrationMode) {
            return self::API_INT_ENDPOINT;
        }

        return self::API_PROD_ENDPOINT;
    }
}
