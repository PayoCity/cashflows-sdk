<?php

namespace Codebrainbv\Cashflows\Resources;

class ResourceFactory
{
    /**
     * Create resource object from Api result, filtered by properties that should exist.
     *
     * @param object $apiResult
     */
    public static function createFromApiResult($apiResult, BaseResource $resource)
    {
        // Merge the data and links->data with eachother
        if (property_exists($apiResult, 'data') && is_object($apiResult->data)) {
            $apiResult = (object) array_merge((array) $apiResult->data, (array) ($apiResult->links->action ?? []));
        }

        // Filter by properties that should exist
        $resourceProperties = $resource->getAllowedProperties();

        // Check if the api result contains the required properties
        foreach ($resourceProperties as $property) {
            if (property_exists($apiResult, $property)) {
                $resource->{$property} = $apiResult->{$property};
            }
        }

        return $resource;
    }
}
