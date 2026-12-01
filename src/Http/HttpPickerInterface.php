<?php

namespace Codebrainbv\Cashflows\Http;

interface HttpPickerInterface
{
    /**
     * @param \GuzzleHttp\ClientInterface|\Codebrainbv\Cashflows\Http\HttpPicker $httpClient
     *
     * @return \Codebrainbv\Cashflows\Http\HttpPicker
     */
    public function pickHttpAdapter($httpClient);
}
